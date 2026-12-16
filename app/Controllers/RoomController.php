<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Helpers\AuthHelper;
use Helpers\CSRFHelper;
use Helpers\FlashHelper;
use Helpers\ValidationHelper;
use Models\Room;

final class RoomController extends Controller
{
    public function action_index(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 10;
        $filters = [
            'building' => trim((string) ($_GET['building'] ?? '')),
            'floor' => trim((string) ($_GET['floor'] ?? '')),
            'status' => trim((string) ($_GET['status'] ?? '')),
        ];
        $result = Room::findAll($filters, $page, $perPage);

        $this->render('admin.rooms.index', [
            'result' => $result,
            'filters' => $filters,
            'buildings' => $this->buildingOptions(),
        ]);
    }

    public function action_create(): void
    {
        $errors = \Helpers\ValidationHelper::get();
        $this->render('admin.rooms.create', [
            'errors' => $errors,
            'data' => [
                'room_code' => '',
                'room_name' => '',
                'building' => '',
                'floor' => 5,
                'description' => '',
                'status' => 'kosong',
            ],
        ]);
    }

    public function action_edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $room = Room::findById($id);
        if ($room === null) {
            \Helpers\FlashHelper::set('danger', 'Ruangan tidak ditemukan.');
            $this->redirect(\base_url('admin/rooms'));
        }
        $this->render('admin.rooms.edit', [
            'room' => $room,
            'errors' => \Helpers\ValidationHelper::get(),
            'buildings' => $this->buildingOptions(),
        ]);
    }

    public function action_store(): void
    {
        if (!\Helpers\CSRFHelper::verify()) {
            \Helpers\FlashHelper::set('danger', 'Token CSRF tidak valid.');
            $this->redirect(\base_url('admin/rooms'));
        }

        $errors = \Helpers\ValidationHelper::validate([
            'room_code' => 'required|max:20|unique:rooms.room_code',
            'room_name' => 'required|max:120',
            'building' => 'required|max:60',
            'floor' => 'required|integer',
            'status' => 'required|in:digunakan,kosong',
        ], $_POST);
        \Helpers\ValidationHelper::store($errors);

        if (!empty($errors)) {
            \Helpers\FlashHelper::set('danger', 'Periksa kembali data ruangan.');
            $this->redirect(\base_url('admin/rooms/create'));
        }

        $created = Room::create([
            'room_code' => \Helpers\ValidationHelper::old('room_code'),
            'room_name' => \Helpers\ValidationHelper::old('room_name'),
            'building' => \Helpers\ValidationHelper::old('building'),
            'floor' => (int) \Helpers\ValidationHelper::old('floor'),
            'description' => \Helpers\ValidationHelper::old('description'),
            'status' => \Helpers\ValidationHelper::old('status'),
        ]);

        if ($created > 0) {
            \Models\ActivityLog::record(\Helpers\AuthHelper::id(), 'CREATE_ROOM', 'ROOMS', 'Menambahkan ruangan baru.');
            \Helpers\FlashHelper::set('success', 'Ruangan berhasil ditambahkan.');
        } else {
            \Helpers\FlashHelper::set('danger', 'Gagal menambahkan ruangan.');
        }
        $this->redirect(\base_url('admin/rooms'));
    }

    public function action_update(): void
    {
        if (!\Helpers\CSRFHelper::verify()) {
            \Helpers\FlashHelper::set('danger', 'Token CSRF tidak valid.');
            $this->redirect(\base_url('admin/rooms'));
        }

        $errors = \Helpers\ValidationHelper::validate([
            'room_code' => 'required|max:20|unique:rooms.room_code,self',
            'room_name' => 'required|max:120',
            'building' => 'required|max:60',
            'floor' => 'required|integer',
            'status' => 'required|in:digunakan,kosong',
        ], $_POST);
        \Helpers\ValidationHelper::store($errors);

        if (!empty($errors)) {
            \Helpers\FlashHelper::set('danger', 'Periksa kembali data ruangan.');
            $this->redirect(\base_url('admin/rooms/edit?id=' . (int) ($_POST['id'] ?? 0)));
        }

        $id = (int) ($_POST['id'] ?? 0);
        $room = Room::findById($id);
        if ($room === null) {
            \Helpers\FlashHelper::set('danger', 'Ruangan tidak ditemukan.');
            $this->redirect(\base_url('admin/rooms'));
        }

        $updated = Room::update($id, [
            'room_code' => \Helpers\ValidationHelper::old('room_code'),
            'room_name' => \Helpers\ValidationHelper::old('room_name'),
            'building' => \Helpers\ValidationHelper::old('building'),
            'floor' => (int) \Helpers\ValidationHelper::old('floor'),
            'description' => \Helpers\ValidationHelper::old('description'),
            'status' => \Helpers\ValidationHelper::old('status'),
        ]);

        if ($updated) {
            \Models\ActivityLog::record(\Helpers\AuthHelper::id(), 'UPDATE_ROOM', 'ROOMS', 'Mengubah data ruangan.');
            \Helpers\FlashHelper::set('success', 'Data ruangan berhasil diperbarui.');
        } else {
            \Helpers\FlashHelper::set('danger', 'Gagal memperbarui ruangan.');
        }
        $this->redirect(\base_url('admin/rooms'));
    }

    public function action_delete(): void
    {
        if (!\Helpers\CSRFHelper::verify()) {
            \Helpers\FlashHelper::set('danger', 'Token CSRF tidak valid.');
            $this->redirect(\base_url('admin/rooms'));
        }
        $id = (int) ($_POST['id'] ?? 0);
        $room = Room::findById($id);
        if ($room === null) {
            \Helpers\FlashHelper::set('danger', 'Ruangan tidak ditemukan.');
            $this->redirect(\base_url('admin/rooms'));
        }
        if (Room::delete($id)) {
            \Models\ActivityLog::record(\Helpers\AuthHelper::id(), 'DELETE_ROOM', 'ROOMS', 'Menghapus ruangan.');
            \Helpers\FlashHelper::set('success', 'Ruangan berhasil dihapus.');
        } else {
            \Helpers\FlashHelper::set('danger', 'Gagal menghapus ruangan.');
        }
        $this->redirect(\base_url('admin/rooms'));
    }

    private function buildingOptions(): array
    {
        $stmt = \Models\Room::getDB()->query('SELECT building, COUNT(*) AS total FROM rooms GROUP BY building ORDER BY building ASC');
        $buildings = [];
        foreach ($stmt->fetchAll() as $row) {
            $buildings[] = ['name' => (string) $row['building'], 'total' => (int) $row['total']];
        }
        return $buildings;
    }
}
