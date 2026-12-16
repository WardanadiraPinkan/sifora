<?php

declare(strict_types=1);

require_once __DIR__ . '/../../layouts/header.php';
?>
<?php $breadcrumbItems = [['title' => 'Dashboard', 'url' => base_url('admin/dashboard')], ['title' => 'Data Pengguna']]; ?>
<?php include __DIR__ . '/../../partials/breadcrumb.php'; ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0"><i class="bi bi-people me-2"></i>Data Pengguna</h4>
        <a href="<?= e(base_url('admin/users/create')) ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Tambah Pengguna
        </a>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="get" action="<?= e(base_url('admin/users')) ?>">
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-md-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select">
                            <option value="">Semua</option>
                            <option value="admin" <?= (($filters['role'] ?? '') === 'admin') ? 'selected' : '' ?>>Admin</option>
                            <option value="dosen" <?= (($filters['role'] ?? '') === 'dosen') ? 'selected' : '' ?>>Dosen</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua</option>
                            <option value="aktif" <?= (($filters['status'] ?? '') === 'aktif') ? 'selected' : '' ?>>Aktif</option>
                            <option value="nonaktif" <?= (($filters['status'] ?? '') === 'nonaktif') ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-outline-primary">Filter</button>
                        <a href="<?= e(base_url('admin/users')) ?>" class="btn btn-outline-secondary">Reset</a>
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
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($result['items'])): ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data pengguna.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($result['items'] as $item): ?>
                        <tr>
                            <td><?= e($item['id']) ?></td>
                            <td><?= e($item['name']) ?></td>
                            <td><?= e($item['username']) ?></td>
                            <td><?= e($item['email']) ?></td>
                            <td><span class="badge bg-<?= e($item['role'] === 'admin' ? 'danger' : 'primary') ?>"><?= e(ucfirst($item['role'])) ?></span></td>
                            <td><span class="badge bg-<?= e($item['status'] === 'aktif' ? 'success' : 'secondary') ?>"><?= e(ucfirst($item['status'])) ?></span></td>
                            <td><?= e(\Helpers\FormatHelper::tanggalIndo($item['created_at'] ?? '')) ?></td>
                            <td class="text-end">
                                <a href="<?= e(base_url('admin/users/edit?id=' . $item['id'])) ?>" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="post" action="<?= e(base_url('admin/users/delete')) ?>" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?');">
                                    <?= \Helpers\CSRFHelper::field() ?>
                                    <input type="hidden" name="id" value="<?= e($item['id']) ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center">
            <div class="text-muted small">Total: <?= e($result['total']) ?> pengguna</div>
            <nav>
                <ul class="pagination mb-0">
                    <li class="page-item <?= $result['page'] <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= e(\base_url('admin/users?page=' . max(1, $result['page'] - 1) . '&role=' . urlencode($filters['role']) . '&status=' . urlencode($filters['status']))) ?>">Sebelumnya</a>
                    </li>
                    <li class="page-item disabled"><span class="page-link">Halaman <?= e($result['page']) ?> dari <?= e((int) ceil($result['total'] / max(1, $result['per_page']))) ?></span></li>
                    <li class="page-item <?= $result['page'] >= (int) ceil($result['total'] / max(1, $result['per_page'])) ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= e(\base_url('admin/users?page=' . min((int) ceil($result['total'] / max(1, $result['per_page'])), $result['page'] + 1) . '&role=' . urlencode($filters['role']) . '&status=' . urlencode($filters['status']))) ?>">Berikutnya</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
