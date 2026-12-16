<?php

declare(strict_types=1);

require_once __DIR__ . '/../layouts/header.php';
?>
<div class="container-fluid">
    <div class="page-head">
        <div>
            <h4><i class="bi bi-speedometer2 me-2"></i>Dashboard Dosen</h4>
            <p class="page-head-sub">Pantau fasilitas, laporan kerusakan, dan progres perbaikan Anda.</p>
        </div>
        <span class="head-badge"><i class="bi bi-person-badge me-1"></i>Halo, <?= e(($user['name'] ?? '')) ?></span>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="text-muted small">Ruangan</div>
                            <div class="stat-number"><?= e($total_rooms ?? 0) ?></div>
                        </div>
                        <div class="stat-icon"><i class="bi bi-door-open"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="text-muted small">Inventaris Fasilitas</div>
                            <div class="stat-number"><?= e($total_facilities ?? 0) ?></div>
                        </div>
                        <div class="stat-icon"><i class="bi bi-tools"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="text-muted small">Total Laporan Saya</div>
                            <div class="stat-number"><?= e($my_reports_total ?? 0) ?></div>
                        </div>
                        <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="text-muted small">Selesai</div>
                            <div class="stat-number"><?= e($my_status_counts['selesai'] ?? 0) ?></div>
                        </div>
                        <div class="stat-icon"><i class="bi bi-check2-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-navy text-white d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock-history me-2"></i> Aktivitas / Laporan Terbaru Saya</span>
                    <a href="<?= e(base_url('dosen/damage-reports/create')) ?>" class="btn btn-sm btn-light">
                        <i class="bi bi-plus-circle me-1"></i>Buat Laporan
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Judul</th>
                                    <th>Ruang</th>
                                    <th>Fasilitas</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recent_reports)): ?>
                                    <tr><td colspan="6" class="text-center text-muted">Belum ada laporan kerusakan.</td></tr>
                                <?php endif; ?>
                                <?php foreach ($recent_reports as $report): ?>
                                    <tr>
                                        <td><?= e($report['report_code']) ?></td>
                                        <td><?= e($report['title']) ?></td>
                                        <td><?= e(($report['room_code'] ?? '') . ' - ' . ($report['room_name'] ?? '')) ?></td>
                                        <td><?= e($report['facility_name'] ?? '-') ?></td>
                                        <td><span class="badge bg-<?= e(\Helpers\FormatHelper::statusBadge($report['status'] ?? '')) ?>"><?= e(ucfirst((string) ($report['status'] ?? ''))) ?></span></td>
                                        <td><?= e(\Helpers\FormatHelper::tanggalIndo($report['reported_at'] ?? '')) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
