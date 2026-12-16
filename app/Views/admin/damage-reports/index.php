<?php

declare(strict_types=1);

require_once __DIR__ . '/../../layouts/header.php';
?>
<?php $breadcrumbItems = [['title' => 'Dashboard', 'url' => base_url('admin/dashboard')], ['title' => 'Laporan Kerusakan', 'url' => base_url('admin/damage-reports')], ['title' => 'Daftar Laporan']]; ?>
<?php include __DIR__ . '/../../partials/breadcrumb.php'; ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Laporan Kerusakan</h4>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="get" action="<?= e(base_url('admin/damage-reports')) ?>">
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua</option>
                            <option value="diajukan" <?= (($filters['status'] ?? '') === 'diajukan') ? 'selected' : '' ?>>Diajukan</option>
                            <option value="diverifikasi" <?= (($filters['status'] ?? '') === 'diverifikasi') ? 'selected' : '' ?>>Diverifikasi</option>
                            <option value="diproses" <?= (($filters['status'] ?? '') === 'diproses') ? 'selected' : '' ?>>Diproses</option>
                            <option value="menunggu_suku_cadang" <?= (($filters['status'] ?? '') === 'menunggu_suku_cadang') ? 'selected' : '' ?>>Menunggu Suku Cadang</option>
                            <option value="selesai" <?= (($filters['status'] ?? '') === 'selesai') ? 'selected' : '' ?>>Selesai</option>
                            <option value="ditolak" <?= (($filters['status'] ?? '') === 'ditolak') ? 'selected' : '' ?>>Ditolak</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-outline-primary">Filter</button>
                        <a href="<?= e(base_url('admin/damage-reports')) ?>" class="btn btn-outline-secondary">Reset</a>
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
                        <th>Pelapor</th>
                        <th>Ruangan</th>
                        <th>Fasilitas</th>
                        <th>Severity</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($result['items'])): ?>
                        <tr><td colspan="9" class="text-center text-muted py-4">Belum ada laporan kerusakan.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($result['items'] as $item): ?>
                        <tr>
                            <td><span class="badge bg-navy"><?= e($item['report_code']) ?></span></td>
                            <td><?= e($item['title']) ?></td>
                            <td><?= e($item['reporter_name'] ?? '') ?></td>
                            <td><?= e(($item['room_code'] ?? '') . ' - ' . ($item['room_name'] ?? '')) ?></td>
                            <td><?= e($item['facility_name'] ?? '-') ?></td>
                            <td><span class="badge bg-<?= e(\Helpers\FormatHelper::severityBadge($item['severity'] ?? '')) ?>"><?= e(ucfirst($item['severity'] ?? '')) ?></span></td>
                            <td><span class="badge bg-<?= e(\Helpers\FormatHelper::statusBadge($item['status'] ?? '')) ?>"><?= e(ucfirst($item['status'] ?? '')) ?></span></td>
                            <td><?= e(\Helpers\FormatHelper::tanggalIndo($item['reported_at'] ?? '')) ?></td>
                            <td class="text-end">
                                <a href="<?= e(base_url('admin/damage-reports/detail?id=' . $item['id'])) ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
