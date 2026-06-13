# SIMAG - Manajemen Administrasi Guru

Laravel 13 + PHP 8.3 project for school administration (SMP Negeri).

## Project specs

Project requirements are in `.agents/`:
- `.agents/PRD.md` — product spec, features, milestones
- `.agents/DESIGN.md` — design tokens, typography, spacing, components
- `.agents/TASK-INSTRUCTION.md` — phased implementation tasks (7 phases)
- `.agents/TASKLIST.md` — progress checklist (22 tasks, all ✅)

## Key commands

| Command | What it does |
|---|---|
| `composer setup` | Full first-time setup: install, copy `.env`, key:generate, migrate, npm install & build |
| `composer dev` | Runs server (artisan serve) + queue worker + logs + Vite concurrently |
| `composer test` | Runs `artisan config:clear` then `artisan test` (PHPUnit) |
| `npm run build` | Build ulang aset (CSS/JS) via Vite — jalankan jika ada perubahan Sass/JS |
| `./vendor/bin/pint` | Laravel Pint (PSR-12 code style fixer) |

## Testing

- MySQL `simag_db` for dev; SQLite in-memory (`:memory:`) via phpunit.xml for tests
- Test suites: `tests/Unit/`, `tests/Feature/`
- Run focused: `php artisan test --filter=MethodName` or `php artisan test tests/Feature/SomeTest.php`

## Database

- **Local dev**: MySQL `simag_db` (configured in `.env`)
- **Testing**: SQLite in-memory (phpunit.xml)
- `php artisan migrate --force` runs all migrations
- Seeders: `RoleAndPermissionSeeder` creates 4 roles + permissions; `DatabaseSeeder` calls it + creates test users
- Test users: `admin@simag.test` (Admin), `guru@simag.test` (Guru) — password: `password`

## Stack & conventions

- **Frontend**: Blade templates, Bootstrap 5 (via Sass + Laravel UI), SweetAlert2
- **Design**: Education Blue (`#00288e`) + Professional Teal (`#006a61`), Inter font, sidebar layout
- **Auth**: Laravel UI bootstrap scaffolding (`php artisan ui bootstrap --auth`)
- **RBAC**: Spatie Laravel Permission — roles: Admin, Guru, Kepsek, Wali Kelas
- **PSR-4**: `App\` → `app/`, `Database\Factories\` → `database/factories/`, `Database\Seeders\` → `database/seeders/`, `Tests\` → `tests/`
- **Laravel version**: ^13.8 — PHP attributes for models; `#[Fillable]`, `#[Hidden]`
- **Aset statis**: CSS di `public/css/app.css`, JS di `public/js/app.js` (copy hasil build Vite)
- **Rebuild manual**: `npm run build` lalu `cp public/build/assets/app-*.css public/css/app.css && cp public/build/assets/app-*.js public/js/app.js`
- **Vite tidak digunakan saat runtime** — semua aset dilayani langsung dari `public/`

## Architecture notes

- **Layout**: Fixed left sidebar (280px, Education Blue), top navbar minimal, content area `margin-left: 280px`
- **Font**: Inter (via Bunny CDN, Laravel Vite font plugin)
- **Custom CSS**: `resources/css/simag.css` — sidebar, table (`simag-table`), soft badges, stat cards, ghost buttons
- **Auth views** (`login`, `register`, `verify`): extend `layouts.app`, use `@auth`/`@endauth` conditional rendering in layout
- **Bootstrap overrides**: `resources/sass/_variables.scss` — primary, secondary, body-bg, border-radius, shadows, table styles
- **Route structure**: Admin CRUD under `/admin` with middleware `role:Admin`; feature routes under middleware `role:Guru|Kepsek` etc.
- **Modal + AJAX**: Semua form CRUD menggunakan modal Bootstrap 5 + fetch API (FormData, JSON response). Controller balancing: method returns JSON via `wantsJson()` for AJAX, redirect for normal request. Konsisten di semua modul.
- **Identitas Guru**: User model punya kolom NIK (required), NIP, NUPTK, tempat_lahir, tanggal_lahir, agama, alamat, telepon, foto_profil. Relasi `mapelDiampu()` dan `kelasDiampu()` via pivot `mapel_user` (user_id, mapel_id, kelas_id).
- **Validasi akses**: Controller Agenda/Presensi/Nilai membatasi dropdown mapel & kelas hanya sesuai pivot `mapel_user`. Backend juga validasi sebelum simpan.
- **Pint**: strict PSR-12 formatting; run `./vendor/bin/pint` before committing
- `.editorconfig`: 4-space indent, LF, UTF-8
