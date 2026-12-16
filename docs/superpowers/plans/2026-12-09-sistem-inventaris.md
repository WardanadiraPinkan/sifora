# Sistem Informasi Inventarisasi dan Pengelolaan Perbaikan Fasilitas Ruangan - Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build a complete native PHP 8 + MySQL + Bootstrap 5 web application for inventory and facility repair management at a university department.

**Architecture:** Modular native PHP (no framework) with a single front controller (`public/index.php`), a simple flat router (`routes/web.php`), PDO database layer (`app/Models`), reusable view layouts, custom middleware, and helpers. MVC-ish separation without framework conventions.

**Tech Stack:** PHP 8.1+, MySQL 8, PDO prepared statements, Bootstrap 5.3 (CDN), vanilla JS, Chart.js (CDN), password_hash/password_verify, session auth.

**Spec:** User-provided prompt "PROMPT RANCANG BANGUN WEBSITE" (full requirements in conversation).

## Global Constraints

- Backend: Native PHP 8.1+ only. No Laravel/CodeIgniter/Next.js/React backend.
- DB: MySQL 8 / MariaDB. Database name: `db_inventaris_fasilitas`. InnoDB, FK, indexes, UNIQUEs.
- All DB access via PDO prepared statements. Use transactions for multi-table processes.
- Frontend: Bootstrap 5, Bootstrap Icons or Font Awesome, HTML5/CSS3/vanilla JS.
- Auth: session-based, password_hash/password_verify, re-generate session ID after login, logout clears session, role-based access (admin/dosen).
- CSRF token required on all state-changing forms. Validation + sanitization on inputs. htmlspecialchars on output.
- Uploads: validated by extension/MIME/size/random name; no PHP execution in upload dir; organized subdirs.
- Statuses: facilities condition enum (baik/rusak_ringan/rusak_berat/perbaikan); damage status enum (diajukan/diverifikasi/diproses/menunggu_suku_cadang/selesai/ditolak); severity (ringan/sedang/berat).
- Currency: Rupiah format (Rp). Dates: Indonesian format.
- Reports: filters by date/month/year/room/status, search, print, CSV export, print title with dept info.
- Pagination required for long lists; search + filters required.
- Login only public page. No public landing page. No self-registration; admin creates users.
- Floor range management via Admin (data floors 5–8 managed by admin).
- Dosen cannot access admin-only URLs (403 page). Dosen sees own reports only.
- Admin: when report marked selesai, facility condition updated to 'baik'.
- Activity logs for key actions.

## Review Focus

- Security gaps the spec implies but no task tests: CSRF token coverage on every mutating form; password never stored plain; session fixation protection (session_regenerate_id); upload MIME check (not just extension); role check on every admin route; floor/facility uniqueness enforcement.
- Financial integrity: total = quantity × unit_price; expense items linked to expense.
- Data integrity: ON DELETE rules; history preserved when reports change status; FK integrity across rooms/facilities/reports/repairs/expenses.
- UX: no dead buttons; flash messages on success/failure; 403/404 pages; confirmation modal on deletes.

---

## Task List

### Task 1: Database design, schema.sql, seed.sql, create_admin.php
**Files:**
- Create: `database/schema.sql`
- Create: `database/seed.sql`
- Create: `scripts/create_admin.php`

**Interfaces:**
- Consumes: nothing (foundation)
- Produces: MySQL database `db_inventaris_fasilitas` with 9 tables, FKs, indexes, ENUMs, DECIMALs, AUTO_INCREMENT; seed data; admin creation script with password_hash.

- [ ] Write full `database/schema.sql` (users, rooms, facilities, damage_reports, damage_histories, repair_actions, expenses, expense_items, activity_logs) with InnoDB, FKs, indexes, UNIQUE, ENUM, DECIMAL, ON DELETE/UPDATE, transactions note.
- [ ] Write `database/seed.sql` (initial admin via hashed password placeholder note, sample rooms/facilities minimal).
- [ ] Write `scripts/create_admin.php` (checks existing admin, creates with password_hash, redirects to login).
- [ ] Verify SQL syntax by review (no MySQL server guaranteed in env).

### Task 2: Application foundation — config, core classes, router, front controller, database config
**Files:**
- Create: `config/Database.php`
- Create: `config/App.php`
- Create: `app/Core/Database.php` (or merged into config) — decision: `app/Core/Database.php` PDO singleton.
- Create: `app/Core/App.php` (constants/paths)
- Create: `app/Core/Router.php`
- Create: `app/Core/Controller.php`
- Create: `app/Core/Model.php`
- Create: `app/Core/Auth.php` (session helpers)
- Create: `public/index.php`
- Create: `routes/web.php`
- Create: `app/Middleware/AuthMiddleware.php`
- Create: `app/Middleware/RoleMiddleware.php`

**Interfaces:**
- Consumes: Task 1 (DB name/tables)
- Produces: working PDO connection; route dispatch; base controller/model; session auth helpers; auth/role middleware.

- [ ] Create config classes + core classes + router + front controller + routes + middleware.
- [ ] Verify via `php -l` on all created PHP files.

### Task 3: Helpers, layouts, login page, dashboard skeleton (admin + dosen)
**Files:**
- Create: `app/Helpers/AuthHelper.php`
- Create: `app/Helpers/ValidationHelper.php`
- Create: `app/Helpers/UploadHelper.php`
- Create: `app/Helpers/FormatHelper.php`
- Create: `app/Views/layouts/header.php`
- Create: `app/Views/layouts/sidebar.php`
- Create: `app/Views/layouts/navbar.php`
- Create: `app/Views/layouts/footer.php`
- Create: `app/Views/auth/login.php`
- Create: `app/Views/admin/dashboard.php`
- Create: `app/Views/dosen/dashboard.php`

**Interfaces:**
- Consumes: Task 2, Models for stats
- Produces: Login-only public page; dashboard layouts with sidebar/navbar/breadcrumb; admin & dosen dashboards with stats; flash messages.

- [ ] Write helpers.
- [ ] Write layouts (Bootstrap 5 sidebar offcanvas responsive, navy theme).
- [ ] Write login view with show/hide password, validation, error message.
- [ ] Write dashboards (admin stats: users/rooms/facilities/reports/pengeluaran; dosen stats: own reports).

### Task 4: Auth controller, user CRUD (admin), room CRUD (admin)
**Files:**
- Create: `app/Controllers/AuthController.php`
- Create: `app/Controllers/DashboardController.php`
- Create: `app/Controllers/UserController.php`
- Create: `app/Controllers/RoomController.php`
- Create: views...

**Interfaces:**
- Consumes: Tasks 2-3
- Produces: login/logout working; admin user CRUD with password_hash, role, status; room CRUD.

- [ ] Auth controller: login submit, logout, session regen.
- [ ] Dashboard controller: counts per role.
- [ ] User admin CRUD: list/create/edit/delete/disable.
- [ ] Room admin CRUD: list/create/edit/delete with unique room_code.

### Task 5: Facility CRUD (admin), damage report create (dosen)/list (admin)
**Files:**
- Create: `app/Controllers/FacilityController.php`
- Create: `app/Controllers/DamageReportController.php`
- Create: facility views, damage report views.

- [ ] Admin facility CRUD with search/filter (room, condition)/pagination; upload photo.
- [ ] Dosen create damage report (auto report code, auto date, reporter from session, room, facility, title, desc, severity, photo, validation).
- [ ] Admin damage report list/detail with verify/status change/assign admin/note/history.

### Task 6: Repair monitoring, expense module, reports module
**Files:**
- Create: `app/Controllers/RepairController.php`
- Create: `app/Controllers/ExpenseController.php`
- Create: `app/Controllers/ReportController.php`
- Create: repair views, expense views, report views.

- [ ] Repair: list reports by status; add action (start date, notes); complete (updates facility condition to baik, creates history).
- [ ] Expense: CRUD transactions + items, total = qty × unit price, categories, upload proof, recorded_by.
- [ ] Reports: 4 types (inventory, damage, expense, facility condition) with filters, search, print, CSV export.

### Task 7: Dosen module views (rooms, facilities read-only, riwayat laporan)
**Files:**
- Create: dosen views for rooms/facilities/history/monitoring.

- [ ] Dosen: dashboard content, rooms list, facilities list, riwayat laporan (own, with status history).

### Task 8: Assets, README, install docs, final verification
**Files:**
- Create: `public/assets/css/style.css`, `public/assets/js/app.js`, Bootstrap CDN usage.
- Create: `README.md`
- Create: install instructions in README.

- [ ] CSS (navy theme, sidebar, cards, tables, forms, modal, toast, responsive offcanvas).
- [ ] JS (sidebar toggle, flash auto-dismiss, confirm modal, print handling).
- [ ] README (XAMPP/Laragon install, import schema, create admin, run).
- [ ] Final syntax check of all PHP files.

---

## Implementation Sequence

1. Task 1 → Task 2 → Task 3 → Task 4 → Task 5 → Task 6 → Task 7 → Task 8.
2. Verify `php -l` after each batch of new PHP files.
3. No build step required (plain PHP, no composer).

## Out of Scope (YAGNI) for this plan

- Real PDF library (use browser print / CSV; note PDF via print).
- Email notifications.
- Multi-tenant scoping beyond admin/dosen roles.
