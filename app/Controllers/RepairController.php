<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Helpers\AuthHelper;
use Helpers\FlashHelper;
use Models\DamageReport;
use Models\Repair;

final class RepairController extends Controller
{
    public function action_index(): void
    {
        $user = \Helpers\AuthHelper::user();
        if ($user === null) {
            \Middleware\AuthMiddleware::handle();
        }

        $filters = [
            'status' => trim((string) ($_GET['status'] ?? '')),
            'admin_id' => (int) ($_GET['admin_id'] ?? 0),
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 10;
        $result = Repair::findAllForMonitoring($filters, $page, $perPage);

        $adminList = \Models\User::getDB()->query("SELECT id, name, username FROM users WHERE role = 'admin' AND status = 'aktif' ORDER BY id ASC");
        $adminRows = $adminList->fetchAll();
        $adminList = [];
        $adminNames = [];
        foreach ($adminRows as $adminRow) {
            $adminList[] = $adminRow;
            $adminNames[(int) $adminRow['id']] = (string) $adminRow['name'];
        }

        $this->render('admin.repairs.index', [
            'result' => $result,
            'filters' => $filters,
            'admin_list' => $adminList,
            'admin_names' => $adminNames,
        ]);
    }

    public function action_dosen(): void
    {
        $user = \Helpers\AuthHelper::user();
        if ($user === null) {
            \Middleware\AuthMiddleware::handle();
        }

        $result = DamageReport::findAllForUser((int) $user['id'], [], 1, 100);

        $adminList = \Models\User::getDB()->query("SELECT id, name, username FROM users WHERE role = 'admin' AND status = 'aktif' ORDER BY id ASC");
        $adminNames = [];
        foreach ($adminList->fetchAll() as $admin) {
            $adminNames[(int) $admin['id']] = (string) $admin['name'];
        }

        $this->render('dosen.monitoring', [
            'result' => $result,
            'admin_names' => $adminNames,
        ]);
    }

    public function action_action(): void
    {
        if (!\Helpers\CSRFHelper::verify()) {
            \Helpers\FlashHelper::set('danger', 'Token CSRF tidak valid.');
            $this->redirect(\base_url('admin/repairs'));
        }
        $reportId = (int) ($_POST['damage_report_id'] ?? 0);
        $adminId = \Helpers\AuthHelper::id();
        $description = trim((string) ($_POST['action_description'] ?? ''));
        $startDate = trim((string) ($_POST['start_date'] ?? ''));
        $completionDate = trim((string) ($_POST['completion_date'] ?? ''));

        if ($reportId <= 0 || $description === '') {
            \Helpers\FlashHelper::set('danger', 'Data tindakan perbaikan tidak valid.');
            $this->redirect(\base_url('admin/repairs'));
        }

        Repair::addAction((int) $reportId, $adminId, $description, $startDate !== '' ? $startDate : null, $completionDate !== '' ? $completionDate : null);
        \Models\ActivityLog::record($adminId, 'ADD_REPAIR_ACTION', 'REPAIRS', 'Menambahkan tindakan penanganan perbaikan.');
        \Helpers\FlashHelper::set('success', 'Tindakan perbaikan berhasil dicatat.');
        $this->redirect(\base_url('admin/damage-reports/detail?id=' . $reportId));
    }
}
