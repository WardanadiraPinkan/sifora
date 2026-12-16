<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Helpers\AuthHelper;
use Helpers\CSRFHelper;
use Helpers\FlashHelper;
use Helpers\ValidationHelper;
use Models\Facility;

final class FacilityController extends Controller
{
    public function action_index(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 10;
        $filters = [
            'search' => trim((string) ($_GET['search'] ?? '')),
            'room_id' => (int) ($_GET['room_id'] ?? 0),
            'condition' => trim((string) ($_GET['condition'] ?? '')),
        ];
        $result = Facility::findAll($filters, $page, $perPage);

        $roomOptions = [];
        $roomStmt = \Models\Room::getDB()->query('SELECT id, room_code, room_name, building, floor FROM rooms ORDER BY room_code ASC');
        foreach ($roomStmt->fetchAll() as $room) {
            $roomOptions[] = $room;
        }

        $this->render('admin.facilities.index', [
            'result' => $result,
            'filters' => $filters,
            'room_options' => $roomOptions,
        ]);
    }

    public function action_create(): void
    {
        $errors = \Helpers\ValidationHelper::get();
        $this->render('admin.facilities.create', [
            'errors' => $errors,
            'rooms' => $this->roomOptions(),
            'data' => [
                'room_id' => 0,
                'asset_code' => '',
                'facility_name' => '',
                'category' => '',
                'brand' => '',
                'model' => '',
                'serial_number' => '',
                'quantity' => 1,
                'purchase_date' => '',
                'purchase_price' => 0,
                'condition' => 'baik',
                'photo' => '',
                'description' => '',
            ],
        ]);
    }

    public function action_edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $facility = Facility::findById($id);
        if ($facility === null) {
            \Helpers\FlashHelper::set('danger', 'Inventaris fasilitas tidak ditemukan.');
            $this->redirect(\base_url('admin/facilities'));
        }
        $this->render('admin.facilities.edit', [
            'facility' => $facility,
            'errors' => \Helpers\ValidationHelper::get(),
            'rooms' => $this->roomOptions(),
        ]);
    }

    public function action_store(): void
    {
        if (!\Helpers\CSRFHelper::verify()) {
            \Helpers\FlashHelper::set('danger', 'Token CSRF tidak valid.');
            $this->redirect(\base_url('admin/facilities'));
        }

        $errors = \Helpers\ValidationHelper::validate([
            'room_id' => 'required|integer',
            'asset_code' => 'required|max:30|unique:facilities.asset_code',
            'facility_name' => 'required|max:150',
            'category' => 'required|max:80',
            'quantity' => 'required|integer|min:1',
            'condition' => 'required|in:baik,rusak_ringan,rusak_berat,perbaikan',
        ], $_POST);
        \Helpers\ValidationHelper::store($errors);

        if (!empty($errors)) {
            \Helpers\FlashHelper::set('danger', 'Periksa kembali data inventaris fasilitas.');
            $this->redirect(\base_url('admin/facilities/create'));
        }

        $photo = null;
        $upload = \Helpers\UploadHelper::save($_FILES['photo'] ?? null, 'facilities', 5, ['jpg', 'jpeg', 'png', 'gif']);
        if ($upload !== null) {
            $photo = $upload;
        }

        $created = Facility::create([
            'room_id' => (int) \Helpers\ValidationHelper::old('room_id'),
            'asset_code' => \Helpers\ValidationHelper::old('asset_code'),
            'facility_name' => \Helpers\ValidationHelper::old('facility_name'),
            'category' => \Helpers\ValidationHelper::old('category'),
            'brand' => \Helpers\ValidationHelper::old('brand'),
            'model' => \Helpers\ValidationHelper::old('model'),
            'serial_number' => \Helpers\ValidationHelper::old('serial_number'),
            'quantity' => (int) \Helpers\ValidationHelper::old('quantity'),
            'purchase_date' => \Helpers\ValidationHelper::old('purchase_date'),
            'purchase_price' => (float) \Helpers\ValidationHelper::old('purchase_price'),
            'condition' => \Helpers\ValidationHelper::old('condition'),
            'photo' => $photo,
            'description' => \Helpers\ValidationHelper::old('description'),
        ]);

        if ($created > 0) {
            \Models\ActivityLog::record(\Helpers\AuthHelper::id(), 'CREATE_FACILITY', 'FACILITIES', 'Menambahkan inventaris fasilitas baru.');
            \Helpers\FlashHelper::set('success', 'Inventaris fasilitas berhasil ditambahkan.');
        } else {
            \Helpers\FlashHelper::set('danger', 'Gagal menambahkan inventaris fasilitas.');
        }
        $this->redirect(\base_url('admin/facilities'));
    }

    public function action_update(): void
    {
        if (!\Helpers\CSRFHelper::verify()) {
            \Helpers\FlashHelper::set('danger', 'Token CSRF tidak valid.');
            $this->redirect(\base_url('admin/facilities'));
        }
        $errors = \Helpers\ValidationHelper::validate([
            'room_id' => 'required|integer',
            'asset_code' => 'required|max:30|unique:facilities.asset_code,self',
            'facility_name' => 'required|max:150',
            'category' => 'required|max:80',
            'quantity' => 'required|integer|min:1',
            'condition' => 'required|in:baik,rusak_ringan,rusak_berat,perbaikan',
        ], $_POST);
        \Helpers\ValidationHelper::store($errors);
        if (!empty($errors)) {
            \Helpers\FlashHelper::set('danger', 'Periksa kembali data inventaris fasilitas.');
            $this->redirect(\base_url('admin/facilities/edit?id=' . (int) ($_POST['id'] ?? 0)));
        }
        $id = (int) ($_POST['id'] ?? 0);
        $facility = Facility::findById($id);
        if ($facility === null) {
            \Helpers\FlashHelper::set('danger', 'Inventaris fasilitas tidak ditemukan.');
            $this->redirect(\base_url('admin/facilities'));
        }
        $photo = null;
        $upload = \Helpers\UploadHelper::save($_FILES['photo'] ?? null, 'facilities', 5, ['jpg', 'jpeg', 'png', 'gif']);
        if ($upload !== null) {
            $photo = $upload;
        } else {
            $photo = (string) ($facility['photo'] ?? '');
        }

        $updated = Facility::update($id, [
            'room_id' => (int) \Helpers\ValidationHelper::old('room_id'),
            'asset_code' => \Helpers\ValidationHelper::old('asset_code'),
            'facility_name' => \Helpers\ValidationHelper::old('facility_name'),
            'category' => \Helpers\ValidationHelper::old('category'),
            'brand' => \Helpers\ValidationHelper::old('brand'),
            'model' => \Helpers\ValidationHelper::old('model'),
            'serial_number' => \Helpers\ValidationHelper::old('serial_number'),
            'quantity' => (int) \Helpers\ValidationHelper::old('quantity'),
            'purchase_date' => \Helpers\ValidationHelper::old('purchase_date'),
            'purchase_price' => (float) \Helpers\ValidationHelper::old('purchase_price'),
            'condition' => \Helpers\ValidationHelper::old('condition'),
            'photo' => $photo,
            'description' => \Helpers\ValidationHelper::old('description'),
        ]);
        if ($updated) {
            \Models\ActivityLog::record(\Helpers\AuthHelper::id(), 'UPDATE_FACILITY', 'FACILITIES', 'Mengubah data inventaris fasilitas.');
            \Helpers\FlashHelper::set('success', 'Data inventaris fasilitas berhasil diperbarui.');
        } else {
            \Helpers\FlashHelper::set('danger', 'Gagal memperbarui inventaris fasilitas.');
        }
        $this->redirect(\base_url('admin/facilities'));
    }

    public function action_delete(): void
    {
        if (!\Helpers\CSRFHelper::verify()) {
            \Helpers\FlashHelper::set('danger', 'Token CSRF tidak valid.');
            $this->redirect(\base_url('admin/facilities'));
        }
        $id = (int) ($_POST['id'] ?? 0);
        if (Facility::delete($id)) {
            \Models\ActivityLog::record(\Helpers\AuthHelper::id(), 'DELETE_FACILITY', 'FACILITIES', 'Menghapus data inventaris fasilitas.');
            \Helpers\FlashHelper::set('success', 'Data inventaris fasilitas berhasil dihapus.');
        } else {
            \Helpers\FlashHelper::set('danger', 'Gagal menghapus inventaris fasilitas.');
        }
        $this->redirect(\base_url('admin/facilities'));
    }

    private function roomOptions(): array
    {
        $stmt = \Models\Room::getDB()->query('SELECT id, room_code, room_name, building, floor FROM rooms ORDER BY room_code ASC');
        return $stmt->fetchAll();
    }
}
