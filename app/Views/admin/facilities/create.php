<?php

declare(strict_types=1);

require_once __DIR__ . '/../../layouts/header.php';
?>
<?php $breadcrumbItems = [['title' => 'Dashboard', 'url' => base_url('admin/dashboard')], ['title' => 'Data Inventaris', 'url' => base_url('admin/facilities')], ['title' => 'Tambah Inventaris']]; ?>
<?php include __DIR__ . '/../../partials/breadcrumb.php'; ?>
<div class="container-fluid">
    <h4 class="mb-3"><i class="bi bi-tools me-2"></i>Tambah Inventaris Fasilitas</h4>
    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post" enctype="multipart/form-data" action="<?= e(base_url('admin/facilities/store')) ?>">
                <?= \Helpers\CSRFHelper::field() ?>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label">Ruangan <span class="text-danger">*</span></label>
                        <select name="room_id" class="form-select" required>
                            <option value="">-- Pilih Ruangan --</option>
                            <?php foreach (($rooms ?? []) as $room): ?>
                                <option value="<?= e($room['id']) ?>" <?= ((int) ($data['room_id'] ?? 0) === (int) $room['id']) ? 'selected' : '' ?>><?= e(($room['room_code'] ?? '') . ' - ' . ($room['room_name'] ?? '')) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Kode Inventaris <span class="text-danger">*</span></label>
                        <input type="text" name="asset_code" class="form-control" value="<?= e($data['asset_code']) ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Nama Fasilitas <span class="text-danger">*</span></label>
                        <input type="text" name="facility_name" class="form-control" value="<?= e($data['facility_name']) ?>" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="category" class="form-control" value="<?= e($data['category']) ?>" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Merek</label>
                        <input type="text" name="brand" class="form-control" value="<?= e($data['brand']) ?>">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Tipe / Spesifikasi</label>
                        <input type="text" name="model" class="form-control" value="<?= e($data['model']) ?>">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Nomor Seri</label>
                        <input type="text" name="serial_number" class="form-control" value="<?= e($data['serial_number']) ?>">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" class="form-control" value="<?= e($data['quantity']) ?>" min="1" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Tanggal Pengadaan</label>
                        <input type="date" name="purchase_date" class="form-control" value="<?= e($data['purchase_date']) ?>">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Harga Pengadaan (Rp)</label>
                        <input type="number" name="purchase_price" class="form-control" step="0.01" min="0" value="<?= e($data['purchase_price']) ?>">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Kondisi <span class="text-danger">*</span></label>
                        <select name="condition" class="form-select">
                            <option value="baik" <?= (($data['condition'] ?? 'baik') === 'baik') ? 'selected' : '' ?>>Baik</option>
                            <option value="rusak_ringan" <?= (($data['condition'] ?? '') === 'rusak_ringan') ? 'selected' : '' ?>>Rusak Ringan</option>
                            <option value="rusak_berat" <?= (($data['condition'] ?? '') === 'rusak_berat') ? 'selected' : '' ?>>Rusak Berat</option>
                            <option value="perbaikan" <?= (($data['condition'] ?? '') === 'perbaikan') ? 'selected' : '' ?>>Dalam Perbaikan</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Foto Fasilitas</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Keterangan</label>
                        <textarea name="description" class="form-control" rows="3"><?= e($data['description']) ?></textarea>
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="<?= e(base_url('admin/facilities')) ?>" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
