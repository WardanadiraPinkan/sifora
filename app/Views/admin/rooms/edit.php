<?php

declare(strict_types=1);

require_once __DIR__ . '/../../layouts/header.php';
?>
<?php $breadcrumbItems = [['title' => 'Dashboard', 'url' => base_url('admin/dashboard')], ['title' => 'Data Ruangan', 'url' => base_url('admin/rooms')], ['title' => 'Edit Ruangan']]; ?>
<?php include __DIR__ . '/../../partials/breadcrumb.php'; ?>
<div class="container-fluid">
    <h4 class="mb-3"><i class="bi bi-door-open me-2"></i>Edit Ruangan</h4>
    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post" action="<?= e(base_url('admin/rooms/update')) ?>">
                <?= \Helpers\CSRFHelper::field() ?>
                <input type="hidden" name="id" value="<?= e($room['id']) ?>">
                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <label class="form-label">Kode Ruangan <span class="text-danger">*</span></label>
                        <input type="text" name="room_code" class="form-control" value="<?= e($room['room_code']) ?>" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Nama Ruangan <span class="text-danger">*</span></label>
                        <input type="text" name="room_name" class="form-control" value="<?= e($room['room_name']) ?>" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Gedung <span class="text-danger">*</span></label>
                        <input type="text" name="building" class="form-control" value="<?= e($room['building']) ?>" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Lantai <span class="text-danger">*</span></label>
                        <input type="number" name="floor" class="form-control" value="<?= e($room['floor']) ?>" min="1" max="20" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select">
                            <option value="kosong" <?= (($room['status'] ?? 'kosong') === 'kosong') ? 'selected' : '' ?>>Kosong</option>
                            <option value="digunakan" <?= (($room['status'] ?? '') === 'digunakan') ? 'selected' : '' ?>>Digunakan</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3"><?= e($room['description']) ?></textarea>
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="<?= e(base_url('admin/rooms')) ?>" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
