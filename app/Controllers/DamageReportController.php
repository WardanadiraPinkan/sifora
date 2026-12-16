<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Helpers\AuthHelper;
use Helpers\CSRFHelper;
use Helpers\FlashHelper;
use Helpers\ValidationHelper;
use Models\DamageHistory;
use Models\DamageReport;
use Models\Room;

final class DamageReportController extends Controller
{
    public function action_create(): void
    {
        $user = \Helpers\AuthHelper::user();
        if ($user === null) {
            \Middleware\AuthMiddleware::handle();
        }

        $rooms = \Models\Room::getDB()->query('SELECT id, room_code, room_name, building, floor FROM rooms ORDER BY room_code ASC');
        $roomList = $rooms->fetchAll();

        $facilities = [];
        $facilityStmt = \Models\Facility::getDB()->query('SELECT id, room_id, asset_code, facility_name FROM facilities ORDER BY asset_code ASC');
        $facilityList = $facilityStmt->fetchAll();

        $errors = \Helpers\ValidationHelper::get();
        $this->render('dosen.damage-reports.create', [
            'errors' => $errors,
            'rooms' => $roomList,
            'facilities' => $facilityList,
            'reporter_id' => (int) $user['id'],
        ]);
    }

    public function action_store(): void
    {
        if (!\Helpers\CSRFHelper::verify()) {
            \Helpers\FlashHelper::set('danger', 'Token CSRF tidak valid.');
            $this->redirect(\base_url('dosen/damage-reports'));
        }

        $user = \Helpers\AuthHelper::user();
        if ($user === null) {
            \Middleware\AuthMiddleware::handle();
        }

        $errors = \Helpers\ValidationHelper::validate([
            'room_id' => 'required|integer',
            'facility_id' => 'required|integer',
            'title' => 'required|max:150',
            'description' => 'required|min:10',
            'severity' => 'required|in:ringan,sedang,berat',
        ], $_POST);
        \Helpers\ValidationHelper::store($errors);

        if (!empty($errors)) {
            \Helpers\FlashHelper::set('danger', 'Periksa kembali data laporan kerusakan.');
            $this->redirect(\base_url('dosen/damage-reports/create'));
        }

        $year = date('Y');
        $lastStmt = \Models\DamageReport::getDB()->prepare('SELECT report_code FROM damage_reports WHERE report_code LIKE :prefix ORDER BY report_code DESC LIMIT 1');
        $lastStmt->execute([':prefix' => 'DMG-' . $year . '-%']);
        $last = $lastStmt->fetch();
        $seq = 1;
        if ($last !== false && preg_match('/^DMG-' . $year . '-(\d+)$/', (string) $last['report_code'], $m)) {
            $seq = ((int) $m[1]) + 1;
        }
        $reportCode = 'DMG-' . $year . '-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);

        $photo = null;
        $upload = \Helpers\UploadHelper::save($_FILES['photo'] ?? null, 'damage-reports', 5, ['jpg', 'jpeg', 'png', 'gif']);
        if ($upload !== null) {
            $photo = $upload;
        }

        $reportId = DamageReport::create([
            'report_code' => $reportCode,
            'reporter_id' => (int) $user['id'],
            'room_id' => (int) \Helpers\ValidationHelper::old('room_id'),
            'facility_id' => (int) \Helpers\ValidationHelper::old('facility_id'),
            'title' => \Helpers\ValidationHelper::old('title'),
            'description' => \Helpers\ValidationHelper::old('description'),
            'severity' => \Helpers\ValidationHelper::old('severity'),
            'photo' => $photo,
            'status' => 'diajukan',
            'assigned_admin_id' => null,
            'reported_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        \Models\ActivityLog::record((int) $user['id'], 'CREATE_REPORT', 'DAMAGE_REPORTS', 'Mengajukan laporan kerusakan.');
        \Helpers\FlashHelper::set('success', 'Laporan kerusakan berhasil diajukan.');
        $this->redirect(\base_url('dosen/damage-reports'));
    }

    public function action_index(): void
    {
        $user = \Helpers\AuthHelper::user();
        if ($user === null) {
            \Middleware\AuthMiddleware::handle();
        }

        $filters = [
            'status' => trim((string) ($_GET['status'] ?? '')),
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 10;

        if (($user['role'] ?? '') === 'admin') {
            // Admin melihat seluruh laporan dari seluruh dosen.
            $result = $this->adminList($filters, $page, $perPage);
            $this->render('admin.damage-reports.index', [
                'result' => $result,
                'filters' => $filters,
                'is_admin' => true,
            ]);
        } else {
            // Dosen hanya melihat laporan miliknya.
            $result = DamageReport::findAllForUser((int) $user['id'], $filters, $page, $perPage);
            $this->render('dosen.damage-reports.index', [
                'result' => $result,
                'filters' => $filters,
                'is_admin' => false,
            ]);
        }
    }

    private function adminList(array $filters, int $page, int $perPage): array
    {
        // Reuse query sederhana untuk admin (tanpa pagination khusus).
        $builder = 'SELECT d.*, u.name AS reporter_name, r.room_code, r.room_name, f.asset_code, f.facility_name
                    FROM damage_reports d
                    INNER JOIN users u ON u.id = d.reporter_id
                    INNER JOIN rooms r ON r.id = d.room_id
                    LEFT JOIN facilities f ON f.id = d.facility_id
                    WHERE 1=1';
        $params = [];
        if (!empty($filters['status'])) {
            $builder .= ' AND d.status = :status';
            $params[':status'] = $filters['status'];
        }
        $builder .= ' ORDER BY d.id DESC';
        $stmt = \Models\DamageReport::getDB()->prepare($builder);
        $stmt->execute($params);
        $items = $stmt->fetchAll();
        $totalStmt = \Models\DamageReport::getDB()->prepare('SELECT COUNT(*) AS total FROM damage_reports d WHERE 1=1' . (!empty($filters['status']) ? ' AND d.status = :status' : ''));
        $totalStmt->execute(!empty($filters['status']) ? [':status' => $filters['status']] : []);
        $total = (int) $totalStmt->fetch()['total'];

        return ['items' => $items, 'total' => $total, 'page' => $page, 'per_page' => $perPage];
    }

    public function action_detail(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $report = DamageReport::findById($id);
        if ($report === null) {
            \Helpers\FlashHelper::set('danger', 'Laporan kerusakan tidak ditemukan.');
            $this->redirect(\base_url('admin/damage-reports'));
        }
        $history = DamageHistory::findByReportId((int) $report['id']);
        $actions = \Models\Repair::actionsByReport((int) $report['id']);

        $admins = \Models\User::getDB()->query("SELECT id, name, username FROM users WHERE role = 'admin' AND status = 'aktif' ORDER BY id ASC");
        $adminList = $admins->fetchAll();

        $this->render('admin.damage-reports.detail', [
            'report' => $report,
            'history' => $history,
            'actions' => $actions,
            'admin_list' => $adminList,
        ]);
    }

    public function action_verify(): void
    {
        if (!\Helpers\CSRFHelper::verify()) {
            \Helpers\FlashHelper::set('danger', 'Token CSRF tidak valid.');
            $this->redirect(\base_url('admin/damage-reports'));
        }
        $id = (int) ($_POST['id'] ?? 0);
        $adminId = \Helpers\AuthHelper::id();
        $updated = DamageReport::updateStatus((int) $id, 'diverifikasi', $adminId, 'Laporan diverifikasi oleh admin.');
        if ($updated) {
            \Models\ActivityLog::record($adminId, 'VERIFY_REPORT', 'DAMAGE_REPORTS', 'Memverifikasi laporan kerusakan.');
            \Helpers\FlashHelper::set('success', 'Laporan berhasil diverifikasi.');
        }
        $this->redirect(\base_url('admin/damage-reports/detail?id=' . $id));
    }

    public function action_updateStatus(): void
    {
        if (!\Helpers\CSRFHelper::verify()) {
            \Helpers\FlashHelper::set('danger', 'Token CSRF tidak valid.');
            $this->redirect(\base_url('admin/damage-reports'));
        }
        $id = (int) ($_POST['id'] ?? 0);
        $status = trim((string) ($_POST['status'] ?? ''));
        $notes = trim((string) ($_POST['notes'] ?? ''));
        $allowed = ['diajukan', 'diverifikasi', 'diproses', 'menunggu_suku_cadang', 'selesai', 'ditolak'];
        if (!in_array($status, $allowed, true)) {
            \Helpers\FlashHelper::set('danger', 'Status tidak valid.');
            $this->redirect(\base_url('admin/damage-reports'));
        }
        $adminId = \Helpers\AuthHelper::id();
        $updated = DamageReport::updateStatus((int) $id, $status, $adminId, $notes);
        if ($updated) {
            // Jika status menjadi selesai, kondisi fasilitas diperbarui menjadi baik.
            if ($status === 'selesai') {
                $report = DamageReport::findById((int) $id);
                if ($report !== null && $report['facility_id'] !== null) {
                    \Models\Repair::getDB()->prepare('UPDATE facilities SET `condition` = :condition WHERE id = :id')
                        ->execute([':condition' => 'baik', ':id' => (int) $report['facility_id']]);
                }
            }
            \Models\ActivityLog::record($adminId, 'UPDATE_REPORT_STATUS', 'DAMAGE_REPORTS', 'Mengubah status laporan kerusakan.');
            \Helpers\FlashHelper::set('success', 'Status laporan berhasil diperbarui.');
        }
        $this->redirect(\base_url('admin/damage-reports/detail?id=' . $id));
    }

    public function action_assign(): void
    {
        if (!\Helpers\CSRFHelper::verify()) {
            \Helpers\FlashHelper::set('danger', 'Token CSRF tidak valid.');
            $this->redirect(\base_url('admin/damage-reports'));
        }
        $id = (int) ($_POST['id'] ?? 0);
        $adminId = (int) ($_POST['admin_id'] ?? 0);
        if ($adminId <= 0) {
            \Helpers\FlashHelper::set('danger', 'Petugas penanganan tidak valid.');
            $this->redirect(\base_url('admin/damage-reports/detail?id=' . $id));
        }
        $updated = DamageReport::assignAdmin((int) $id, $adminId);
        if ($updated) {
            \Models\ActivityLog::record(\Helpers\AuthHelper::id(), 'ASSIGN_REPORT', 'DAMAGE_REPORTS', 'Menentukan petugas penanganan.');
            \Helpers\FlashHelper::set('success', 'Petugas penanganan berhasil ditentukan.');
        }
        $this->redirect(\base_url('admin/damage-reports/detail?id=' . $id));
    }
}
