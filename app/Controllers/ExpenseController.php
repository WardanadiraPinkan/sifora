<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Helpers\AuthHelper;
use Helpers\CSRFHelper;
use Helpers\FlashHelper;
use Helpers\ValidationHelper;
use Models\Expense;
use Models\ExpenseItem;

final class ExpenseController extends Controller
{
    public function action_index(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 10;
        $filters = [
            'damage_report_id' => (int) ($_GET['damage_report_id'] ?? 0),
            'expense_category' => trim((string) ($_GET['expense_category'] ?? '')),
            'transaction_date' => trim((string) ($_GET['transaction_date'] ?? '')),
        ];
        $result = Expense::findAll($filters, $page, $perPage);

        $this->render('admin.expenses.index', [
            'result' => $result,
            'filters' => $filters,
        ]);
    }

    public function action_create(): void
    {
        $errors = \Helpers\ValidationHelper::get();
        $this->render('admin.expenses.create', [
            'errors' => $errors,
            'damage_reports' => \Models\DamageReport::getDB()->query('SELECT id, report_code, title FROM damage_reports ORDER BY id DESC LIMIT 100')->fetchAll(),
            'items' => [],
            'data' => [
                'transaction_code' => '',
                'damage_report_id' => 0,
                'transaction_date' => date('Y-m-d'),
                'expense_category' => '',
                'vendor' => '',
                'total_amount' => 0,
                'description' => '',
                'proof_file' => '',
                'recorded_by' => \Helpers\AuthHelper::id(),
            ],
        ]);
    }

    public function action_edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $expense = Expense::findById($id);
        if ($expense === null) {
            \Helpers\FlashHelper::set('danger', 'Transaksi pengeluaran tidak ditemukan.');
            $this->redirect(\base_url('admin/expenses'));
        }
        $items = ExpenseItem::findAllByExpense((int) $expense['id']);
        $this->render('admin.expenses.edit', [
            'expense' => $expense,
            'items' => $items,
            'damage_reports' => \Models\DamageReport::getDB()->query('SELECT id, report_code, title FROM damage_reports ORDER BY id DESC LIMIT 100')->fetchAll(),
        ]);
    }

    public function action_update(): void
    {
        if (!\Helpers\CSRFHelper::verify()) {
            \Helpers\FlashHelper::set('danger', 'Token CSRF tidak valid.');
            $this->redirect(\base_url('admin/expenses'));
        }
        $errors = \Helpers\ValidationHelper::validate([
            'transaction_code' => 'required|max:30|unique:expenses.transaction_code,self',
            'damage_report_id' => 'integer',
            'transaction_date' => 'required',
            'expense_category' => 'required|max:80',
            'vendor' => 'max:120',
        ], $_POST);
        \Helpers\ValidationHelper::store($errors);
        if (!empty($errors)) {
            \Helpers\FlashHelper::set('danger', 'Periksa kembali data pengeluaran.');
            $this->redirect(\base_url('admin/expenses/edit?id=' . (int) ($_POST['id'] ?? 0)));
        }

        $id = (int) ($_POST['id'] ?? 0);
        $expense = Expense::findById($id);
        if ($expense === null) {
            \Helpers\FlashHelper::set('danger', 'Transaksi pengeluaran tidak ditemukan.');
            $this->redirect(\base_url('admin/expenses'));
        }

        $items = isset($_POST['items']) && is_array($_POST['items']) ? $_POST['items'] : [];
        $totalAmount = $this->calculateItemsTotal($items);

        $updated = Expense::update($id, [
            'transaction_code' => \Helpers\ValidationHelper::old('transaction_code'),
            'damage_report_id' => \Helpers\ValidationHelper::old('damage_report_id'),
            'transaction_date' => \Helpers\ValidationHelper::old('transaction_date'),
            'expense_category' => \Helpers\ValidationHelper::old('expense_category'),
            'vendor' => \Helpers\ValidationHelper::old('vendor'),
            'total_amount' => $totalAmount,
            'description' => \Helpers\ValidationHelper::old('description'),
            'proof_file' => \Helpers\ValidationHelper::old('proof_file'),
            'recorded_by' => (int) $expense['recorded_by'],
        ]);

        if ($updated) {
            // Sinkronisasi item pengeluaran.
            $existingItems = ExpenseItem::findAllByExpense((int) $expense['id']);
            foreach ($existingItems as $existingItem) {
                ExpenseItem::delete((int) $existingItem['id']);
            }
            foreach ($items as $item) {
                if (empty(trim((string) ($item['item_name'] ?? '')))) {
                    continue;
                }
                ExpenseItem::create((int) $expense['id'], [
                    'item_name' => trim((string) $item['item_name']),
                    'quantity' => (int) ($item['quantity'] ?? 1),
                    'unit_price' => (float) ($item['unit_price'] ?? 0),
                ]);
            }
            \Models\ActivityLog::record(\Helpers\AuthHelper::id(), 'UPDATE_EXPENSE', 'EXPENSES', 'Mengubah data pengeluaran perbaikan.');
            \Helpers\FlashHelper::set('success', 'Data pengeluaran berhasil diperbarui.');
        } else {
            \Helpers\FlashHelper::set('danger', 'Gagal memperbarui pengeluaran.');
        }
        $this->redirect(\base_url('admin/expenses'));
    }

    public function action_createSubmit(): void
    {
        if (!\Helpers\CSRFHelper::verify()) {
            \Helpers\FlashHelper::set('danger', 'Token CSRF tidak valid.');
            $this->redirect(\base_url('admin/expenses/create'));
        }
        $errors = \Helpers\ValidationHelper::validate([
            'transaction_code' => 'required|max:30|unique:expenses.transaction_code,self',
            'damage_report_id' => 'integer',
            'transaction_date' => 'required',
            'expense_category' => 'required|max:80',
            'vendor' => 'max:120',
        ], $_POST);
        \Helpers\ValidationHelper::store($errors);
        if (!empty($errors)) {
            \Helpers\FlashHelper::set('danger', 'Periksa kembali data pengeluaran.');
            $this->redirect(\base_url('admin/expenses/create'));
        }

        $items = isset($_POST['items']) && is_array($_POST['items']) ? $_POST['items'] : [];
        $totalAmount = $this->calculateItemsTotal($items);

        $expenseId = Expense::create([
            'transaction_code' => \Helpers\ValidationHelper::old('transaction_code'),
            'damage_report_id' => \Helpers\ValidationHelper::old('damage_report_id'),
            'transaction_date' => \Helpers\ValidationHelper::old('transaction_date'),
            'expense_category' => \Helpers\ValidationHelper::old('expense_category'),
            'vendor' => \Helpers\ValidationHelper::old('vendor'),
            'total_amount' => $totalAmount,
            'description' => \Helpers\ValidationHelper::old('description'),
            'proof_file' => \Helpers\ValidationHelper::old('proof_file'),
            'recorded_by' => (int) \Helpers\AuthHelper::id(),
        ]);

        foreach ($items as $item) {
            if (empty(trim((string) ($item['item_name'] ?? '')))) {
                continue;
            }
            ExpenseItem::create((int) $expenseId, [
                'item_name' => trim((string) $item['item_name']),
                'quantity' => (int) ($item['quantity'] ?? 1),
                'unit_price' => (float) ($item['unit_price'] ?? 0),
            ]);
        }

        \Models\ActivityLog::record(\Helpers\AuthHelper::id(), 'CREATE_EXPENSE', 'EXPENSES', 'Mencatat pengeluaran perbaikan.');
        \Helpers\FlashHelper::set('success', 'Data pengeluaran berhasil disimpan.');
        $this->redirect(\base_url('admin/expenses'));
    }

    public function action_delete(): void
    {
        if (!\Helpers\CSRFHelper::verify()) {
            \Helpers\FlashHelper::set('danger', 'Token CSRF tidak valid.');
            $this->redirect(\base_url('admin/expenses'));
        }
        $id = (int) ($_POST['id'] ?? 0);
        if (Expense::delete($id)) {
            \Models\ActivityLog::record(\Helpers\AuthHelper::id(), 'DELETE_EXPENSE', 'EXPENSES', 'Menghapus data pengeluaran perbaikan.');
            \Helpers\FlashHelper::set('success', 'Data pengeluaran berhasil dihapus.');
        } else {
            \Helpers\FlashHelper::set('danger', 'Gagal menghapus pengeluaran.');
        }
        $this->redirect(\base_url('admin/expenses'));
    }

    /**
     * Total biaya selalu dihitung dari item, bukan dari input user.
     */
    private function calculateItemsTotal(array $items): float
    {
        $total = 0.0;
        foreach ($items as $item) {
            if (!is_array($item) || trim((string) ($item['item_name'] ?? '')) === '') {
                continue;
            }
            $quantity = max(0, (int) ($item['quantity'] ?? 0));
            $unitPrice = max(0, (float) ($item['unit_price'] ?? 0));
            $total += $quantity * $unitPrice;
        }

        return $total;
    }
}
