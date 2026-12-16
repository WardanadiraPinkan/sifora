<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Helpers\AuthHelper;
use Helpers\CSRFHelper;
use Helpers\FlashHelper;
use Helpers\ValidationHelper;
use Models\User;

final class AuthController extends Controller
{
    public function action_login(): void
    {
        if (\Helpers\AuthHelper::check()) {
            header('Location: ' . \base_url('dashboard'));
            exit;
        }

        $errors = \Helpers\ValidationHelper::get();
        $username = \Helpers\ValidationHelper::old('username');
        $password = \Helpers\ValidationHelper::old('password');

        $this->render('auth.login', [
            'username' => $username,
            'password' => $password,
            'errors' => $errors,
        ]);
    }

    public function action_loginSubmit(): void
    {
        if (!\Helpers\CSRFHelper::verify()) {
            \Helpers\FlashHelper::set('danger', 'Token CSRF tidak valid. Silakan coba lagi.');
            $this->redirect(\base_url('login'));
        }

        $errors = \Helpers\ValidationHelper::validate([
            'username' => 'required|min:3',
            'password' => 'required',
        ], $_POST);
        \Helpers\ValidationHelper::store($errors);

        if (!empty($errors)) {
            \Helpers\FlashHelper::set('danger', 'Periksa kembali data yang Anda masukkan.');
            $this->redirect(\base_url('login'));
        }

        $user = User::findByUsername(\Helpers\ValidationHelper::old('username'));
        if ($user === null) {
            $user = User::findByEmail(\Helpers\ValidationHelper::old('username'));
        }
        if ($user === null || (int) $user['id'] === 0 || (string) $user['status'] !== 'aktif') {
            \Helpers\FlashHelper::set('danger', 'Username atau password salah.');
            $this->redirect(\base_url('login'));
        }

        if (!password_verify(\Helpers\ValidationHelper::old('password'), (string) $user['password'])) {
            \Helpers\FlashHelper::set('danger', 'Username atau password salah.');
            $this->redirect(\base_url('login'));
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => (string) $user['name'],
            'username' => (string) $user['username'],
            'email' => (string) $user['email'],
            'role' => (string) $user['role'],
            'status' => (string) $user['status'],
        ];
        \Models\ActivityLog::record((int) $user['id'], 'LOGIN', 'AUTH', 'User login ke sistem.');

        header('Location: ' . \base_url('dashboard'));
        exit;
    }

    public function action_logout(): void
    {
        \Models\ActivityLog::record(\Helpers\AuthHelper::id(), 'LOGOUT', 'AUTH', 'User logout dari sistem.');
        \Helpers\AuthHelper::logout();
    }
}
