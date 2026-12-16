<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Helpers\AuthHelper;
use Helpers\CSRFHelper;
use Helpers\FlashHelper;
use Helpers\ValidationHelper;
use Models\User;

final class UserController extends Controller
{
    public function action_index(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 10;
        $filters = [
            'role' => trim((string) ($_GET['role'] ?? '')),
            'status' => trim((string) ($_GET['status'] ?? '')),
        ];
        $result = User::list($filters, $page, $perPage);

        $this->render('admin.users.index', [
            'result' => $result,
            'filters' => $filters,
        ]);
    }

    public function action_create(): void
    {
        $errors = \Helpers\ValidationHelper::get();
        $this->render('admin.users.create', [
            'errors' => $errors,
            'data' => [
                'name' => '',
                'username' => '',
                'email' => '',
                'password' => '',
                'role' => 'dosen',
                'status' => 'aktif',
            ],
        ]);
    }

    public function action_edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $user = User::findById($id);
        if ($user === null) {
            \Helpers\FlashHelper::set('danger', 'Pengguna tidak ditemukan.');
            $this->redirect(\base_url('admin/users'));
        }

        $this->render('admin.users.edit', [
            'user' => $user,
            'errors' => \Helpers\ValidationHelper::get(),
        ]);
    }

    public function action_update(): void
    {
        if (!\Helpers\CSRFHelper::verify()) {
            \Helpers\FlashHelper::set('danger', 'Token CSRF tidak valid.');
            $this->redirect(\base_url('admin/users'));
        }

        $id = (int) ($_POST['id'] ?? 0);
        $user = User::findById($id);
        if ($user === null) {
            \Helpers\FlashHelper::set('danger', 'Pengguna tidak ditemukan.');
            $this->redirect(\base_url('admin/users'));
        }

        $errors = \Helpers\ValidationHelper::validate([
            'name' => 'required|max:120',
            'username' => 'required|min:3|max:60|unique:users.username,self',
            'email' => 'required|email|unique:users.email,self',
            'password' => 'required|min:8',
            'role' => 'required|in:admin,dosen',
            'status' => 'required|in:aktif,nonaktif',
        ], $_POST);
        \Helpers\ValidationHelper::store($errors);

        if (!empty($errors)) {
            \Helpers\FlashHelper::set('danger', 'Periksa kembali data pengguna.');
            $this->redirect(\base_url('admin/users/edit?id=' . (int) ($_POST['id'] ?? 0)));
        }

        $passwordHash = \Helpers\ValidationHelper::old('password') !== '' && \Helpers\ValidationHelper::old('password') !== (string) $user['password']
            ? password_hash(\Helpers\ValidationHelper::old('password'), PASSWORD_DEFAULT)
            : (string) $user['password'];

        $updated = User::update($id, [
            'name' => \Helpers\ValidationHelper::old('name'),
            'username' => \Helpers\ValidationHelper::old('username'),
            'email' => \Helpers\ValidationHelper::old('email'),
            'password' => $passwordHash,
            'role' => \Helpers\ValidationHelper::old('role'),
            'status' => \Helpers\ValidationHelper::old('status'),
        ]);

        if ($updated) {
            \Models\ActivityLog::record(\Helpers\AuthHelper::id(), 'UPDATE_USER', 'USERS', 'Mengubah data pengguna.');
            \Helpers\FlashHelper::set('success', 'Data pengguna berhasil diperbarui.');
        } else {
            \Helpers\FlashHelper::set('danger', 'Gagal memperbarui pengguna.');
        }
        $this->redirect(\base_url('admin/users'));
    }

    public function action_delete(): void
    {
        if (!\Helpers\CSRFHelper::verify()) {
            \Helpers\FlashHelper::set('danger', 'Token CSRF tidak valid.');
            $this->redirect(\base_url('admin/users'));
        }
        if (\Helpers\AuthHelper::check() && (\Helpers\AuthHelper::user()['role'] ?? '') !== 'admin') {
            \Helpers\FlashHelper::set('danger', 'Akses ditolak.');
            $this->redirect(\base_url('dashboard'));
        }

        $id = (int) ($_POST['id'] ?? 0);
        $user = User::findById($id);
        if ($user === null) {
            \Helpers\FlashHelper::set('danger', 'Pengguna tidak ditemukan.');
            $this->redirect(\base_url('admin/users'));
        }

        if ((int) $user['id'] === \Helpers\AuthHelper::id()) {
            \Helpers\FlashHelper::set('danger', 'Tidak dapat menghapus akun yang sedang login.');
            $this->redirect(\base_url('admin/users'));
        }

        if (User::delete($id)) {
            \Models\ActivityLog::record(\Helpers\AuthHelper::id(), 'DELETE_USER', 'USERS', 'Menghapus pengguna.');
            \Helpers\FlashHelper::set('success', 'Pengguna berhasil dihapus.');
        } else {
            \Helpers\FlashHelper::set('danger', 'Gagal menghapus pengguna.');
        }
        $this->redirect(\base_url('admin/users'));
    }

    public function action_store(): void
    {
        if (!\Helpers\CSRFHelper::verify()) {
            \Helpers\FlashHelper::set('danger', 'Token CSRF tidak valid.');
            $this->redirect(\base_url('admin/users'));
        }

        $errors = \Helpers\ValidationHelper::validate([
            'name' => 'required|max:120',
            'username' => 'required|min:3|max:60|unique:users.username,self',
            'email' => 'required|email|unique:users.email,self',
            'password' => 'required|min:8',
            'role' => 'required|in:admin,dosen',
            'status' => 'required|in:aktif,nonaktif',
        ], $_POST);
        \Helpers\ValidationHelper::store($errors);

        if (!empty($errors)) {
            \Helpers\FlashHelper::set('danger', 'Periksa kembali data pengguna.');
            $this->redirect(\base_url('admin/users/create'));
        }

        $passwordHash = password_hash(\Helpers\ValidationHelper::old('password'), PASSWORD_DEFAULT);
        $created = User::create([
            'name' => \Helpers\ValidationHelper::old('name'),
            'username' => \Helpers\ValidationHelper::old('username'),
            'email' => \Helpers\ValidationHelper::old('email'),
            'password' => $passwordHash,
            'role' => \Helpers\ValidationHelper::old('role'),
            'status' => \Helpers\ValidationHelper::old('status'),
        ]);

        if ($created > 0) {
            \Models\ActivityLog::record(\Helpers\AuthHelper::id(), 'CREATE_USER', 'USERS', 'Menambahkan pengguna baru.');
            \Helpers\FlashHelper::set('success', 'Pengguna berhasil ditambahkan.');
        } else {
            \Helpers\FlashHelper::set('danger', 'Gagal menambahkan pengguna.');
        }
        $this->redirect(\base_url('admin/users'));
    }
}
