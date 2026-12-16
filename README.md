# Sistem Informasi Inventarisasi dan Pengelolaan Perbaikan Fasilitas Ruangan
**Berbasis Web pada Jurusan Teknologi Informasi**

Aplikasi web untuk mengelola data ruangan, inventaris fasilitas, pelaporan kerusakan, penanganan perbaikan, monitoring status perbaikan, dan pencatatan pengeluaran biaya perbaikan.

## Teknologi
- Backend: PHP Native 8.1+ (struktur modular + pola MVC sederhana)
- Database: MySQL 8 / MariaDB
- Frontend: HTML5, CSS3, JavaScript, Bootstrap 5, Bootstrap Icons
- Database access: PHP PDO dengan prepared statements

## Struktur Folder
```
sifora/
├── app/
│   ├── Controllers/   (Auth, Dashboard, User, Room, Facility, DamageReport, Repair, Expense, Report, Storage)
│   ├── Models/         (User, Room, Facility, DamageReport, DamageHistory, Repair, Expense, ExpenseItem, ActivityLog)
│   ├── Middleware/     (AuthMiddleware, RoleMiddleware)
│   ├── Helpers/        (AuthHelper, FlashHelper, CSRFHelper, ValidationHelper, UploadHelper, FormatHelper)
│   └── Views/          (layouts, auth, admin, dosen, errors, partials)
├── config/             (database.php, app.php)
├── database/           (schema.sql, seed.sql)
├── public/             (index.php, .htaccess, assets/)
├── routes/             (web.php)
├── storage/            (uploads/, logs/)
├── scripts/            (create_admin.php)
├── docs/               (superpowers plan)
├── README.md
└── ...
```

## Instalasi (XAMPP / Laragon)

1. **Persiapan MySQL**
   - Pastikan MySQL (XAMPP) atau MariaDB (Laragon) berjalan.
   - Buat database: `db_inventaris_fasilitas`.

2. **Import Database**
   - Import file `database/schema.sql` (struktur tabel).
   - Import file `database/seed.sql` (data awal contoh).

3. **Konfigurasi Database**
   - Sesuaikan `config/database.php` (host, port, dbname, username, password).

4. **Buat Akun Admin Pertama**
   - Buka browser: `http://localhost/sifora/scripts/create_admin.php`
   - Isi data admin (username, password minimal 8 karakter).
   - Password disimpan memakai `password_hash()`.

5. **Jalankan Aplikasi**
   - Pastikan folder web server document root mengarah ke folder aplikasi ini.
   - Akses: `http://localhost/sifora/`

## Akun
- Admin: dibuat melalui `scripts/create_admin.php`, berhak akses penuh (CRUD semua modul).
- Dosen: akun dibuat oleh Admin melalui menu **Data Pengguna**, berhak mengajukan laporan kerusakan dan memantau statusnya.

## Fitur Utama
- Login / Logout (session, password_hash, CSRF, role-based access).
- Dashboard Admin: statistik, grafik kondisi fasilitas & status laporan, laporan terbaru.
- Dashboard Dosen: ringkasan riwayat laporan dan monitoring.
- Admin: CRUD Pengguna, Ruangan, Inventaris, Laporan Kerusakan, Penanganan Perbaikan, Pengeluaran, Laporan.
- Dosen: melihat ruangan & inventaris, membuat laporan kerusakan, riwayat & monitoring status.
- Laporan: 4 jenis laporan (inventaris, kerusakan, pengeluaran, kondisi fasilitas) dengan filter, cetak, export CSV.
- Responsive design (sidebar offcanvas di mobile, tabel scroll horizontal).

## Catatan Keamanan
- Semua form wajib CSRF token.
- Semua query pakai PDO prepared statements.
- Upload file dibatasi ukuran/ekstensi dan disimpan dengan nama acak.
