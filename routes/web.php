<?php

return [
    // ---------- Auth ----------
    '/' => ['controller' => 'AuthController', 'action' => 'login'],
    '/login' => ['controller' => 'AuthController', 'action' => 'login', 'middleware' => []],
    '/login/submit' => ['controller' => 'AuthController', 'action' => 'loginSubmit', 'middleware' => []],
    '/logout' => ['controller' => 'AuthController', 'action' => 'logout'],

    // ---------- Dashboard ----------
    '/dashboard' => ['controller' => 'DashboardController', 'action' => 'index', 'middleware' => ['auth']],
    '/admin/dashboard' => ['controller' => 'DashboardController', 'action' => 'admin', 'middleware' => ['auth', 'role:admin']],
    '/dosen/dashboard' => ['controller' => 'DashboardController', 'action' => 'dosen', 'middleware' => ['auth']],

    // ================= ADMIN =================
    // Admin - Manajemen Pengguna
    '/admin/users' => ['controller' => 'UserController', 'action' => 'index', 'middleware' => ['auth', 'role:admin']],
    '/admin/users/create' => ['controller' => 'UserController', 'action' => 'create', 'middleware' => ['auth', 'role:admin']],
    '/admin/users/store' => ['controller' => 'UserController', 'action' => 'store', 'middleware' => ['auth', 'role:admin']],
    '/admin/users/edit' => ['controller' => 'UserController', 'action' => 'edit', 'middleware' => ['auth', 'role:admin']],
    '/admin/users/update' => ['controller' => 'UserController', 'action' => 'update', 'middleware' => ['auth', 'role:admin']],
    '/admin/users/delete' => ['controller' => 'UserController', 'action' => 'delete', 'middleware' => ['auth', 'role:admin']],

    // Admin - Manajemen Ruangan
    '/admin/rooms' => ['controller' => 'RoomController', 'action' => 'index', 'middleware' => ['auth', 'role:admin']],
    '/admin/rooms/create' => ['controller' => 'RoomController', 'action' => 'create', 'middleware' => ['auth', 'role:admin']],
    '/admin/rooms/store' => ['controller' => 'RoomController', 'action' => 'store', 'middleware' => ['auth', 'role:admin']],
    '/admin/rooms/edit' => ['controller' => 'RoomController', 'action' => 'edit', 'middleware' => ['auth', 'role:admin']],
    '/admin/rooms/update' => ['controller' => 'RoomController', 'action' => 'update', 'middleware' => ['auth', 'role:admin']],
    '/admin/rooms/delete' => ['controller' => 'RoomController', 'action' => 'delete', 'middleware' => ['auth', 'role:admin']],

    // Admin - Manajemen Inventaris Fasilitas
    '/admin/facilities' => ['controller' => 'FacilityController', 'action' => 'index', 'middleware' => ['auth', 'role:admin']],
    '/admin/facilities/create' => ['controller' => 'FacilityController', 'action' => 'create', 'middleware' => ['auth', 'role:admin']],
    '/admin/facilities/store' => ['controller' => 'FacilityController', 'action' => 'store', 'middleware' => ['auth', 'role:admin']],
    '/admin/facilities/edit' => ['controller' => 'FacilityController', 'action' => 'edit', 'middleware' => ['auth', 'role:admin']],
    '/admin/facilities/update' => ['controller' => 'FacilityController', 'action' => 'update', 'middleware' => ['auth', 'role:admin']],
    '/admin/facilities/delete' => ['controller' => 'FacilityController', 'action' => 'delete', 'middleware' => ['auth', 'role:admin']],

    // Admin - Manajemen Laporan Kerusakan
    '/admin/damage-reports' => ['controller' => 'DamageReportController', 'action' => 'index', 'middleware' => ['auth', 'role:admin']],
    '/admin/damage-reports/detail' => ['controller' => 'DamageReportController', 'action' => 'detail', 'middleware' => ['auth', 'role:admin']],
    '/admin/damage-reports/verify' => ['controller' => 'DamageReportController', 'action' => 'verify', 'middleware' => ['auth', 'role:admin']],
    '/admin/damage-reports/status' => ['controller' => 'DamageReportController', 'action' => 'updateStatus', 'middleware' => ['auth', 'role:admin']],
    '/admin/damage-reports/assign' => ['controller' => 'DamageReportController', 'action' => 'assign', 'middleware' => ['auth', 'role:admin']],

    // Admin - Penanganan Perbaikan
    '/admin/repairs' => ['controller' => 'RepairController', 'action' => 'index', 'middleware' => ['auth', 'role:admin']],
    '/admin/repairs/action' => ['controller' => 'RepairController', 'action' => 'action', 'middleware' => ['auth', 'role:admin']],

    // Admin - Pencatatan Pengeluaran Perbaikan
    '/admin/expenses' => ['controller' => 'ExpenseController', 'action' => 'index', 'middleware' => ['auth', 'role:admin']],
    '/admin/expenses/create' => ['controller' => 'ExpenseController', 'action' => 'create', 'middleware' => ['auth', 'role:admin']],
    '/admin/expenses/createSubmit' => ['controller' => 'ExpenseController', 'action' => 'createSubmit', 'middleware' => ['auth', 'role:admin']],
    '/admin/expenses/edit' => ['controller' => 'ExpenseController', 'action' => 'edit', 'middleware' => ['auth', 'role:admin']],
    '/admin/expenses/update' => ['controller' => 'ExpenseController', 'action' => 'update', 'middleware' => ['auth', 'role:admin']],
    '/admin/expenses/delete' => ['controller' => 'ExpenseController', 'action' => 'delete', 'middleware' => ['auth', 'role:admin']],

    // ---------- Laporan ----------
    '/admin/reports' => ['controller' => 'ReportController', 'action' => 'index', 'middleware' => ['auth', 'role:admin']],
    '/admin/reports/export' => ['controller' => 'ReportController', 'action' => 'export', 'middleware' => ['auth', 'role:admin']],
    '/storage/:path' => ['controller' => 'StorageController', 'action' => 'index', 'middleware' => []],

    // ================= DOS
    '/dosen/rooms' => ['controller' => 'DosenRoomController', 'action' => 'index', 'middleware' => ['auth']],
    '/dosen/facilities' => ['controller' => 'DosenFacilityController', 'action' => 'index', 'middleware' => ['auth']],
    '/dosen/damage-reports/create' => ['controller' => 'DamageReportController', 'action' => 'create', 'middleware' => ['auth']],
    '/dosen/damage-reports/store' => ['controller' => 'DamageReportController', 'action' => 'store', 'middleware' => ['auth']],
    '/dosen/damage-reports' => ['controller' => 'DamageReportController', 'action' => 'index', 'middleware' => ['auth']],
    '/dosen/monitoring' => ['controller' => 'RepairController', 'action' => 'dosen', 'middleware' => ['auth']],
];
