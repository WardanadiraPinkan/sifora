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

final class ReportController extends Controller
{
    public function action_index(): void
    {
        $user = \Helpers\AuthHelper::user();
        if ($user === null) {
            \Middleware\AuthMiddleware::handle();
        }
        if (($user['role'] ?? '') !== 'admin') {
            \Helpers\FlashHelper::set('danger', 'Akses ditolak.');
            $this->redirect(\base_url('dashboard'));
        }

        $type = trim((string) ($_GET['type'] ?? 'inventory'));
        $filters = [
            'start_date' => trim((string) ($_GET['start_date'] ?? '')),
            'end_date' => trim((string) ($_GET['end_date'] ?? '')),
            'month' => trim((string) ($_GET['month'] ?? '')),
            'year' => trim((string) ($_GET['year'] ?? '')),
            'room_id' => (int) ($_GET['room_id'] ?? 0),
            'status' => trim((string) ($_GET['status'] ?? '')),
            'condition' => trim((string) ($_GET['condition'] ?? '')),
            'search' => trim((string) ($_GET['search'] ?? '')),
            'building' => trim((string) ($_GET['building'] ?? '')),
            'floor' => trim((string) ($_GET['floor'] ?? '')),
        ];

        if ($type === 'damage') {
            $result = $this->damageReportData($filters);
        } elseif ($type === 'expense') {
            $result = $this->expenseData($filters);
        } elseif ($type === 'condition') {
            $result = $this->conditionData($filters);
        } else {
            $result = $this->inventoryData($filters);
        }

        $this->render('admin.reports.index', [
            'type' => $type,
            'result' => $result,
            'filters' => $filters,
        ]);
    }

    private function inventoryData(array $filters): array
    {
        $query = 'SELECT f.id, f.room_id, f.asset_code, f.facility_name, f.category, f.brand, f.model, f.serial_number, f.quantity, f.purchase_date, f.purchase_price, f.`condition`, f.photo, f.description, r.room_code, r.room_name, r.building, r.floor
                   FROM facilities f
                   INNER JOIN rooms r ON r.id = f.room_id
                   WHERE 1=1';
        $params = [];
        if (!empty($filters['room_id'])) {
            $query .= ' AND f.room_id = :room_id';
            $params[':room_id'] = $filters['room_id'];
        }
        if (!empty($filters['condition'])) {
            $query .= ' AND f.`condition` = :condition';
            $params[':condition'] = $filters['condition'];
        }
        if (!empty($filters['building'])) {
            $query .= ' AND r.building = :building';
            $params[':building'] = $filters['building'];
        }
        if (!empty($filters['floor'])) {
            $query .= ' AND r.floor = :floor';
            $params[':floor'] = (int) $filters['floor'];
        }
        if (!empty($filters['search'])) {
            $sv = '%' . $filters['search'] . '%';
            $query .= ' AND (f.facility_name LIKE :s1 OR f.asset_code LIKE :s2 OR f.brand LIKE :s3 OR f.model LIKE :s4)';
            $params[':s1'] = $sv;
            $params[':s2'] = $sv;
            $params[':s3'] = $sv;
            $params[':s4'] = $sv;
        }
        $query .= ' ORDER BY f.asset_code ASC';
        $stmt = \Models\DamageReport::getDB()->prepare($query);
        $stmt->execute($params);
        $items = $stmt->fetchAll();
        $total = count($items);

        return [
            'items' => $items,
            'total' => $total,
            'facility_categories' => $this->facilityCategories(),
            'condition_summary' => Facility::countByCondition(),
        ];
    }

    private function facilityCategories(): array
    {
        $stmt = \Models\DamageReport::getDB()->query('SELECT category, COUNT(*) AS total FROM facilities GROUP BY category ORDER BY category ASC');
        $rows = $stmt->fetchAll();
        $categories = [];
        foreach ($rows as $row) {
            $categories[] = ['category' => (string) $row['category'], 'total' => (int) $row['total']];
        }
        return $categories;
    }

    private function damageReportData(array $filters): array
    {
        $where = '';
        $params = [];
        if (!empty($filters['status'])) {
            $where .= ' AND d.status = :status';
            $params[':status'] = $filters['status'];
        }
        if (!empty($filters['start_date'])) {
            $where .= ' AND d.reported_at >= :start_date';
            $params[':start_date'] = $filters['start_date'] . ' 00:00:00';
        }
        if (!empty($filters['end_date'])) {
            $where .= ' AND d.reported_at <= :end_date';
            $params[':end_date'] = $filters['end_date'] . ' 23:59:59';
        }
        if (!empty($filters['room_id'])) {
            $where .= ' AND d.room_id = :room_id';
            $params[':room_id'] = $filters['room_id'];
        }
        if (!empty($filters['search'])) {
            $sv = '%' . $filters['search'] . '%';
            $where .= ' AND (d.title LIKE :s1 OR d.report_code LIKE :s2 OR u.name LIKE :s3 OR r.room_name LIKE :s4)';
            $params[':s1'] = $sv;
            $params[':s2'] = $sv;
            $params[':s3'] = $sv;
            $params[':s4'] = $sv;
        }
        $from = ' FROM damage_reports d
                  INNER JOIN users u ON u.id = d.reporter_id
                  INNER JOIN rooms r ON r.id = d.room_id
                  LEFT JOIN facilities f ON f.id = d.facility_id
                  WHERE 1=1' . $where;

        $query = 'SELECT d.id, d.report_code, d.title, d.description, d.severity, d.status, d.reported_at, d.updated_at, u.name AS reporter_name, r.room_code, r.room_name, f.asset_code, f.facility_name'
            . $from . ' ORDER BY d.id DESC';
        $stmt = \Models\DamageReport::getDB()->prepare($query);
        $stmt->execute($params);
        $items = $stmt->fetchAll();

        $countStmt = \Models\DamageReport::getDB()->prepare('SELECT COUNT(*) AS total' . $from);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetch()['total'];

        return [
            'items' => $items,
            'total' => $total,
            'status_counts' => $this->reportStatusCounts(),
        ];
    }

    private function reportStatusCounts(): array
    {
        $stmt = \Models\DamageReport::getDB()->query('SELECT status, COUNT(*) AS total FROM damage_reports GROUP BY status');
        $counts = [];
        foreach ($stmt->fetchAll() as $row) {
            $counts[(string) $row['status']] = (int) $row['total'];
        }
        return $counts;
    }

    private function expenseData(array $filters): array
    {
        $where = '';
        $params = [];
        if (!empty($filters['damage_report_id'])) {
            $where .= ' AND e.damage_report_id = :damage_report_id';
            $params[':damage_report_id'] = $filters['damage_report_id'];
        }
        if (!empty($filters['expense_category'])) {
            $where .= ' AND e.expense_category = :expense_category';
            $params[':expense_category'] = $filters['expense_category'];
        }
        if (!empty($filters['start_date'])) {
            $where .= ' AND e.transaction_date >= :start_date';
            $params[':start_date'] = $filters['start_date'];
        }
        if (!empty($filters['end_date'])) {
            $where .= ' AND e.transaction_date <= :end_date';
            $params[':end_date'] = $filters['end_date'];
        }
        if (!empty($filters['search'])) {
            $sv = '%' . $filters['search'] . '%';
            $where .= ' AND (e.transaction_code LIKE :s1 OR e.vendor LIKE :s2 OR e.description LIKE :s3)';
            $params[':s1'] = $sv;
            $params[':s2'] = $sv;
            $params[':s3'] = $sv;
        }
        $query = 'SELECT e.*, u.name AS recorded_by_name FROM expenses e INNER JOIN users u ON u.id = e.recorded_by WHERE 1=1' . $where . ' ORDER BY e.id DESC';
        $stmt = \Models\Expense::getDB()->prepare($query);
        $stmt->execute($params);
        $items = $stmt->fetchAll();

        $totalStmt = \Models\Expense::getDB()->prepare('SELECT COALESCE(SUM(total_amount), 0) AS total FROM expenses e WHERE 1=1' . $where);
        $totalStmt->execute($params);
        $grandTotal = (float) $totalStmt->fetch()['total'];

        return [
            'items' => $items,
            'total' => count($items),
            'grand_total' => $grandTotal,
        ];
    }

    private function conditionData(array $filters): array
    {
        $query = 'SELECT f.*, r.room_code, r.room_name, r.building, r.floor FROM facilities f INNER JOIN rooms r ON r.id = f.room_id WHERE 1=1';
        $params = [];
        if (!empty($filters['condition'])) {
            $query .= ' AND f.`condition` = :condition';
            $params[':condition'] = $filters['condition'];
        }
        if (!empty($filters['building'])) {
            $query .= ' AND r.building = :building';
            $params[':building'] = $filters['building'];
        }
        if (!empty($filters['floor'])) {
            $query .= ' AND r.floor = :floor';
            $params[':floor'] = (int) $filters['floor'];
        }
        $query .= ' ORDER BY f.asset_code ASC';
        $stmt = \Models\Facility::getDB()->prepare($query);
        $stmt->execute($params);
        $items = $stmt->fetchAll();

        $rooms = [];
        $roomStmt = \Models\Room::getDB()->query('SELECT id, room_code, room_name, building, floor, status FROM rooms ORDER BY room_code ASC');
        foreach ($roomStmt->fetchAll() as $room) {
            $rooms[] = $room;
        }

        return [
            'items' => $items,
            'rooms' => $rooms,
            'condition_summary' => Facility::countByCondition(),
        ];
    }

    public function action_export(): void
    {
        $type = trim((string) ($_GET['type'] ?? 'inventory'));
        $filters = [
            'start_date' => trim((string) ($_GET['start_date'] ?? '')),
            'end_date' => trim((string) ($_GET['end_date'] ?? '')),
            'month' => trim((string) ($_GET['month'] ?? '')),
            'year' => trim((string) ($_GET['year'] ?? '')),
            'room_id' => (int) ($_GET['room_id'] ?? 0),
            'status' => trim((string) ($_GET['status'] ?? '')),
            'condition' => trim((string) ($_GET['condition'] ?? '')),
            'search' => trim((string) ($_GET['search'] ?? '')),
            'building' => trim((string) ($_GET['building'] ?? '')),
            'floor' => trim((string) ($_GET['floor'] ?? '')),
        ];

        $rows = [];
        if ($type === 'damage') {
            $query = 'SELECT d.report_code, d.title, u.name AS reporter_name, r.room_code, r.room_name, f.asset_code, f.facility_name, d.severity, d.status, d.reported_at, d.updated_at
                      FROM damage_reports d
                      INNER JOIN users u ON u.id = d.reporter_id
                      INNER JOIN rooms r ON r.id = d.room_id
                      LEFT JOIN facilities f ON f.id = d.facility_id
                      WHERE 1=1';
            $params = [];
            if (!empty($filters['status'])) { $query .= ' AND d.status = :status'; $params[':status'] = $filters['status']; }
            if (!empty($filters['start_date'])) { $query .= ' AND d.reported_at >= :start_date'; $params[':start_date'] = $filters['start_date'] . ' 00:00:00'; }
            if (!empty($filters['end_date'])) { $query .= ' AND d.reported_at <= :end_date'; $params[':end_date'] = $filters['end_date'] . ' 23:59:59'; }
            if (!empty($filters['room_id'])) { $query .= ' AND d.room_id = :room_id'; $params[':room_id'] = $filters['room_id']; }
            if (!empty($filters['search'])) { $sv = '%' . $filters['search'] . '%'; $query .= ' AND (d.title LIKE :s1 OR d.report_code LIKE :s2 OR u.name LIKE :s3 OR r.room_name LIKE :s4)'; $params[':s1'] = $sv; $params[':s2'] = $sv; $params[':s3'] = $sv; $params[':s4'] = $sv; }
            $query .= ' ORDER BY d.id ASC';
            $stmt = \Models\DamageReport::getDB()->prepare($query);
            $stmt->execute($params);
            foreach ($stmt->fetchAll() as $row) {
                $rows[] = [$row['report_code'], $row['title'], $row['reporter_name'], $row['room_code'], $row['room_name'], $row['facility_name'], $row['severity'], $row['status'], $row['reported_at'], $row['updated_at']];
            }
        } elseif ($type === 'expense') {
            $query = 'SELECT transaction_code, transaction_date, damage_report_id, expense_category, vendor, total_amount, description FROM expenses WHERE 1=1';
            $params = [];
            if (!empty($filters['damage_report_id'])) { $query .= ' AND damage_report_id = :damage_report_id'; $params[':damage_report_id'] = $filters['damage_report_id']; }
            if (!empty($filters['expense_category'])) { $query .= ' AND expense_category = :expense_category'; $params[':expense_category'] = $filters['expense_category']; }
            if (!empty($filters['start_date'])) { $query .= ' AND transaction_date >= :start_date'; $params[':start_date'] = $filters['start_date']; }
            if (!empty($filters['end_date'])) { $query .= ' AND transaction_date <= :end_date'; $params[':end_date'] = $filters['end_date']; }
            if (!empty($filters['search'])) { $sv = '%' . $filters['search'] . '%'; $query .= ' AND (transaction_code LIKE :s1 OR vendor LIKE :s2 OR description LIKE :s3)'; $params[':s1'] = $sv; $params[':s2'] = $sv; $params[':s3'] = $sv; }
            $query .= ' ORDER BY transaction_date ASC';
            $stmt = \Models\Expense::getDB()->prepare($query);
            $stmt->execute($params);
            foreach ($stmt->fetchAll() as $row) {
                $rows[] = [$row['transaction_code'], $row['transaction_date'], (string) ($row['damage_report_id'] ?? ''), $row['expense_category'], $row['vendor'], $row['total_amount'], $row['description']];
            }
        } elseif ($type === 'condition') {
            $query = 'SELECT f.asset_code, f.facility_name, r.room_code, r.room_name, f.`condition`, f.purchase_price FROM facilities f INNER JOIN rooms r ON r.id = f.room_id WHERE 1=1';
            $params = [];
            if (!empty($filters['condition'])) { $query .= ' AND f.`condition` = :condition'; $params[':condition'] = $filters['condition']; }
            if (!empty($filters['building'])) { $query .= ' AND r.building = :building'; $params[':building'] = $filters['building']; }
            if (!empty($filters['floor'])) { $query .= ' AND r.floor = :floor'; $params[':floor'] = (int) $filters['floor']; }
            $query .= ' ORDER BY f.asset_code ASC';
            $stmt = \Models\Facility::getDB()->prepare($query);
            $stmt->execute($params);
            foreach ($stmt->fetchAll() as $row) {
                $rows[] = [$row['asset_code'], $row['facility_name'], $row['room_code'], $row['room_name'], $row['condition'], $row['purchase_price']];
            }
        } else {
            $query = 'SELECT f.asset_code, f.facility_name, f.category, f.brand, f.model, f.quantity, f.purchase_price, f.`condition`, r.room_code, r.room_name FROM facilities f INNER JOIN rooms r ON r.id = f.room_id WHERE 1=1';
            $params = [];
            if (!empty($filters['room_id'])) { $query .= ' AND f.room_id = :room_id'; $params[':room_id'] = $filters['room_id']; }
            if (!empty($filters['condition'])) { $query .= ' AND f.`condition` = :condition'; $params[':condition'] = $filters['condition']; }
            if (!empty($filters['building'])) { $query .= ' AND r.building = :building'; $params[':building'] = $filters['building']; }
            if (!empty($filters['floor'])) { $query .= ' AND r.floor = :floor'; $params[':floor'] = (int) $filters['floor']; }
            if (!empty($filters['search'])) { $sv = '%' . $filters['search'] . '%'; $query .= ' AND (f.facility_name LIKE :s1 OR f.asset_code LIKE :s2 OR f.brand LIKE :s3 OR f.model LIKE :s4)'; $params[':s1'] = $sv; $params[':s2'] = $sv; $params[':s3'] = $sv; $params[':s4'] = $sv; }
            $query .= ' ORDER BY f.asset_code ASC';
            $stmt = \Models\Facility::getDB()->prepare($query);
            $stmt->execute($params);
            foreach ($stmt->fetchAll() as $row) {
                $rows[] = [$row['asset_code'], $row['facility_name'], $row['category'], $row['brand'], $row['model'], $row['quantity'], $row['purchase_price'], $row['condition'], $row['room_code'], $row['room_name']];
            }
        }

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="laporan_' . $type . '_' . date('Y-m-d') . '.csv"');
        $output = fopen('php://output', 'w');
        if ($type === 'damage') {
            fputcsv($output, ['Kode Laporan', 'Judul', 'Pelapor', 'Kode Ruangan', 'Nama Ruangan', 'Kode Inventaris', 'Nama Fasilitas', 'Severity', 'Status', 'Tanggal Laporan', 'Tanggal Update']);
            foreach ($rows as $row) { fputcsv($output, $row); }
        } elseif ($type === 'expense') {
            fputcsv($output, ['No. Transaksi', 'Tanggal', 'Laporan Terkait', 'Kategori', 'Vendor', 'Total', 'Deskripsi']);
            foreach ($rows as $row) { fputcsv($output, $row); }
        } elseif ($type === 'condition') {
            fputcsv($output, ['Kode Inventaris', 'Nama Fasilitas', 'Ruangan', 'Kondisi', 'Harga Pengadaan']);
            foreach ($rows as $row) { fputcsv($output, $row); }
        } else {
            fputcsv($output, ['Kode Inventaris', 'Nama Fasilitas', 'Kategori', 'Merek', 'Tipe', 'Jumlah', 'Harga Pengadaan', 'Kondisi', 'Kode Ruangan', 'Nama Ruangan']);
            foreach ($rows as $row) { fputcsv($output, $row); }
        }
        fclose($output);
        exit;
    }
}
