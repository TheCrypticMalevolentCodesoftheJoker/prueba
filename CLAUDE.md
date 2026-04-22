# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Common Commands

```bash
# Install dependencies
composer install

# Run migrations (required after fresh clone — includes personal_access_tokens)
php artisan migrate

# Run development server (PHP + Vite + queue + logs in parallel)
composer run dev

# Run all tests
php artisan test

# Run a single test file
php artisan test tests/Feature/UserControllerTest.php

# Code formatting (Laravel Pint)
./vendor/bin/pint

# Generate Eloquent models from DB (Reliese)
php artisan code:models

# Clear all caches
php artisan optimize:clear
```

## Architecture

Laravel 12 + PHP 8.2 REST API. 11 modules under `app/Modules/`. Routes auto-loaded by `ModulesLoaderServiceProvider`. Each module's `ServiceProvider` must be registered in `bootstrap/app.php` to bind its interfaces.

### Authentication

Laravel Sanctum. Login at `POST /api/autenticacion/login` returns a Bearer token. All other routes require `Authorization: Bearer {token}` and use `auth:sanctum` middleware.

RBAC via `RoleMiddleware` (alias `role`): `Route::middleware(['auth:sanctum', 'role:Administrador'])`.

### Module patterns (two coexist)

**Full DDD** — used by Autenticacion, CRM, Venta, Inventario:
```
Domain/         → Entities (pure PHP) + Interfaces (repository contracts)
Application/    → DTOs, UseCases (business logic), Services (DB transaction boundary)
Infrastructure/ → Repositories (Eloquent ↔ Entity mapping), ServiceProvider
Presentation/   → Controllers, Requests (validation), Resources (JSON), Routes/api.php
```
Controllers inject Services. Services call UseCases inside `DB::transaction()`. Interfaces are bound to Repositories in each module's ServiceProvider.

**Simplified (Compra, Logistica, Produccion, Proyecto, RRHH, Contabilidad, KPI)** — Presentation layer only, with:
- `Infrastructure/Providers/{Module}ServiceProvider.php` registered in bootstrap (required for app boot)
- Controllers use Eloquent directly + `MessageDTO` + `ApiResponseResource`

### Shared utilities (`app/Modules/Shared/`)
- `MessageDTO` — standard envelope: `{success, code, message, payload}`
- `ApiResponseResource` — serializes `MessageDTO` to JSON with correct HTTP status code
- `ModulesLoaderServiceProvider` — auto-discovers all `Presentation/Routes/api.php` files

All API responses:
```json
{ "success": true, "code": 200, "message": "...", "payload": {} }
```

### Models
Eloquent models in `app/Models/` (Reliese-generated), named `Tbl*`. TblUsuario extends `Authenticatable` and uses `HasApiTokens` for Sanctum. Do not hand-edit generated models; re-run `php artisan code:models` after schema changes. Exception: TblUsuario has manual changes for auth.

### Adding a new DDD module

1. Create `Domain/Entities/{Name}Entity.php` and `Domain/Interfaces/{Name}Interface.php`
2. Create `Application/DTOs/{Name}DTO.php`, `Application/UseCases/{Name}UseCase.php`, `Application/Services/{Name}Service.php`
3. Create `Infrastructure/Repositories/{Name}Repository.php` and `Infrastructure/Providers/{Module}ServiceProvider.php`
4. Create `Presentation/Controllers/{Name}Controller.php`, `Presentation/Requests/{Name}Request.php`, `Presentation/Resources/{Name}Resource.php`, `Presentation/Routes/api.php`
5. Register ServiceProvider in `bootstrap/app.php`

## Database
- MySQL, database `db_solunissi`, timezone `America/Lima`
- 40+ migrations in `database/migrations/` with `2025_11_02_*` timestamps
- `2026_04_21_000001_create_personal_access_tokens_table.php` — required for Sanctum
- PHPUnit tests run against **real MySQL** (no SQLite mocks)

## Key Conventions
- **Language**: Spanish throughout (routes, controllers, DTOs, variable names)
- **Error handling**: try/catch in every controller method; return `MessageDTO` with appropriate HTTP code
- **HTTP codes**: 200 (ok), 201 (created), 400 (bad request), 401 (unauthorized), 403 (forbidden), 404 (not found), 500 (server error)
- **Soft deletes**: most entities use `estado = 'inactivo'` rather than physical deletion
- **Auto-generated codes**: use pattern `PREFIX-` + zero-padded ID (e.g., `ALM-0001`, `MAT-00001`, `CON-000001`)
- **Cross-module side effects** kept in controllers (e.g., creating project when creating contract)
- **Validation**: Form Request classes with Spanish `messages()` arrays

## Documentation
Full API documentation: `docs/API_DOCUMENTATION.md`
