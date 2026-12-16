<?php

declare(strict_types=1);

require_once __DIR__ . '/../layouts/header.php';
?>
<div class="container-fluid">
    <div class="page-head">
        <div>
            <h4><i class="bi bi-speedometer2 me-2"></i>Dashboard Admin</h4>
            <p class="page-head-sub">Ringkasan inventaris dan pengelolaan perbaikan fasilitas ruangan.</p>
        </div>
        <span class="head-badge"><i class="bi bi-building me-1"></i>Jurusan Teknologi Informasi</span>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="text-muted small">Total Pengguna</div>
                            <div class="stat-number"><?= e($total_users ?? 0) ?></div>
                            <div class="text-muted small">Dosen: <?= e($total_dosen ?? 0) ?> | Admin: <?= e($total_admins ?? 0) ?></div>
                        </div>
                        <div class="stat-icon"><i class="bi bi-people"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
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
        <div class="col-6 col-md-4">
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
        <div class="col-6 col-md-4">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="text-muted small">Laporan Kerusakan</div>
                            <div class="stat-number"><?= e($total_reports ?? 0) ?></div>
                            <div class="text-muted small">Belum ditangani: <?= e($unhandled ?? 0) ?></div>
                        </div>
                        <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="text-muted small">Sedang Diproses</div>
                            <div class="stat-number"><?= e($processing ?? 0) ?></div>
                        </div>
                        <div class="stat-icon"><i class="bi bi-tools"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="text-muted small">Selesai</div>
                            <div class="stat-number"><?= e($completed ?? 0) ?></div>
                        </div>
                        <div class="stat-icon"><i class="bi bi-check2-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="text-muted small">Total Pengeluaran Perbaikan</div>
                            <div class="stat-number"><?= \Helpers\FormatHelper::rupiah((float) ($total_pengeluaran ?? 0)) ?></div>
                        </div>
                        <div class="stat-icon"><i class="bi bi-cash-coin"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-navy text-white">
                    <i class="bi bi-clock-history me-2"></i> Laporan Kerusakan Terbaru
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Judul</th>
                                    <th>Ruang</th>
                                    <th>Pelapor</th>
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
                                        <td><?= e($report['reporter_name'] ?? '') ?></td>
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
        <div class="col-12 col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-navy text-white">
                    <i class="bi bi-pie-chart me-2"></i> Kondisi Fasilitas
                </div>
                <div class="card-body">
                    <canvas id="facilityChart" height="180"></canvas>
                </div>
            </div>
            <div class="card shadow-sm">
                <div class="card-header bg-navy text-white">
                    <i class="bi bi-bar-chart me-2"></i> Status Laporan
                </div>
                <div class="card-body">
                    <canvas id="statusChart" height="180"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const facilityCtx = document.getElementById('facilityChart');
    const statusCtx = document.getElementById('statusChart');
    let facilityChart = null;
    let statusChart = null;
    function renderCharts() {
        if (facilityCtx && window.Chart) {
            if (facilityChart) facilityChart.destroy();
            facilityChart = new window.Chart(facilityCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Baik', 'Rusak Ringan', 'Rusak Berat', 'Perbaikan'],
                    datasets: [{
                        label: 'Jumlah Fasilitas',
                        data: [
                            <?= (int) ($facility_condition['baik'] ?? 0) ?>,
                            <?= (int) ($facility_condition['rusak_ringan'] ?? 0) ?>,
                            <?= (int) ($facility_condition['rusak_berat'] ?? 0) ?>,
                            <?= (int) ($facility_condition['perbaikan'] ?? 0) ?>
                        ],
                        backgroundColor: ['#0d47a1', '#1976d2', '#e53935', '#f9a825']
                    }]
                },
                options: { maintainAspectRatio: false }
            });
        }
        if (statusCtx && window.Chart) {
            if (statusChart) statusChart.destroy();
            statusChart = new window.Chart(statusCtx, {
                type: 'bar',
                data: {
                    labels: ['Diajukan', 'Diverifikasi', 'Diproses', 'Menunggu Suku Cadang', 'Selesai', 'Ditolak'],
                    datasets: [{
                        label: 'Jumlah Laporan',
                        data: [
                            <?= (int) ($status_counts['diajukan'] ?? 0) ?>,
                            <?= (int) ($status_counts['diverifikasi'] ?? 0) ?>,
                            <?= (int) ($status_counts['diproses'] ?? 0) ?>,
                            <?= (int) ($status_counts['menunggu_suku_cadang'] ?? 0) ?>,
                            <?= (int) ($status_counts['selesai'] ?? 0) ?>,
                            <?= (int) ($status_counts['ditolak'] ?? 0) ?>
                        ],
                        backgroundColor: '#0d47a1'
                    }]
                },
                options: { maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
            });
        }
    }
    document.addEventListener('DOMContentLoaded', function () {
        renderCharts();
    });
</script>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
