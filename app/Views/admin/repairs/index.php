<?php

declare(strict_types=1);

require_once __DIR__ . '/../../layouts/header.php';
?>
<?php $breadcrumbItems = [['title' => 'Dashboard', 'url' => base_url('admin/dashboard')], ['title' => 'Penanganan Perbaikan', 'url' => base_url('admin/repairs')], ['title' => 'Monitoring']]; ?>
<?php include __DIR__ . '/../../partials/breadcrumb.php'; ?>
<div class="container-fluid">
    <h4 class="mb-3"><i class="bi bi-wrench me-2"></i>Penanganan dan Monitoring Perbaikan</h4>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="get" action="<?= e(base_url('admin/repairs')) ?>">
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
                    <div class="col-12 col-md-3">
                        <label class="form-label">Petugas Penanganan</label>
                        <select name="admin_id" class="form-select">
                            <option value="">Semua</option>
                            <?php foreach (($admin_list ?? []) as $admin): ?>
                                <option value="<?= e($admin['id']) ?>" <?= ((int) ($filters['admin_id'] ?? 0) === (int) $admin['id']) ? 'selected' : '' ?>><?= e($admin['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-outline-primary">Filter</button>
                        <a href="<?= e(base_url('admin/repairs')) ?>" class="btn btn-outline-secondary">Reset</a>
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
                        <th>Pelapor</th>
                        <th>Tanggal Laporan</th>
                        <th>Status</th>
                        <th>Petugas</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($result['items'])): ?>
                        <tr><td colspan="9" class="text-center text-muted py-4">Belum ada laporan untuk ditangani.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($result['items'] as $item): ?>
                        <tr>
                            <td><span class="badge bg-navy"><?= e($item['report_code']) ?></span></td>
                            <td><?= e($item['title']) ?></td>
                            <td><?= e(($item['room_code'] ?? '') . ' - ' . ($item['room_name'] ?? '')) ?></td>
                            <td><?= e($item['facility_name'] ?? '-') ?></td>
                            <td><?= e($item['reporter_name'] ?? '') ?></td>
                            <td><?= e(\Helpers\FormatHelper::tanggalIndo($item['reported_at'] ?? '')) ?></td>
                            <td><span class="badge bg-<?= e(\Helpers\FormatHelper::statusBadge($item['status'] ?? '')) ?>"><?= e(ucfirst($item['status'] ?? '')) ?></span></td>
                            <td><?= e($item['assigned_admin_id'] ? ($admin_names[$item['assigned_admin_id']] ?? '-') : '-') ?></td>
                            <td class="text-end">
                                <a href="<?= e(base_url('admin/damage-reports/detail?id=' . $item['id'])) ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-eye"></i></a>
                                <button type="button" class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#actionModal<?= e($item['id']) ?>">
                                    <i class="bi bi-journal-plus"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php foreach ($result['items'] as $item): ?>
    <div class="modal fade" id="actionModal<?= e($item['id']) ?>" tabindex="-1" aria-labelledby="actionModalLabel<?= e($item['id']) ?>" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="post" action="<?= e(base_url('admin/repairs/action')) ?>">
                    <?= \Helpers\CSRFHelper::field() ?>
                    <input type="hidden" name="damage_report_id" value="<?= e($item['id']) ?>">
                    <div class="modal-header">
                        <h5 class="modal-title" id="actionModalLabel<?= e($item['id']) ?>">Tambah Tindakan Penanganan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-2">
                            <label class="form-label">Deskripsi Tindakan <span class="text-danger">*</span></label>
                            <textarea name="action_description" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label">Tanggal Mulai</label>
                                <input type="date" name="start_date" class="form-control">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Tanggal Selesai</label>
                                <input type="date" name="completion_date" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Tindakan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>
<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
