<?php

declare(strict_types=1);

require_once __DIR__ . '/../../layouts/header.php';
?>
<?php $breadcrumbItems = [['title' => 'Dashboard', 'url' => base_url('admin/dashboard')], ['title' => 'Pengeluaran Perbaikan', 'url' => base_url('admin/expenses')], ['title' => 'Catat Pengeluaran']]; ?>
<?php include __DIR__ . '/../../partials/breadcrumb.php'; ?>
<div class="container-fluid">
    <h4 class="mb-3"><i class="bi bi-cash-coin me-2"></i>Catat Pengeluaran Perbaikan</h4>
    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post" enctype="multipart/form-data" action="<?= e(base_url('admin/expenses/createSubmit')) ?>">
                <?= \Helpers\CSRFHelper::field() ?>
                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <label class="form-label">No. Transaksi <span class="text-danger">*</span></label>
                        <input type="text" name="transaction_code" class="form-control" value="<?= e($data['transaction_code']) ?>" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Tanggal Pengeluaran <span class="text-danger">*</span></label>
                        <input type="date" name="transaction_date" class="form-control" value="<?= e($data['transaction_date']) ?>" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="expense_category" class="form-control" value="<?= e($data['expense_category']) ?>" placeholder="Mis: Sparepart, Jasa, Biaya Operasional" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Nama Fasilitas / Laporan</label>
                        <select name="damage_report_id" class="form-select">
                            <option value="">-- Tidak Terkait --</option>
                            <?php foreach (($damage_reports ?? []) as $report): ?>
                                <option value="<?= e($report['id']) ?>" <?= ((int) ($data['damage_report_id'] ?? 0) === (int) $report['id']) ? 'selected' : '' ?>><?= e($report['report_code']) ?> - <?= e($report['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Nama Toko / Penyedia</label>
                        <input type="text" name="vendor" class="form-control" value="<?= e($data['vendor']) ?>">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Total Biaya</label>
                        <input type="text" name="total_amount" id="totalAmount" class="form-control" value="<?= e(\Helpers\FormatHelper::rupiah((float) $data['total_amount'])) ?>" readonly>
                        <div class="form-text">Dihitung otomatis dari seluruh item pengeluaran.</div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Bukti Transaksi / Nota</label>
                        <input type="file" name="proof_file" class="form-control" accept="image/*,.pdf">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Keterangan</label>
                        <textarea name="description" class="form-control" rows="2"><?= e($data['description']) ?></textarea>
                    </div>

                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-start mb-2 gap-2 flex-wrap">
                            <div>
                                <label class="form-label mb-0">Item Pengeluaran</label>
                                <div class="text-muted small">Isi item, lalu klik <strong>Simpan</strong> pada baris. Total biaya terisi otomatis.</div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="addItemRow">
                                <i class="bi bi-plus-lg me-1"></i>Tambah Item
                            </button>
                        </div>
                        <div id="itemsContainer" data-next-index="1">
                            <?php $rowIndex = 0; $rowItem = []; $rowSaved = false; include __DIR__ . '/_item-row.php'; ?>
                        </div>
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="<?= e(base_url('admin/expenses')) ?>" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="<?= e(base_url('assets/js/expense-form.js')) ?>"></script>
<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
