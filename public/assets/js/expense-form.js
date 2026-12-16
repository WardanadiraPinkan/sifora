(function () {
    'use strict';

    const container = document.getElementById('itemsContainer');
    const totalInput = document.getElementById('totalAmount');
    const addButton = document.getElementById('addItemRow');

    if (!container || !totalInput) {
        return;
    }

    let nextIndex = parseInt(container.dataset.nextIndex || '0', 10) || 1;

    const numberValue = function (input) {
        const raw = input && input.value !== undefined ? input.value : '0';
        const value = parseFloat(String(raw).replace(',', '.'));

        return Number.isFinite(value) ? value : 0;
    };

    const rupiah = function (value) {
        return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Math.round(value || 0));
    };

    function recalc() {
        let total = 0;

        container.querySelectorAll('.item-row').forEach(function (row) {
            const qty = Math.max(0, numberValue(row.querySelector('.item-qty')));
            const price = Math.max(0, numberValue(row.querySelector('.item-price')));
            const subtotal = qty * price;
            const output = row.querySelector('.item-subtotal');

            if (output) {
                output.value = rupiah(subtotal);
            }

            total += subtotal;
        });

        totalInput.value = rupiah(total);
    }

    function setSaved(row, saved) {
        row.dataset.saved = saved ? '1' : '0';
        row.classList.toggle('is-saved', saved);

        row.querySelectorAll('.item-name, .item-qty, .item-price').forEach(function (input) {
            if (saved) {
                input.setAttribute('readonly', 'readonly');
            } else {
                input.removeAttribute('readonly');
            }
        });

        const button = row.querySelector('.save-item');
        if (button) {
            button.innerHTML = saved
                ? '<i class="bi bi-pencil-square me-1"></i>Ubah'
                : '<i class="bi bi-check2 me-1"></i>Simpan';
            button.classList.toggle('btn-outline-secondary', saved);
            button.classList.toggle('btn-outline-primary', !saved);
        }
    }

    function validateRow(row) {
        let valid = true;

        row.querySelectorAll('.item-name, .item-qty, .item-price').forEach(function (input) {
            input.classList.remove('is-invalid');
            if (!input.checkValidity()) {
                input.classList.add('is-invalid');
                valid = false;
            }
        });

        if (!valid) {
            const firstInvalid = row.querySelector('.is-invalid');
            if (firstInvalid) {
                firstInvalid.focus();
            }
        }

        return valid;
    }

    function buildRow(index) {
        const row = document.createElement('div');
        row.className = 'item-row border rounded-3 p-2 mb-2';
        row.dataset.saved = '0';
        row.innerHTML =
            '<div class="row g-2 align-items-end">' +
                '<div class="col-12 col-md-4">' +
                    '<label class="form-label small mb-1">Nama Barang / Jasa</label>' +
                    '<input type="text" name="items[' + index + '][item_name]" class="form-control item-name" placeholder="Nama barang / jasa" required>' +
                '</div>' +
                '<div class="col-6 col-md-2">' +
                    '<label class="form-label small mb-1">Qty</label>' +
                    '<input type="number" name="items[' + index + '][quantity]" class="form-control item-qty" min="1" value="1" required>' +
                '</div>' +
                '<div class="col-6 col-md-2">' +
                    '<label class="form-label small mb-1">Harga Satuan</label>' +
                    '<input type="number" name="items[' + index + '][unit_price]" class="form-control item-price" step="0.01" min="0" value="0" required>' +
                '</div>' +
                '<div class="col-6 col-md-2">' +
                    '<label class="form-label small mb-1">Subtotal</label>' +
                    '<input type="text" class="form-control item-subtotal" value="Rp 0" readonly tabindex="-1">' +
                '</div>' +
                '<div class="col-6 col-md-2 d-flex gap-1">' +
                    '<button type="button" class="btn btn-sm btn-outline-primary save-item"><i class="bi bi-check2 me-1"></i>Simpan</button>' +
                    '<button type="button" class="btn btn-sm btn-outline-danger remove-item" title="Hapus item"><i class="bi bi-trash"></i></button>' +
                '</div>' +
            '</div>';

        return row;
    }

    container.addEventListener('input', function (event) {
        const target = event.target;
        if (!(target instanceof HTMLElement)) {
            return;
        }

        if (target.matches('.item-name, .item-qty, .item-price')) {
            target.classList.remove('is-invalid');
            recalc();
        }
    });

    container.addEventListener('click', function (event) {
        const target = event.target;
        if (!(target instanceof HTMLElement)) {
            return;
        }

        const row = target.closest('.item-row');
        if (!row) {
            return;
        }

        if (target.closest('.save-item')) {
            if (row.dataset.saved === '1') {
                setSaved(row, false);
                const nameInput = row.querySelector('.item-name');
                if (nameInput) {
                    nameInput.focus();
                }
            } else if (validateRow(row)) {
                setSaved(row, true);
            }
            recalc();
        }

        if (target.closest('.remove-item')) {
            row.remove();
            recalc();
        }
    });

    if (addButton) {
        addButton.addEventListener('click', function () {
            const row = buildRow(nextIndex++);
            container.appendChild(row);
            recalc();
            const nameInput = row.querySelector('.item-name');
            if (nameInput) {
                nameInput.focus();
            }
        });
    }

    container.querySelectorAll('.item-row').forEach(function (row) {
        if (row.dataset.saved === '1') {
            setSaved(row, true);
        }
    });

    recalc();
})();
