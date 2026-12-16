<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Helpers\AuthHelper;
use Helpers\FlashHelper;
use Models\DamageReport;
use Models\Expense;
use Models\Facility;
use Models\Room;

final class DashboardController extends Controller
{
    public function action_index(): void
    {
        $user = \Helpers\AuthHelper::user();
        if ($user !== null && ($user['role'] ?? '') === 'admin') {
            header('Location: ' . \base_url('admin/dashboard'));
            exit;
        }
        if ($user === null) {
            \Middleware\AuthMiddleware::handle();
        }

        // Render dashboard dosen lengkap (data statistik ikut dimuat).
        $this->action_dosen();
    }

    public function action_admin(): void
    {
        $user = \Helpers\AuthHelper::user();
        if ($user === null) {
            \Middleware\AuthMiddleware::handle();
        }

        $rooms = Room::getDB()->query('SELECT COUNT(*) AS total FROM rooms')->fetch();
        $facilityCountRow = Facility::getDB()->query('SELECT COUNT(*) AS total FROM facilities')->fetch();

        $totalUsers = \Models\User::count();
        $totalDosen = (int) \Models\User::getDB()->query("SELECT COUNT(*) AS total FROM users WHERE role = 'dosen'")->fetch()['total'];
        $totalAdmins = (int) \Models\User::getDB()->query("SELECT COUNT(*) AS total FROM users WHERE role = 'admin'")->fetch()['total'];

        $facilityCondition = Facility::countByCondition();
        $totalBaik = (int) ($facilityCondition['baik'] ?? 0);
        $totalRusakRingan = (int) ($facilityCondition['rusak_ringan'] ?? 0);
        $totalRusakBerat = (int) ($facilityCondition['rusak_berat'] ?? 0);
        $totalPerbaikan = (int) ($facilityCondition['perbaikan'] ?? 0);

        $reportsRow = DamageReport::getDB()->query('SELECT COUNT(*) AS total FROM damage_reports')->fetch();
        $reportsTotal = (int) ($reportsRow['total'] ?? 0);

        $statusCounts = [
            'diajukan' => 0,
            'diverifikasi' => 0,
            'diproses' => 0,
            'menunggu_suku_cadang' => 0,
            'selesai' => 0,
            'ditolak' => 0,
        ];
        $statusStmt = DamageReport::getDB()->query('SELECT status, COUNT(*) AS total FROM damage_reports GROUP BY status');
        foreach ($statusStmt->fetchAll() as $row) {
            $statusCounts[(string) $row['status']] = (int) $row['total'];
        }

        $totalPengeluaran = Expense::countTotal();
        $unhandled = (int) ($statusCounts['diajukan'] ?? 0);

        $recentStmt = DamageReport::getDB()->query(
            'SELECT d.*, u.name AS reporter_name, r.room_code, r.room_name, f.asset_code, f.facility_name
             FROM damage_reports d
             INNER JOIN users u ON u.id = d.reporter_id
             INNER JOIN rooms r ON r.id = d.room_id
             LEFT JOIN facilities f ON f.id = d.facility_id
             ORDER BY d.id DESC LIMIT 5'
        );
        $recentReports = $recentStmt->fetchAll();

        $facilityRows = Facility::getDB()->query('SELECT `condition`, COUNT(*) AS total FROM facilities GROUP BY `condition`');
        $facilityChart = [];
        foreach ($facilityRows->fetchAll() as $row) {
            $facilityChart[(string) $row['condition']] = (int) $row['total'];
        }

        $this->render('admin.dashboard', [
            'total_users' => (int) $totalUsers,
            'total_dosen' => $totalDosen,
            'total_admins' => $totalAdmins,
            'total_rooms' => (int) ($rooms['total'] ?? 0),
            'total_facilities' => (int) ($facilityCountRow['total'] ?? 0),
            'total_reports' => $reportsTotal,
            'unhandled' => $unhandled,
            'processing' => (int) ($statusCounts['diproses'] ?? 0),
            'completed' => (int) ($statusCounts['selesai'] ?? 0),
            'facility_condition' => $facilityCondition,
            'facility_chart' => $facilityChart,
            'status_counts' => $statusCounts,
            'total_pengeluaran' => $totalPengeluaran,
            'recent_reports' => $recentReports,
        ]);
    }

    public function action_dosen(): void
    {
        $user = \Helpers\AuthHelper::user();
        if ($user === null) {
            \Middleware\AuthMiddleware::handle();
        }

        $userId = (int) $user['id'];

        $rooms = Room::getDB()->query('SELECT COUNT(*) AS total FROM rooms')->fetch();
        $facilityCondition = Facility::countByCondition();
        $myReports = DamageReport::findAllForUser($userId, [], 1, 100);

        $allMyReports = DamageReport::getDB()->query('SELECT * FROM damage_reports WHERE reporter_id = ' . (int) $userId);
        $statusCounts = [
            'diajukan' => 0,
            'diverifikasi' => 0,
            'diproses' => 0,
            'menunggu_suku_cadang' => 0,
            'selesai' => 0,
            'ditolak' => 0,
        ];
        foreach ($allMyReports->fetchAll() as $row) {
            $statusCounts[(string) $row['status']] = (int) ($statusCounts[(string) $row['status']] ?? 0) + 1;
        }

        $this->render('dosen.dashboard', [
            'user_id' => $userId,
            'total_rooms' => (int) ($rooms['total'] ?? 0),
            'total_facilities' => (int) Facility::getDB()->query('SELECT COUNT(*) AS total FROM facilities')->fetch()['total'],
            'facility_condition' => $facilityCondition,
            'my_reports_total' => (int) $myReports['total'],
            'my_status_counts' => $statusCounts,
            'recent_reports' => $myReports['items'],
        ]);
    }
}
