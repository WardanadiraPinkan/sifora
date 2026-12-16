-- ============================================================
-- Sistem Informasi Inventarisasi dan Pengelolaan Perbaikan
-- Fasilitas Ruangan Berbasis Web - Jurusan Teknologi Informasi
-- Database: db_inventaris_fasilitas
-- ============================================================

CREATE DATABASE IF NOT EXISTS db_inventaris_fasilitas
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE db_inventaris_fasilitas;

-- ------------------------------------------------------------
-- Tabel: users
-- ------------------------------------------------------------
CREATE TABLE users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    username VARCHAR(60) NOT NULL,
    email VARCHAR(120) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'dosen') NOT NULL DEFAULT 'dosen',
    status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel: rooms (Ruangan)
-- ------------------------------------------------------------
CREATE TABLE rooms (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    room_code VARCHAR(20) NOT NULL,
    room_name VARCHAR(120) NOT NULL,
    building VARCHAR(60) NOT NULL,
    floor TINYINT UNSIGNED NOT NULL,
    description TEXT NULL,
    status ENUM('digunakan', 'kosong') NOT NULL DEFAULT 'kosong',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_rooms_room_code (room_code)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel: facilities (Inventaris Fasilitas)
-- ------------------------------------------------------------
CREATE TABLE facilities (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    room_id INT UNSIGNED NOT NULL,
    asset_code VARCHAR(30) NOT NULL,
    facility_name VARCHAR(150) NOT NULL,
    category VARCHAR(80) NOT NULL,
    brand VARCHAR(80) NULL,
    model VARCHAR(80) NULL,
    serial_number VARCHAR(60) NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    purchase_date DATE NULL,
    purchase_price DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    `condition` ENUM('baik', 'rusak_ringan', 'rusak_berat', 'perbaikan') NOT NULL DEFAULT 'baik',
    photo VARCHAR(255) NULL,
    description TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_facilities_asset_code (asset_code),
    KEY idx_facilities_room_id (room_id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

ALTER TABLE facilities
    ADD CONSTRAINT fk_facilities_room
    FOREIGN KEY (room_id) REFERENCES rooms (id)
    ON DELETE CASCADE ON UPDATE CASCADE;

-- ------------------------------------------------------------
-- Tabel: damage_reports (Laporan Kerusakan)
-- ------------------------------------------------------------
CREATE TABLE damage_reports (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    report_code VARCHAR(30) NOT NULL,
    reporter_id INT UNSIGNED NOT NULL,
    room_id INT UNSIGNED NOT NULL,
    facility_id INT UNSIGNED NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    severity ENUM('ringan', 'sedang', 'berat') NOT NULL DEFAULT 'sedang',
    photo VARCHAR(255) NULL,
    status ENUM('diajukan', 'diverifikasi', 'diproses', 'menunggu_suku_cadang', 'selesai', 'ditolak') NOT NULL DEFAULT 'diajukan',
    assigned_admin_id INT UNSIGNED NULL,
    reported_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_damage_reports_report_code (report_code)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

ALTER TABLE damage_reports
    ADD CONSTRAINT fk_damage_reports_reporter
    FOREIGN KEY (reporter_id) REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE,
    ADD CONSTRAINT fk_damage_reports_room
    FOREIGN KEY (room_id) REFERENCES rooms (id) ON DELETE RESTRICT ON UPDATE CASCADE,
    ADD CONSTRAINT fk_damage_reports_facility
    FOREIGN KEY (facility_id) REFERENCES facilities (id) ON DELETE SET NULL ON UPDATE CASCADE,
    ADD CONSTRAINT fk_damage_reports_assigned_admin
    FOREIGN KEY (assigned_admin_id) REFERENCES users (id) ON DELETE SET NULL ON UPDATE CASCADE;

CREATE INDEX idx_damage_reports_reporter ON damage_reports (reporter_id);
CREATE INDEX idx_damage_reports_status ON damage_reports (status);
CREATE INDEX idx_damage_reports_reported_at ON damage_reports (reported_at);

-- ------------------------------------------------------------
-- Tabel: damage_histories (Riwayat Status Perbaikan)
-- ------------------------------------------------------------
CREATE TABLE damage_histories (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    damage_report_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    old_status VARCHAR(30) NULL,
    new_status VARCHAR(30) NOT NULL,
    notes TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_damage_histories_report (damage_report_id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

ALTER TABLE damage_histories
    ADD CONSTRAINT fk_damage_histories_report
    FOREIGN KEY (damage_report_id) REFERENCES damage_reports (id) ON DELETE CASCADE ON UPDATE CASCADE,
    ADD CONSTRAINT fk_damage_histories_user
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE;

-- ------------------------------------------------------------
-- Tabel: repair_actions (Tindakan / Penanganan Perbaikan)
-- ------------------------------------------------------------
CREATE TABLE repair_actions (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    damage_report_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    action_description VARCHAR(255) NOT NULL,
    start_date DATE NULL,
    completion_date DATE NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_repair_actions_report (damage_report_id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

ALTER TABLE repair_actions
    ADD CONSTRAINT fk_repair_actions_report
    FOREIGN KEY (damage_report_id) REFERENCES damage_reports (id) ON DELETE CASCADE ON UPDATE CASCADE,
    ADD CONSTRAINT fk_repair_actions_user
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE;

-- ------------------------------------------------------------
-- Tabel: expenses (Pengeluaran Perbaikan)
-- ------------------------------------------------------------
CREATE TABLE expenses (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    transaction_code VARCHAR(30) NOT NULL,
    damage_report_id INT UNSIGNED NULL,
    transaction_date DATE NOT NULL,
    expense_category VARCHAR(80) NOT NULL,
    vendor VARCHAR(120) NULL,
    total_amount DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    description TEXT NULL,
    proof_file VARCHAR(255) NULL,
    recorded_by INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_expenses_transaction_code (transaction_code),
    KEY idx_expenses_report (damage_report_id),
    KEY idx_expenses_recorded_by (recorded_by)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

ALTER TABLE expenses
    ADD CONSTRAINT fk_expenses_report
    FOREIGN KEY (damage_report_id) REFERENCES damage_reports (id) ON DELETE SET NULL ON UPDATE CASCADE,
    ADD CONSTRAINT fk_expenses_recorded_by
    FOREIGN KEY (recorded_by) REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE;

-- ------------------------------------------------------------
-- Tabel: expense_items (Item Pengeluaran)
-- ------------------------------------------------------------
CREATE TABLE expense_items (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    expense_id INT UNSIGNED NOT NULL,
    item_name VARCHAR(150) NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    unit_price DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    subtotal DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    PRIMARY KEY (id),
    KEY idx_expense_items_expense (expense_id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

ALTER TABLE expense_items
    ADD CONSTRAINT fk_expense_items_expense
    FOREIGN KEY (expense_id) REFERENCES expenses (id) ON DELETE CASCADE ON UPDATE CASCADE;

-- ------------------------------------------------------------
-- Tabel: activity_logs (Log Aktivitas)
-- ------------------------------------------------------------
CREATE TABLE activity_logs (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NULL,
    activity VARCHAR(60) NOT NULL,
    module VARCHAR(40) NOT NULL,
    description VARCHAR(255) NULL,
    ip_address VARCHAR(45) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

ALTER TABLE activity_logs
    ADD CONSTRAINT fk_activity_logs_user
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL ON UPDATE CASCADE;

CREATE INDEX idx_activity_logs_user ON activity_logs (user_id);
CREATE INDEX idx_activity_logs_module ON activity_logs (module);
