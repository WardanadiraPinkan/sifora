-- ============================================================
-- Seed awal data aplikasi
-- Sistem Informasi Inventarisasi dan Pengelolaan Perbaikan
-- Fasilitas Ruangan Berbasis Web - Jurusan Teknologi Informasi
-- ============================================================

USE db_inventaris_fasilitas;

-- Catatan: akun Admin pertama dibuat melalui script
-- scripts/create_admin.php (password di-hash memakai password_hash()).
-- Data ruangan dan inventaris berikut hanya simulasi awal.

-- ------------------------------------------------------------
-- Ruangan contoh (lanan 5 - 8)
-- ------------------------------------------------------------
INSERT INTO rooms (room_code, room_name, building, floor, description, status) VALUES
('IT-501', 'Laboratorium Pemrograman 5', 'Gedung Teknologi', 5, 'Laboratorium untuk praktik pemrograman.', 'digunakan'),
('IT-502', 'Laboratorium Jaringan 5', 'Gedung Teknologi', 5, 'Laboratorium untuk praktik administrasi jaringan.', 'digunakan'),
('IT-601', 'Laboratorium Pemrograman 6', 'Gedung Teknologi', 6, 'Laboratorium untuk pengembangan software.', 'digunakan'),
('IT-701', 'Laboratorium Data 7', 'Gedung Teknologi', 7, 'Ruangan untuk pengolahan data dan Big Data.', 'digunakan'),
('IT-801', 'Laboratorium AI 8', 'Gedung Teknologi', 8, 'Ruangan untuk riset kecerdasan buatan.', 'digunakan');

-- ------------------------------------------------------------
-- Inventaris fasilitas contoh
-- ------------------------------------------------------------
INSERT INTO facilities (room_id, asset_code, facility_name, category, brand, model, serial_number, quantity, purchase_date, purchase_price, `condition`, description) VALUES
(1, 'INV-001', 'PC Desktop', 'Komputer', 'Dell', 'OptiPlex 7080', 'DL-7080-0001', 10, '2024-01-15', 7500000.00, 'baik', 'PC laboratorium pemrograman'),
(2, 'INV-002', 'Switch Network 24 Port', 'Jaringan', 'Cisco', 'Catalyst 2960', 'CS-2960-0002', 2, '2024-02-01', 3500000.00, 'baik', 'Switch uji laboratorium jaringan'),
(3, 'INV-003', 'Printer Laser', 'Elektronik', 'Epson', 'L3210', 'EP-3210-0003', 2, '2023-11-20', 2500000.00, 'rusak_ringan', 'Printer laboratorium pengembangan software'),
(4, 'INV-004', 'Server Rack', 'Komputer', 'Dell', 'PowerEdge R740', 'DL-R740-0004', 1, '2023-08-05', 15000000.00, 'baik', 'Server data center laboratorium');

-- ------------------------------------------------------------
-- Log aktivitas awal
-- ------------------------------------------------------------
INSERT INTO activity_logs (user_id, activity, module, description, ip_address, created_at) VALUES
(NULL, 'SYSTEM', 'INIT', 'Database aplikasi berhasil diinisialisasi.', '127.0.0.1', NOW());
