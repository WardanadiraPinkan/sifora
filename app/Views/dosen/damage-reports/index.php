<?php

declare(strict_types=1);

require_once __DIR__ . '/../../layouts/header.php';
?>
<?php $breadcrumbItems = [['title' => 'Dashboard', 'url' => base_url('dosen/dashboard')], ['title' => 'Riwayat Laporan']]; ?>
<?php include __DIR__ . '/../../partials/breadcrumb.php'; ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0"><i class="bi bi-clock-history me-2"></i>Riwayat Laporan Kerusakan Saya</h4>
        <a href="<?= e(base_url('dosen/damage-reports/create')) ?>" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Buat Laporan</a>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="get" action="<?= e(base_url('dosen/damage-reports')) ?>">
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua</option>
                            <option value="diajukan" <?= (($filters['status'] ?? '') === 'diajukan') ? 'selected' : '' ?>>Diajukan</option>
                            <option value="diproses" <?= (($filters['status'] ?? '') === 'diproses') ? 'selected' : '' ?>>Diproses</option>
                            <option value="selesai" <?= (($filters['status'] ?? '') === 'selesai') ? 'selected' : '' ?>>Selesai</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-outline-primary">Filter</button>
                        <a href="<?= e(base_url('dosen/damage-reports')) ?>" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode Laporan</th>
                        <th>Judul</th>
                        <th>Ruangan</th>
                        <th>Fasilitas</th>
                        <th>Tingkat</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($result['items'])): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada laporan kerusakan.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($result['items'] as $item): ?>
                        <tr>
                            <td><span class="badge bg-navy"><?= e($item['report_code']) ?></span></td>
                            <td><?= e($item['title']) ?></td>
                            <td><?= e(($item['room_code'] ?? '') . ' - ' . ($item['room_name'] ?? '')) ?></td>
                            <td><?= e($item['facility_name'] ?? '-') ?></td>
                            <td><span class="badge bg-<?= e(\Helpers\FormatHelper::severityBadge($item['severity'] ?? '')) ?>"><?= e(ucfirst($item['severity'] ?? '')) ?></span></td>
                            <td><span class="badge bg-<?= e(\Helpers\FormatHelper::statusBadge($item['status'] ?? '')) ?>"><?= e(ucfirst($item['status'] ?? '')) ?></span></td>
                            <td><?= e(\Helpers\FormatHelper::tanggalIndo($item['reported_at'] ?? '')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
