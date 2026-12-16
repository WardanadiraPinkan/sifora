<?php

declare(strict_types=1);

require_once __DIR__ . '/../../layouts/header.php';
?>
<?php
$breadcrumbItems = [['title' => 'Dashboard', 'url' => base_url('admin/dashboard')], ['title' => 'Laporan', 'url' => base_url('admin/reports')], ['title' => 'Laporan ' . ucfirst($type)]];
?>
<?php include __DIR__ . '/../../partials/breadcrumb.php'; ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>Modul Laporan</h4>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-outline-primary"><i class="bi bi-printer me-1"></i>Cetak</button>
            <a href="<?= e(base_url('admin/reports/export') . '?type=' . $type) ?>" class="btn btn-outline-secondary"><i class="bi bi-file-earmark-spreadsheet me-1"></i>Export Excel / CSV</a>
        </div>
    </div>

    <div class="row g-2 mb-3">
        <div class="col-12">
            <ul class="nav nav-tabs">
                <li class="nav-item"><a class="nav-link <?= $type === 'inventory' ? 'active' : '' ?>" href="<?= e(base_url('admin/reports') . '?type=inventory') ?>">Laporan Inventaris Fasilitas</a></li>
                <li class="nav-item"><a class="nav-link <?= $type === 'damage' ? 'active' : '' ?>" href="<?= e(base_url('admin/reports') . '?type=damage') ?>">Laporan Kerusakan dan Penanganan</a></li>
                <li class="nav-item"><a class="nav-link <?= $type === 'expense' ? 'active' : '' ?>" href="<?= e(base_url('admin/reports') . '?type=expense') ?>">Laporan Pengeluaran Perbaikan</a></li>
                <li class="nav-item"><a class="nav-link <?= $type === 'condition' ? 'active' : '' ?>" href="<?= e(base_url('admin/reports') . '?type=condition') ?>">Monitoring Kondisi Fasilitas</a></li>
            </ul>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="get" action="<?= e(base_url('admin/reports')) ?>">
                <input type="hidden" name="type" value="<?= e($type) ?>">
                <div class="row g-2 align-items-end">
                    <?php if ($type === 'damage'): ?>
                        <div class="col-12 col-md-3">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="start_date" class="form-control" value="<?= e($filters['start_date']) ?>">
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date" name="end_date" class="form-control" value="<?= e($filters['end_date']) ?>">
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">Semua</option>
                                <option value="diajukan" <?= (($filters['status'] ?? '') === 'diajukan') ? 'selected' : '' ?>>Diajukan</option>
                                <option value="selesai" <?= (($filters['status'] ?? '') === 'selesai') ? 'selected' : '' ?>>Selesai</option>
                            </select>
                        </div>
                    <?php elseif ($type === 'expense'): ?>
                        <div class="col-12 col-md-3">
                            <label class="form-label">Bulan</label>
                            <input type="month" name="month" class="form-control" value="<?= e($filters['month']) ?>">
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label">Tahun</label>
                            <input type="number" name="year" class="form-control" min="2000" max="2100" value="<?= e($filters['year']) ?>">
                        </div>
                    <?php endif; ?>
                    <div class="col-12 col-md-3">
                        <label class="form-label">Ruangan</label>
                        <select name="room_id" class="form-select">
                            <option value="">Semua</option>
                            <?php foreach (($result['rooms'] ?? []) as $room): ?>
                                <option value="<?= e($room['id']) ?>" <?= ((int) ($filters['room_id'] ?? 0) === (int) $room['id']) ? 'selected' : '' ?>><?= e($room['room_code']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label">Pencarian</label>
                        <input type="text" name="search" class="form-control" value="<?= e($filters['search'] ?? '') ?>">
                    </div>
                    <div class="col-12 col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-outline-primary">Tampilkan</button>
                        <a href="<?= e(base_url('admin/reports') . '?type=' . e($type)) ?>" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-navy text-white"><i class="bi bi-file-earmark-text me-2"></i>Ringkasan Laporan</div>
        <div class="card-body">
            <?php if ($type === 'inventory'): ?>
                <div class="row g-3">
                    <div class="col-12 col-md-3"><div class="text-muted small">Total Inventaris</div><div class="stat-number"><?= e($result['total']) ?></div></div>
                    <div class="col-12 col-md-3"><div class="text-muted small">Kategori</div><div class="stat-number"><?= e(count($result['facility_categories'] ?? [])) ?></div></div>
                    <div class="col-12 col-md-3"><div class="text-muted small">Kondisi Baik</div><div class="stat-number"><?= e($result['condition_summary']['baik'] ?? 0) ?></div></div>
                    <div class="col-12 col-md-3"><div class="text-muted small">Kondisi Rusak</div><div class="stat-number"><?= e(((int) ($result['condition_summary']['rusak_ringan'] ?? 0)) + ((int) ($result['condition_summary']['rusak_berat'] ?? 0)) + ((int) ($result['condition_summary']['perbaikan'] ?? 0))) ?></div></div>
                </div>
            <?php elseif ($type === 'damage'): ?>
                <div class="row g-3">
                    <div class="col-12 col-md-3"><div class="text-muted small">Total Laporan</div><div class="stat-number"><?= e($result['total']) ?></div></div>
                    <?php foreach (($result['status_counts'] ?? []) as $statusKey => $statusCount): ?>
                        <div class="col-12 col-md-3"><div class="text-muted small"><?= e(ucfirst($statusKey)) ?></div><div class="stat-number"><?= e($statusCount) ?></div></div>
                    <?php endforeach; ?>
                </div>
            <?php elseif ($type === 'expense'): ?>
                <div class="row g-3">
                    <div class="col-12 col-md-6"><div class="text-muted small">Total Pengeluaran</div><div class="stat-number"><?= \Helpers\FormatHelper::rupiah((float) ($result['grand_total'] ?? 0)) ?></div></div>
                    <div class="col-12 col-md-6"><div class="text-muted small">Jumlah Transaksi</div><div class="stat-number"><?= e($result['total']) ?></div></div>
                </div>
            <?php else: ?>
                <div class="row g-3">
                    <?php
                    $conditions = ['baik', 'rusak_ringan', 'rusak_berat', 'perbaikan'];
                    foreach ($conditions as $condition): ?>
                        <div class="col-12 col-md-3"><div class="text-muted small"><?= e(ucfirst($condition)) ?></div><div class="stat-number"><?= e($result['condition_summary'][$condition] ?? 0) ?></div></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-navy text-white"><i class="bi bi-table me-2"></i>Data Laporan</div>
        <div class="card-body">
            <?php if ($type === 'inventory'): ?>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle">
                        <thead class="table-light">
                            <tr><th>Kode Inventaris</th><th>Nama Fasilitas</th><th>Kategori</th><th>Merek / Tipe</th><th>Ruangan</th><th>Jumlah</th><th>Harga Pengadaan</th><th>Kondisi</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($result['items'] as $item): ?>
                                <tr>
                                    <td><?= e($item['asset_code']) ?></td>
                                    <td><?= e($item['facility_name']) ?></td>
                                    <td><?= e($item['category']) ?></td>
                                    <td><?= e(($item['brand'] ?? '') . ' ' . ($item['model'] ?? '')) ?></td>
                                    <td><?= e(($item['room_code'] ?? '') . ' - ' . ($item['room_name'] ?? '')) ?></td>
                                    <td><?= e($item['quantity']) ?></td>
                                    <td><?= \Helpers\FormatHelper::rupiah((float) ($item['purchase_price'] ?? 0)) ?></td>
                                    <td><span class="badge bg-<?= e(\Helpers\FormatHelper::conditionBadge($item['condition'] ?? '')) ?>"><?= e(ucfirst($item['condition'] ?? '')) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php elseif ($type === 'damage'): ?>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle">
                        <thead class="table-light">
                            <tr><th>Kode Laporan</th><th>Judul</th><th>Pelapor</th><th>Ruangan</th><th>Fasilitas</th><th>Severity</th><th>Status</th><th>Tanggal</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($result['items'] as $item): ?>
                                <tr>
                                    <td><?= e($item['report_code']) ?></td>
                                    <td><?= e($item['title']) ?></td>
                                    <td><?= e($item['reporter_name'] ?? '') ?></td>
                                    <td><?= e(($item['room_code'] ?? '') . ' - ' . ($item['room_name'] ?? '')) ?></td>
                                    <td><?= e($item['facility_name'] ?? '-') ?></td>
                                    <td><?= e(ucfirst($item['severity'] ?? '')) ?></td>
                                    <td><?= e(ucfirst($item['status'] ?? '')) ?></td>
                                    <td><?= e(\Helpers\FormatHelper::tanggalIndo($item['reported_at'] ?? '')) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php elseif ($type === 'expense'): ?>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle">
                        <thead class="table-light">
                            <tr><th>No. Transaksi</th><th>Tanggal</th><th>Kategori</th><th>Vendor</th><th>Total</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($result['items'] as $item): ?>
                                <tr>
                                    <td><?= e($item['transaction_code']) ?></td>
                                    <td><?= e(\Helpers\FormatHelper::tanggalIndo($item['transaction_date'] ?? '')) ?></td>
                                    <td><?= e($item['expense_category']) ?></td>
                                    <td><?= e($item['vendor'] ?? '-') ?></td>
                                    <td><?= \Helpers\FormatHelper::rupiah((float) $item['total_amount']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle">
                        <thead class="table-light">
                            <tr><th>Kode Inventaris</th><th>Nama Fasilitas</th><th>Ruangan</th><th>Kondisi</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($result['items'] as $item): ?>
                                <tr>
                                    <td><?= e($item['asset_code']) ?></td>
                                    <td><?= e($item['facility_name']) ?></td>
                                    <td><?= e(($item['room_code'] ?? '') . ' - ' . ($item['room_name'] ?? '')) ?></td>
                                    <td><span class="badge bg-<?= e(\Helpers\FormatHelper::conditionBadge($item['condition'] ?? '')) ?>"><?= e(ucfirst($item['condition'] ?? '')) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
