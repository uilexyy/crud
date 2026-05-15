# AGENTS.md

**Laravel 12 + MySQL + Vite/Tailwind v4 scaffold with a simple Item CRUD (`items` table with `name`, `description`).**

## Commands

| Context | Command |
|---------|---------|
| Full setup | `composer setup` |
| Dev server (all services) | `composer dev` |
| Run tests | `composer test` (clears config first) |
| Run PHPUnit directly | `php artisan test` |
| Lint (Pint) | `./vendor/bin/pint` |
| Seed database | `php artisan db:seed` |
| Artisan | `php artisan <command>` |

## Seeded Accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@admin.com` | `admin123` |
| User | `user@user.com` | `user123` |

## Architecture

- **DB**: MySQL (`crud` database). Session, queue, and cache use the `database` driver backed by MySQL.
- **Tests**: SQLite `:memory:` via `phpunit.xml` (tests don't touch MySQL). Tests/ dir split into `Unit/` and `Feature/`. Extend `Tests\TestCase`.
- **Frontend**: Vite entrypoints at `resources/css/app.css`, `resources/js/app.js`. Build: `npm run build`, dev: `npm run dev` (included in `composer dev`).
- **Models**: `App\Models\User` with `HasFactory, Notifiable` (has `isAdmin()` method); `App\Models\Item` with `HasFactory`.
- **Routes**: `routes/web.php` (web), `routes/console.php` (artisan commands). No API routes yet.
- **Auth**: Manual auth (no Breeze). `App\Http\Controllers\AuthController`. Routes: `/login`, `/register`, `/logout`.
- **Roles**: `user` (default) and `admin`. Middleware `admin` alias in `bootstrap/app.php`. `/admin` route restricted to admins.
- **Items CRUD**: requires authentication. All users can view. Users can create items. Admins can delete items only (no create/edit). Edit/update not available.

## Conventions

- PSR-4: `App\` → `app/`, `Database\Factories\` → `database/factories/`, `Database\Seeders\` → `database/seeders/`, `Tests\` → `tests/`
- Indent: 4 spaces. EditorConfig in `.editorconfig`.
- Lint with Laravel Pint. No typechecker configured.

## Constraints

- PHP ^8.2, Laravel ^12.0.
- Copy `.env.example` → `.env` + `php artisan key:generate` before running.
- `.env` is gitignored. Keep secrets there.
