<?php

declare(strict_types=1);

require_once __DIR__ . '/../../layouts/header.php';
?>
<?php $breadcrumbItems = [['title' => 'Dashboard', 'url' => base_url('admin/dashboard')], ['title' => 'Data Inventaris', 'url' => base_url('admin/facilities')], ['title' => 'Daftar Fasilitas']]; ?>
<?php include __DIR__ . '/../../partials/breadcrumb.php'; ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0"><i class="bi bi-tools me-2"></i>Data Inventaris Fasilitas</h4>
        <a href="<?= e(base_url('admin/facilities/create')) ?>" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Tambah Inventaris</a>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="get" action="<?= e(base_url('admin/facilities')) ?>">
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-md-4">
                        <label class="form-label">Pencarian</label>
                        <input type="text" name="search" class="form-control" value="<?= e($filters['search'] ?? '') ?>" placeholder="Nama, kode, merek, tipe...">
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label">Ruangan</label>
                        <select name="room_id" class="form-select">
                            <option value="">Semua Ruangan</option>
                            <?php foreach (($room_options ?? []) as $room): ?>
                                <option value="<?= e($room['id']) ?>" <?= ((int) ($filters['room_id'] ?? 0) === (int) $room['id']) ? 'selected' : '' ?>><?= e(($room['room_code'] ?? '') . ' - ' . ($room['room_name'] ?? '')) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label">Kondisi</label>
                        <select name="condition" class="form-select">
                            <option value="">Semua</option>
                            <option value="baik" <?= (($filters['condition'] ?? '') === 'baik') ? 'selected' : '' ?>>Baik</option>
                            <option value="rusak_ringan" <?= (($filters['condition'] ?? '') === 'rusak_ringan') ? 'selected' : '' ?>>Rusak Ringan</option>
                            <option value="rusak_berat" <?= (($filters['condition'] ?? '') === 'rusak_berat') ? 'selected' : '' ?>>Rusak Berat</option>
                            <option value="perbaikan" <?= (($filters['condition'] ?? '') === 'perbaikan') ? 'selected' : '' ?>>Perbaikan</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-outline-primary">Filter</button>
                        <a href="<?= e(base_url('admin/facilities')) ?>" class="btn btn-outline-secondary">Reset</a>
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
                        <th>Kode Inventaris</th>
                        <th>Nama Fasilitas</th>
                        <th>Kategori</th>
                        <th>Merek / Tipe</th>
                        <th>Ruangan</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($result['items'])): ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data inventaris fasilitas.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($result['items'] as $item): ?>
                        <tr>
                            <td><span class="badge bg-navy"><?= e($item['asset_code']) ?></span></td>
                            <td><?= e($item['facility_name']) ?></td>
                            <td><?= e($item['category']) ?></td>
                            <td><?= e(($item['brand'] ?? '') . ' ' . ($item['model'] ?? '')) ?></td>
                            <td><?= e(($item['room_code'] ?? '') . ' - ' . ($item['room_name'] ?? '')) ?></td>
                            <td><?= e($item['quantity']) ?></td>
                            <td><span class="badge bg-<?= e(\Helpers\FormatHelper::conditionBadge($item['condition'] ?? '')) ?>"><?= e(ucfirst($item['condition'] ?? '')) ?></span></td>
                            <td class="text-end">
                                <a href="<?= e(base_url('admin/facilities/edit?id=' . $item['id'])) ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                                <form method="post" action="<?= e(base_url('admin/facilities/delete')) ?>" class="d-inline" onsubmit="return confirm('Hapus data inventaris ini?');">
                                    <?= \Helpers\CSRFHelper::field() ?>
                                    <input type="hidden" name="id" value="<?= e($item['id']) ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center">
            <div class="text-muted small">Total: <?= e($result['total']) ?> inventaris</div>
            <nav>
                <ul class="pagination mb-0">
                    <li class="page-item disabled"><span class="page-link">Halaman <?= e($result['page']) ?></span></li>
                </ul>
            </nav>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
