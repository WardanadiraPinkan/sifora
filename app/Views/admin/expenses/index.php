<?php

declare(strict_types=1);

require_once __DIR__ . '/../../layouts/header.php';
?>
<?php $breadcrumbItems = [['title' => 'Dashboard', 'url' => base_url('admin/dashboard')], ['title' => 'Pengeluaran Perbaikan', 'url' => base_url('admin/expenses')], ['title' => 'Rekap Biaya']]; ?>
<?php include __DIR__ . '/../../partials/breadcrumb.php'; ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0"><i class="bi bi-cash-coin me-2"></i>Pencatatan Pengeluaran Perbaikan</h4>
        <a href="<?= e(base_url('admin/expenses/create')) ?>" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Catat Pengeluaran</a>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-md-6">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="text-muted small">Total Pengeluaran</div>
                    <div class="stat-number"><?= \Helpers\FormatHelper::rupiah((float) ($result['total_amount'] ?? 0)) ?></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="text-muted small">Jumlah Transaksi</div>
                    <div class="stat-number"><?= e($result['total']) ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Tanggal</th>
                        <th>Laporan Terkait</th>
                        <th>Kategori</th>
                        <th>Vendor</th>
                        <th>Total</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($result['items'])): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data pengeluaran.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($result['items'] as $item): ?>
                        <tr>
                            <td><span class="badge bg-navy"><?= e($item['transaction_code']) ?></span></td>
                            <td><?= e(\Helpers\FormatHelper::tanggalIndo($item['transaction_date'] ?? '')) ?></td>
                            <td><?= e($item['damage_report_id'] ? ('#' . $item['damage_report_id']) : '-') ?></td>
                            <td><?= e($item['expense_category']) ?></td>
                            <td><?= e($item['vendor'] ?? '-') ?></td>
                            <td><?= \Helpers\FormatHelper::rupiah((float) $item['total_amount']) ?></td>
                            <td class="text-end">
                                <a href="<?= e(base_url('admin/expenses/edit?id=' . $item['id'])) ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                                <form method="post" action="<?= e(base_url('admin/expenses/delete')) ?>" class="d-inline" onsubmit="return confirm('Hapus data pengeluaran ini?');">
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
    </div>
</div>
<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
