<?php
declare(strict_types=1);

use Core\Database;

/**
 * Script pembuatan akun Admin pertama.
 *
 * Cara pakai:
 *   1. Import database/schema.sql dan database/seed.sql ke MySQL.
 *   2. Akses lewat browser: http://localhost/sifora/scripts/create_admin.php
 *      (atau jalankan via CLI: php scripts/create_admin.php).
 *   3. Isi form (username / password) atau gunakan default.
 *
 * Password disimpan memakai password_hash() - TIDAK PERNAH disimpan dalam bentuk plain text.
 */

require_once __DIR__ . '/../app/Core/App.php';
require_once __DIR__ . '/../app/Core/Database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$created = false;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? 'Administrator'));
    $username = trim((string) ($_POST['username'] ?? 'admin'));
    $email = trim((string) ($_POST['email'] ?? 'admin@it-univ.ac.id'));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } elseif (strlen($password) < 8) {
        $error = 'Password minimal harus 8 karakter.';
    } else {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :username AND role = :role LIMIT 1');
        $stmt->execute([':username' => $username, ':role' => 'admin']);
        $exists = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($exists) {
            $error = 'Admin dengan username tersebut sudah ada.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare(
                'INSERT INTO users (name, username, email, password, role, status)
                 VALUES (:name, :username, :email, :password, :role, :status)'
            );
            $ins->execute([
                ':name' => $name,
                ':username' => $username,
                ':email' => $email,
                ':password' => $hash,
                ':role' => 'admin',
                ':status' => 'aktif',
            ]);
            $created = true;
        }
    }
}

// Cek apakah admin sudah ada (untuk menampilkan status).
$pdo = Database::getInstance();
$check = $pdo->query("SELECT id, name, username, email, role, status FROM users WHERE role = 'admin' LIMIT 1");
$admin = $check ? $check->fetch(PDO::FETCH_ASSOC) : false;

?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Admin - SI Fasilitas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5" style="max-width: 560px;">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Pembuatan Akun Admin Pertama</h5>
            </div>
            <div class="card-body">
                <?php if ($created): ?>
                    <div class="alert alert-success">Admin berhasil dibuat. Silakan <a href="<?= htmlspecialchars(base_url('login')) ?>">login</a>.</div>
                <?php elseif ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <p>Akun admin pertama untuk aplikasi <strong>Sistem Informasi Inventarisasi dan Pengelolaan Perbaikan Fasilitas Ruangan</strong>.</p>
                <?php if ($admin): ?>
                    <div class="alert alert-info">Admin sudah tersedia: <strong><?= htmlspecialchars($admin['name']) ?></strong> (<?= htmlspecialchars($admin['username']) ?>).</div>
                <?php endif; ?>
                <form method="post" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($name ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($username ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required minlength="8">
                        <div class="form-text">Minimal 8 karakter. Disimpan dengan password_hash().</div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Buat Admin</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
