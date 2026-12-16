<?php

declare(strict_types=1);

if (!isset($username)) $username = '';
if (!isset($password)) $password = '';
if (!isset($errors)) $errors = [];

$errorMessages = [];
foreach ((array) $errors as $fieldErrors) {
    foreach ((array) $fieldErrors as $message) {
        if (is_string($message) && $message !== '') {
            $errorMessages[] = $message;
        }
    }
}
$flashMessages = is_array($flash ?? null) ? $flash : [];

$authLayout = true;
require_once __DIR__ . '/../layouts/header.php';
?>
<div class="auth-page">
    <section class="auth-showcase">
        <div class="auth-showcase-inner">
            <div class="auth-brand">
                <span class="brand-mark brand-mark-lg"><i class="bi bi-buildings"></i></span>
                <div>
                    <div class="auth-brand-title">SI Inventarisasi</div>
                    <div class="auth-brand-sub">Fasilitas Ruangan &middot; JTI</div>
                </div>
            </div>

            <div class="auth-hero">
                <span class="auth-pill"><i class="bi bi-stars"></i> Sistem Internal Jurusan</span>
                <h1>Fasilitas ruangan terkelola <span>lebih rapi</span> dan terukur.</h1>
                <p>Laporkan kerusakan, pantau proses perbaikan, dan kelola inventaris fasilitas ruangan dalam satu tempat.</p>
            </div>

            <ul class="auth-features">
                <li>
                    <span class="auth-feature-icon"><i class="bi bi-clipboard-check"></i></span>
                    <div>
                        <strong>Pelaporan cepat</strong>
                        <span>Laporan kerusakan lengkap dengan foto dan tingkat keparahan.</span>
                    </div>
                </li>
                <li>
                    <span class="auth-feature-icon"><i class="bi bi-activity"></i></span>
                    <div>
                        <strong>Monitoring transparan</strong>
                        <span>Pantau status verifikasi hingga perbaikan selesai.</span>
                    </div>
                </li>
                <li>
                    <span class="auth-feature-icon"><i class="bi bi-bar-chart-line"></i></span>
                    <div>
                        <strong>Rekap &amp; laporan</strong>
                        <span>Data inventaris dan pengeluaran tersaji otomatis.</span>
                    </div>
                </li>
            </ul>
        </div>

        <div class="auth-showcase-foot">
            <span><i class="bi bi-shield-lock me-1"></i> Akses terbatas untuk Dosen dan Admin</span>
        </div>
        <span class="auth-blob auth-blob-1"></span>
        <span class="auth-blob auth-blob-2"></span>
    </section>

    <section class="auth-panel">
        <div class="auth-card">
            <div class="auth-card-head">
                <span class="auth-eyebrow">Portal Login</span>
                <h2>Selamat datang kembali</h2>
                <p>Masuk menggunakan akun yang diberikan oleh admin jurusan.</p>
            </div>

            <?php if (!empty($flashMessages)): ?>
                <?php foreach ($flashMessages as $f): ?>
                    <div class="alert alert-<?= e($f['type'] ?? 'info') ?> alert-dismissible fade show" role="alert">
                        <i class="bi bi-<?= ($f['type'] ?? '') === 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
                        <?= e($f['message'] ?? '') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <?php if (!empty($errorMessages)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-octagon me-2"></i>
                    <ul class="mb-0 ps-3">
                        <?php foreach ($errorMessages as $message): ?>
                            <li><?= e($message) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= e(base_url('login/submit')) ?>" novalidate>
                <?= \Helpers\CSRFHelper::field() ?>

                <div class="mb-3">
                    <label for="username" class="form-label">Username / Email</label>
                    <div class="input-group input-group-lg auth-input">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" id="username" name="username"
                               value="<?= e($username) ?>" placeholder="Masukkan username" required
                               autocomplete="username" autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group input-group-lg auth-input">
                        <span class="input-group-text"><i class="bi bi-key"></i></span>
                        <input type="password" class="form-control" id="password" name="password"
                               placeholder="Masukkan password" required autocomplete="current-password">
                        <button type="button" class="btn btn-outline-secondary" id="togglePassword" title="Tampilkan/sembunyikan password" aria-label="Tampilkan password">
                            <i class="bi bi-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100 auth-submit">
                    <span>Masuk ke Dashboard</span>
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>

            <div class="auth-card-foot">
                <i class="bi bi-shield-lock me-1"></i>
                Akses terbatas untuk Dosen dan Admin Jurusan Teknologi Informasi
            </div>
        </div>

        <p class="auth-copyright">&copy; <?= e(date('Y')) ?> Jurusan Teknologi Informasi &middot; SI Inventarisasi Fasilitas Ruangan</p>
    </section>
</div>
<script>
    (function () {
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const togglePasswordIcon = document.getElementById('togglePasswordIcon');
        if (togglePassword && passwordInput && togglePasswordIcon) {
            togglePassword.addEventListener('click', function () {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                togglePasswordIcon.classList.toggle('bi-eye');
                togglePasswordIcon.classList.toggle('bi-eye-slash');
            });
        }
    })();
</script>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
