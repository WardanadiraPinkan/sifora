<?php

declare(strict_types=1);

require_once __DIR__ . '/../../layouts/header.php';
?>
<div class="container py-5 text-center">
    <h2 class="display-6"><i class="bi bi-question-circle me-2"></i>404</h2>
    <p class="lead">Halaman yang Anda tunggu tidak ditemukan.</p>
    <a href="<?= e(base_url('dashboard')) ?>" class="btn btn-primary">Kembali ke Dashboard</a>
</div>
<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
