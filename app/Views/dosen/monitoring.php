<?php

declare(strict_types=1);

require_once __DIR__ . '/../layouts/header.php';
?>
<?php $breadcrumbItems = [['title' => 'Dashboard', 'url' => base_url('dosen/dashboard')], ['title' => 'Monitoring Perbaikan']]; ?>
<?php include __DIR__ . '/../partials/breadcrumb.php'; ?>
<div class="container-fluid">
    <h4 class="mb-3"><i class="bi bi-activity me-2"></i>Monitoring Perbaikan Laporan Saya</h4>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode Laporan</th>
                        <th>Judul</th>
                        <th>Fasilitas</th>
                        <th>Ruangan</th>
                        <th>Status</th>
                        <th>Penanggung Jawab</th>
                        <th>Tanggal Laporan</th>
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
                            <td><?= e($item['facility_name'] ?? '-') ?></td>
                            <td><?= e(($item['room_code'] ?? '') . ' - ' . ($item['room_name'] ?? '')) ?></td>
                            <td><span class="badge bg-<?= e(\Helpers\FormatHelper::statusBadge($item['status'] ?? '')) ?>"><?= e(ucfirst($item['status'] ?? '')) ?></span></td>
                            <td><?= e($item['assigned_admin_id'] ? ($admin_names[$item['assigned_admin_id']] ?? '-') : '-') ?></td>
                            <td><?= e(\Helpers\FormatHelper::tanggalIndo($item['reported_at'] ?? '')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
