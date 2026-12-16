<?php

declare(strict_types=1);

require_once __DIR__ . '/../../layouts/header.php';
?>
<?php $breadcrumbItems = [['title' => 'Dashboard', 'url' => base_url('admin/dashboard')], ['title' => 'Data Ruangan', 'url' => base_url('admin/rooms')], ['title' => 'Daftar Ruangan']]; ?>
<?php include __DIR__ . '/../../partials/breadcrumb.php'; ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0"><i class="bi bi-door-open me-2"></i>Data Ruangan</h4>
        <a href="<?= e(base_url('admin/rooms/create')) ?>" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Tambah Ruangan</a>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="get" action="<?= e(base_url('admin/rooms')) ?>">
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-md-3">
                        <label class="form-label">Gedung</label>
                        <select name="building" class="form-select">
                            <option value="">Semua Gedung</option>
                            <?php foreach (($buildings ?? []) as $building): ?>
                                <option value="<?= e($building['name']) ?>" <?= (($filters['building'] ?? '') === $building['name']) ? 'selected' : '' ?>><?= e($building['name']) ?> (<?= e($building['total']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label">Lantai</label>
                        <select name="floor" class="form-select">
                            <option value="">Semua Lantai</option>
                            <?php for ($i = 1; $i <= 8; $i++): ?>
                                <option value="<?= $i ?>" <?= (($filters['floor'] ?? '') === (string) $i) ? 'selected' : '' ?>><?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua</option>
                            <option value="digunakan" <?= (($filters['status'] ?? '') === 'digunakan') ? 'selected' : '' ?>>Digunakan</option>
                            <option value="kosong" <?= (($filters['status'] ?? '') === 'kosong') ? 'selected' : '' ?>>Kosong</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-outline-primary">Filter</button>
                        <a href="<?= e(base_url('admin/rooms')) ?>" class="btn btn-outline-secondary">Reset</a>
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
                        <th>Kode Ruangan</th>
                        <th>Nama Ruangan</th>
                        <th>Gedung</th>
                        <th>Lantai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($result['items'])): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data ruangan.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($result['items'] as $item): ?>
                        <tr>
                            <td><span class="badge bg-navy"><?= e($item['room_code']) ?></span></td>
                            <td><?= e($item['room_name']) ?></td>
                            <td><?= e($item['building']) ?></td>
                            <td><?= e($item['floor']) ?></td>
                            <td><span class="badge bg-<?= e($item['status'] === 'digunakan' ? 'primary' : 'secondary') ?>"><?= e(ucfirst($item['status'])) ?></span></td>
                            <td class="text-end">
                                <a href="<?= e(base_url('admin/rooms/edit?id=' . $item['id'])) ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                                <form method="post" action="<?= e(base_url('admin/rooms/delete')) ?>" class="d-inline" onsubmit="return confirm('Hapus ruangan ini?');">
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
            <div class="text-muted small">Total: <?= e($result['total']) ?> ruangan</div>
            <nav>
                <ul class="pagination mb-0">
                    <li class="page-item <?= $result['page'] <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= e(\base_url('admin/rooms?page=' . max(1, $result['page'] - 1) . '&building=' . urlencode($filters['building']) . '&floor=' . urlencode($filters['floor']) . '&status=' . urlencode($filters['status']))) ?>">Sebelumnya</a>
                    </li>
                    <li class="page-item disabled"><span class="page-link">Halaman <?= e($result['page']) ?></span></li>
                    <li class="page-item <?= $result['page'] >= (int) ceil($result['total'] / max(1, $result['per_page'])) ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= e(\base_url('admin/rooms?page=' . min((int) ceil($result['total'] / max(1, $result['per_page'])), $result['page'] + 1) . '&building=' . urlencode($filters['building']) . '&floor=' . urlencode($filters['floor']) . '&status=' . urlencode($filters['status']))) ?>">Berikutnya</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
