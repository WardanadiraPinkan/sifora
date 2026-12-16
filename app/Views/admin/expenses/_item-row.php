<?php

declare(strict_types=1);

$rowIndex = $rowIndex ?? 0;
$rowItem = $rowItem ?? [];
$rowSaved = $rowSaved ?? false;
$rowName = (string) ($rowItem['item_name'] ?? '');
$rowQty = (int) ($rowItem['quantity'] ?? 1);
$rowPrice = (float) ($rowItem['unit_price'] ?? 0);
$rowSubtotal = $rowQty * $rowPrice;
$readonly = $rowSaved ? ' readonly' : '';
?>
<div class="item-row border rounded-3 p-2 mb-2<?= $rowSaved ? ' is-saved' : '' ?>" data-saved="<?= $rowSaved ? '1' : '0' ?>">
    <div class="row g-2 align-items-end">
        <div class="col-12 col-md-4">
            <label class="form-label small mb-1">Nama Barang / Jasa</label>
            <input type="text" name="items[<?= e($rowIndex) ?>][item_name]" class="form-control item-name"
                   value="<?= e($rowName) ?>" placeholder="Nama barang / jasa" required<?= $readonly ?>>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small mb-1">Qty</label>
            <input type="number" name="items[<?= e($rowIndex) ?>][quantity]" class="form-control item-qty"
                   min="1" value="<?= e($rowQty) ?>" required<?= $readonly ?>>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small mb-1">Harga Satuan</label>
            <input type="number" name="items[<?= e($rowIndex) ?>][unit_price]" class="form-control item-price"
                   step="0.01" min="0" value="<?= e($rowPrice) ?>" required<?= $readonly ?>>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small mb-1">Subtotal</label>
            <input type="text" class="form-control item-subtotal" value="<?= e(\Helpers\FormatHelper::rupiah($rowSubtotal)) ?>" readonly tabindex="-1">
        </div>
        <div class="col-6 col-md-2 d-flex gap-1">
            <?php if ($rowSaved): ?>
                <button type="button" class="btn btn-sm btn-outline-secondary save-item">
                    <i class="bi bi-pencil-square me-1"></i>Ubah
                </button>
            <?php else: ?>
                <button type="button" class="btn btn-sm btn-outline-primary save-item">
                    <i class="bi bi-check2 me-1"></i>Simpan
                </button>
            <?php endif; ?>
            <button type="button" class="btn btn-sm btn-outline-danger remove-item" title="Hapus item">
                <i class="bi bi-trash"></i>
            </button>
        </div>
    </div>
</div>
