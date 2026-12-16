<?php

declare(strict_types=1);

$user = $user ?? null;
$pageTitle = $pageTitle ?? 'Dashboard';
$initial = mb_strtoupper(mb_substr((string) ($user['name'] ?? 'U'), 0, 1));
?>
<nav class="navbar app-navbar">
    <div class="container-fluid px-0">
        <button class="btn btn-icon d-lg-none me-2" type="button" id="sidebarToggle" aria-label="Toggle sidebar">
            <i class="bi bi-list"></i>
        </button>

        <div class="d-flex align-items-center gap-3 min-w-0">
            <span class="navbar-page-icon d-none d-sm-grid"><i class="bi bi-grid-1x2"></i></span>
            <div class="min-w-0">
                <div class="page-eyebrow d-none d-md-block"><?= e(app_config('app_name_short')) ?></div>
                <h1 class="page-title text-truncate mb-0"><?= e($pageTitle) ?></h1>
            </div>
        </div>

        <?php if ($user !== null): ?>
            <div class="ms-auto">
                <div class="dropdown">
                    <button class="user-chip dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="user-avatar"><?= e($initial) ?></span>
                        <span class="d-none d-md-flex flex-column align-items-start lh-sm">
                            <span class="user-name"><?= e($user['name'] ?? 'User') ?></span>
                            <span class="user-role"><?= e(ucfirst((string) ($user['role'] ?? ''))) ?></span>
                        </span>
                        <i class="bi bi-chevron-down ms-1 small text-muted"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end user-menu" aria-labelledby="userDropdown">
                        <li class="px-3 py-2">
                            <div class="fw-bold small"><?= e($user['name'] ?? 'User') ?></div>
                            <div class="text-muted" style="font-size:.75rem;"><?= e($user['email'] ?? '') ?></div>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="<?= e(base_url('logout')) ?>">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        <?php endif; ?>
    </div>
</nav>
