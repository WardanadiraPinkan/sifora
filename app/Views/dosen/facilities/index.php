<?php

declare(strict_types=1);

require_once __DIR__ . '/../../layouts/header.php';
?>
<?php $breadcrumbItems = [['title' => 'Dashboard', 'url' => base_url('dosen/dashboard')], ['title' => 'Data Inventaris']]; ?>
<?php include __DIR__ . '/../../partials/breadcrumb.php'; ?>
<div class="container-fluid">
    <h4 class="mb-3"><i class="bi bi-tools me-2"></i>Data Inventaris Fasilitas</h4>
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode Inventaris</th>
                        <th>Nama Fasilitas</th>
                        <th>Kategori</th>
                        <th>Ruangan</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($result['items'])): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data inventaris fasilitas.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($result['items'] as $item): ?>
                        <tr>
                            <td><span class="badge bg-navy"><?= e($item['asset_code']) ?></span></td>
                            <td><?= e($item['facility_name']) ?></td>
                            <td><?= e($item['category']) ?></td>
                            <td><?= e(($item['room_code'] ?? '') . ' - ' . ($item['room_name'] ?? '')) ?></td>
                            <td><?= e($item['quantity']) ?></td>
                            <td><span class="badge bg-<?= e(\Helpers\FormatHelper::conditionBadge($item['condition'] ?? '')) ?>"><?= e(ucfirst($item['condition'] ?? '')) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
