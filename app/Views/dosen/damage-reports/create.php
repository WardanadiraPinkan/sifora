<?php

declare(strict_types=1);

require_once __DIR__ . '/../../layouts/header.php';
?>
<?php $breadcrumbItems = [['title' => 'Dashboard', 'url' => base_url('dosen/dashboard')], ['title' => 'Buat Laporan Kerusakan']]; ?>
<?php include __DIR__ . '/../../partials/breadcrumb.php'; ?>
<div class="container-fluid">
    <h4 class="mb-3"><i class="bi bi-plus-circle me-2"></i>Buat Laporan Kerusakan</h4>
    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post" enctype="multipart/form-data" action="<?= e(base_url('dosen/damage-reports/store')) ?>">
                <?= \Helpers\CSRFHelper::field() ?>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label">Ruangan <span class="text-danger">*</span></label>
                        <select name="room_id" class="form-select" required>
                            <option value="">-- Pilih Ruangan --</option>
                            <?php foreach (($rooms ?? []) as $room): ?>
                                <option value="<?= e($room['id']) ?>" <?= (\Helpers\ValidationHelper::old('room_id') === (string) $room['id']) ? 'selected' : '' ?>><?= e(($room['room_code'] ?? '') . ' - ' . ($room['room_name'] ?? '')) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Fasilitas yang Mengalami Kerusakan <span class="text-danger">*</span></label>
                        <select name="facility_id" class="form-select" required>
                            <option value="">-- Pilih Fasilitas --</option>
                            <?php foreach (($facilities ?? []) as $facility): ?>
                                <option value="<?= e($facility['id']) ?>" <?= (\Helpers\ValidationHelper::old('facility_id') === (string) $facility['id']) ? 'selected' : '' ?>><?= e(($facility['asset_code'] ?? '') . ' - ' . ($facility['facility_name'] ?? '')) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Judul Kerusakan <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="<?= e(\Helpers\ValidationHelper::old('title')) ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Deskripsi Kerusakan <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="4" required><?= e(\Helpers\ValidationHelper::old('description')) ?></textarea>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Tingkat Kerusakan <span class="text-danger">*</span></label>
                        <select name="severity" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <option value="ringan" <?= (\Helpers\ValidationHelper::old('severity') === 'ringan') ? 'selected' : '' ?>>Ringan</option>
                            <option value="sedang" <?= (\Helpers\ValidationHelper::old('severity') === 'sedang') ? 'selected' : '' ?>>Sedang</option>
                            <option value="berat" <?= (\Helpers\ValidationHelper::old('severity') === 'berat') ? 'selected' : '' ?>>Berat</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Upload Foto Kerusakan</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Kirim Laporan</button>
                    <a href="<?= e(base_url('dosen/damage-reports')) ?>" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
