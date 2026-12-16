<?php

declare(strict_types=1);

$user = $user ?? null;
$menu = [];
if ($user !== null) {
    if (($user['role'] ?? '') === 'admin') {
        $menu = [
            ['url' => '/admin/dashboard', 'title' => 'Dashboard', 'icon' => 'bi-speedometer2', 'active' => false],
            ['url' => '/admin/users', 'title' => 'Data Pengguna', 'icon' => 'bi-people', 'active' => false],
            ['url' => '/admin/rooms', 'title' => 'Data Ruangan', 'icon' => 'bi-door-open', 'active' => false],
            ['url' => '/admin/facilities', 'title' => 'Data Inventaris', 'icon' => 'bi-tools', 'active' => false],
            ['url' => '/admin/damage-reports', 'title' => 'Laporan Kerusakan', 'icon' => 'bi-exclamation-triangle', 'active' => false],
            ['url' => '/admin/repairs', 'title' => 'Penanganan Perbaikan', 'icon' => 'bi-wrench', 'active' => false],
            ['url' => '/admin/expenses', 'title' => 'Pengeluaran Perbaikan', 'icon' => 'bi-cash-coin', 'active' => false],
            ['url' => '/admin/reports', 'title' => 'Laporan', 'icon' => 'bi-file-earmark-text', 'active' => false],
        ];
    } else {
        $menu = [
            ['url' => '/dosen/dashboard', 'title' => 'Dashboard', 'icon' => 'bi-speedometer2', 'active' => false],
            ['url' => '/dosen/rooms', 'title' => 'Data Ruangan', 'icon' => 'bi-door-open', 'active' => false],
            ['url' => '/dosen/facilities', 'title' => 'Data Inventaris', 'icon' => 'bi-tools', 'active' => false],
            ['url' => '/dosen/damage-reports/create', 'title' => 'Buat Laporan Kerusakan', 'icon' => 'bi-plus-circle', 'active' => false],
            ['url' => '/dosen/damage-reports', 'title' => 'Riwayat Laporan', 'icon' => 'bi-clock-history', 'active' => false],
            ['url' => '/dosen/monitoring', 'title' => 'Monitoring Perbaikan', 'icon' => 'bi-activity', 'active' => false],
        ];
    }
}

$currentPath = rtrim((string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'), '/');
foreach ($menu as &$item) {
    $itemPath = rtrim((string) (parse_url(\base_url($item['url']) ?: '/', PHP_URL_PATH) ?: '/'), '/');
    $item['active'] = ($currentPath === $itemPath) || (strpos($currentPath . '/', $itemPath . '/') === 0);
}
unset($item);
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <span class="brand-mark"><i class="bi bi-buildings"></i></span>
        <div>
            <div class="sidebar-title">SI Inventarisasi</div>
            <div class="sidebar-subtitle">Fasilitas Ruangan</div>
        </div>
    </div>

    <div class="sidebar-section">Menu Utama</div>

    <nav class="sidebar-nav">
        <?php foreach ($menu as $item): ?>
            <a href="<?= e(base_url($item['url'])) ?>" class="sidebar-link <?= $item['active'] ? 'active' : '' ?>">
                <i class="<?= e($item['icon']) ?>"></i>
                <span><?= e($item['title']) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="sidebar-footer">
        <span class="sidebar-footer-icon"><i class="bi bi-shield-check"></i></span>
        <div>
            <div class="sidebar-footer-title">Jurusan Teknologi Informasi</div>
            <div class="sidebar-footer-sub">Sistem internal</div>
        </div>
    </div>
</aside>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>
