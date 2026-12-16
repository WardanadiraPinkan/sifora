<?php

declare(strict_types=1);

require_once __DIR__ . '/../../layouts/header.php';
?>
<?php
$breadcrumbItems = [['title' => 'Dashboard', 'url' => base_url('admin/dashboard')], ['title' => 'Laporan Kerusakan', 'url' => base_url('admin/damage-reports')], ['title' => 'Detail Laporan']];
?>
<?php include __DIR__ . '/../../partials/breadcrumb.php'; ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Detail Laporan: <?= e($report['report_code']) ?></h4>
        <a href="<?= e(base_url('admin/damage-reports')) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-navy text-white"><i class="bi bi-file-text me-2"></i>Informasi Laporan</div>
                <div class="card-body">
                    <h5 class="card-title"><?= e($report['title']) ?></h5>
                    <p><?= e($report['description']) ?></p>
                    <div class="row g-3 mt-2">
                        <div class="col-12 col-md-4">
                            <div class="text-muted small">Severity</div>
                            <span class="badge bg-<?= e(\Helpers\FormatHelper::severityBadge($report['severity'] ?? '')) ?>"><?= e(ucfirst($report['severity'] ?? '')) ?></span>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="text-muted small">Status</div>
                            <span class="badge bg-<?= e(\Helpers\FormatHelper::statusBadge($report['status'] ?? '')) ?>"><?= e(ucfirst($report['status'] ?? '')) ?></span>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="text-muted small">Tanggal Laporan</div>
                            <div><?= e(\Helpers\FormatHelper::tanggalIndo($report['reported_at'] ?? '')) ?></div>
                        </div>
                    </div>
                    <?php if (!empty($report['photo'])): ?>
                        <div class="mt-3">
                            <img src="<?= e(base_url('storage/' . $report['photo'])) ?>" alt="Foto kerusakan" class="img-fluid rounded" style="max-height: 300px;">
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-navy text-white"><i class="bi bi-clock-history me-2"></i>Riwayat Status</div>
                <div class="card-body">
                    <?php if (empty($history)): ?>
                        <p class="text-muted mb-0">Belum ada riwayat perubahan status.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Waktu</th>
                                        <th>User</th>
                                        <th>Status Lama</th>
                                        <th>Status Baru</th>
                                        <th>Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($history as $h): ?>
                                        <tr>
                                            <td><?= e(\Helpers\FormatHelper::tanggalIndo($h['created_at'] ?? '')) ?></td>
                                            <td><?= e(($h['user_name'] ?? '') . ' (' . ($h['user_username'] ?? '') . ')') ?></td>
                                            <td><?= e($h['old_status'] ?? '-') ?></td>
                                            <td><span class="badge bg-<?= e(\Helpers\FormatHelper::statusBadge($h['new_status'] ?? '')) ?>"><?= e(ucfirst($h['new_status'] ?? '')) ?></span></td>
                                            <td><?= e($h['notes'] ?? '-') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-navy text-white"><i class="bi bi-gear me-2"></i>Pengelolaan Laporan</div>
                <div class="card-body">
                    <form method="post" action="<?= e(base_url('admin/damage-reports/verify')) ?>" class="mb-2">
                        <?= \Helpers\CSRFHelper::field() ?>
                        <input type="hidden" name="id" value="<?= e($report['id']) ?>">
                        <button type="submit" class="btn btn-success btn-sm w-100" <?= ($report['status'] !== 'diajukan') ? 'disabled' : '' ?>>
                            <i class="bi bi-check2-circle me-1"></i>Verifikasi Laporan
                        </button>
                    </form>

                    <form method="post" action="<?= e(base_url('admin/damage-reports/status')) ?>" class="mb-2">
                        <?= \Helpers\CSRFHelper::field() ?>
                        <input type="hidden" name="id" value="<?= e($report['id']) ?>">
                        <div class="mb-2">
                            <label class="form-label">Ubah Status</label>
                            <select name="status" class="form-select">
                                <option value="diajukan" <?= (($report['status'] ?? 'diajukan') === 'diajukan') ? 'selected' : '' ?>>Diajukan</option>
                                <option value="diverifikasi" <?= (($report['status'] ?? '') === 'diverifikasi') ? 'selected' : '' ?>>Diverifikasi</option>
                                <option value="diproses" <?= (($report['status'] ?? '') === 'diproses') ? 'selected' : '' ?>>Diproses</option>
                                <option value="menunggu_suku_cadang" <?= (($report['status'] ?? '') === 'menunggu_suku_cadang') ? 'selected' : '' ?>>Menunggu Suku Cadang</option>
                                <option value="selesai" <?= (($report['status'] ?? '') === 'selesai') ? 'selected' : '' ?>>Selesai</option>
                                <option value="ditolak" <?= (($report['status'] ?? '') === 'ditolak') ? 'selected' : '' ?>>Ditolak</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Catatan Penanganan</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Catatan..."><?= e('') ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100">Simpan Status</button>
                    </form>

                    <form method="post" action="<?= e(base_url('admin/damage-reports/assign')) ?>">
                        <?= \Helpers\CSRFHelper::field() ?>
                        <input type="hidden" name="id" value="<?= e($report['id']) ?>">
                        <div class="mb-2">
                            <label class="form-label">Penanggung Jawab</label>
                            <select name="admin_id" class="form-select">
                                <?php foreach ($admin_list as $admin): ?>
                                    <option value="<?= e($admin['id']) ?>" <?= ((int) ($report['assigned_admin_id'] ?? 0) === (int) $admin['id']) ? 'selected' : '' ?>><?= e($admin['name']) ?> (<?= e($admin['username']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-outline-primary btn-sm w-100">Tetapkan Petugas</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-3">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-navy text-white"><i class="bi bi-tools me-2"></i>Riwayat Penanganan (Repair Actions)</div>
                <div class="card-body">
                    <?php if (empty($actions)): ?>
                        <p class="text-muted mb-0">Belum ada catatan penanganan.</p>
                    <?php else: ?>
                        <ul class="list-group">
                            <?php foreach ($actions as $action): ?>
                                <li class="list-group-item">
                                    <strong><?= e($action['action_description']) ?></strong>
                                    <div class="text-muted small">Mulai: <?= e(\Helpers\FormatHelper::tanggalIndo($action['start_date'] ?? '')) ?> | Selesai: <?= e(\Helpers\FormatHelper::tanggalIndo($action['completion_date'] ?? '')) ?></div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
