# Toko POS — Multi-tenant POS & Inventory System

## Architecture
- **Backend:** Laravel 13 (PHP 8.4), strict types, PSR-12
- **Database:** PostgreSQL 16 — multi-tenant via separate schemas (stancl/tenancy v4)
- **Frontend:** Vue 3 (Composition API, `<script setup>`) + Inertia.js + Tailwind CSS 4
- **Admin Panel:** Filament v3 — resources, forms, tables, widgets, notifications
- **AI Assistant:** Claude Sonnet via function-calling tools
- **LLM Gateway:** Local Hermes Gateway (http://127.0.0.1:20128/v1) — fallback direct API

## Multi-Tenant Rules
- Central migrations: `database/migrations/`
- Tenant migrations: `database/migrations/tenant/`
- Tiap tenant = PostgreSQL schema (`tenant_{id}`)
- Query via middleware set `search_path`
- Superadmin routes: `routes/central.php`
- Tenant routes: `routes/web.php`
- Never hardcode `tenant_id` in queries — use stancl/tenancy scoping

## Feature Flags
- Stored in `tenant_settings` table per tenant
- Evaluated via `TenantFeature::isEnabled('key', tenantId)`
- Flags: `qr_scan_enabled`, `multi_warehouse`, `shift_cashier`, `promo_engine`, `sales_order`, `salesman`, `debt_tracking`, `advanced_reporting`, `public_api`
- Gating di Polices/Gates + UI (komponen Vue disembunyikan via feature flag)

## RBAC (Spatie Permission)
| Role | Permissions |
|------|-------------|
| superadmin | * (all tenants) |
| admin | * (per tenant) |
| owner | products:*, orders:*, reports:read, scan:barcode |
| cashier | orders:create, orders:read, scan:barcode |
| staff | products:read, orders:read |
| salesman | orders:create, customers:*, scan:barcode |

- Gunakan `Gate`/`Policy` untuk authorization
- `php artisan permission:cache-reset` setelah ubah permission

## AI Assistant Structure
- **Entry:** `app/Services/AIAssistant/AIAssistantService.php`
- **Tools (function calling):** `app/Services/AIAssistant/Tools/*.php`
  - GetSalesSummaryTool, GetTopProductsTool, GetInventoryAlertsTool, GetDailyReportTool
- **Gateway:** `app/Services/AIAssistant/LLMGateway.php` (HTTP ke 127.0.0.1:20128/v1)
- **Context Builder:** `app/Services/AIAssistant/Context/SystemPromptBuilder.php`
- **Alerts:** `app/Services/AIAssistant/Alerts/` — scheduler + evaluators
- **Recommendations:** `app/Services/AIAssistant/Recommendations/ProductAffinityEngine.php`
- **Rate limit:** 30 req/jam (warung), 500 req/jam (enterprise) — via middleware
- **Cache:** Redis TTL 10min untuk chat context

## Actions Pattern
- Business logic di `app/Actions/{Domain}/` — single-responsibility classes
- Contoh: `app/Actions/Product/CreateProductAction.php`
- Controller hanya routing + delegasi ke Action

## Product & Inventory Model
- Products, Categories, Variants (size/color via JSON)
- Satuan (pcs, kg, dus, lusin) + konversi
- Barcode (EAN-13/UPC) + QR Code
- Multi-warehouse stock
- Supplier + Purchase Orders
- Stock opname / adjustment

## Sales Model
- Kasir (offline PWA) + receipt printing (ESC/POS)
- Discount / promo engine
- Shift kasir + settlement
- Sales Orders (enterprise: pre-order, back-order)
- Invoice / nota

## Testing
- **Framework:** Pest
- **Unit:** `tests/Unit/`
- **Feature:** `tests/Feature/`
- **Tenant-scoped:** `tests/Tenant/`
- **Browser:** `tests/Browser/` (Dusk)
- Wajib test untuk semua Policy, Action, AI Tool

## Key Commands
- `php artisan migrate` — central DB
- `php artisan tenants:migrate` — all tenant schemas
- `php artisan tenants:seed` — seed data per tenant
- `php artisan permission:cache-reset` — reset RBAC cache
- `php artisan test` — Pest suite
- `npm run dev` — Vite + Vue HMR
- `php artisan queue:work` — Horizon worker
- `php artisan reverb:start` — WebSocket server

## Code Standards
- PHP 8.4, strict_types=1
- Vue 3 Composition API, `<script setup>`
- Tailwind CSS 4 — custom CSS hanya jika Tailwind tidak mencukupi
- Blade hanya untuk layout Filament + email
- Semua query database harus discope ke tenant
- Error handling: gunakan exception, jangan silent catch
- Logging: gunakan Log facade dengan konteks tenant

## Deployment
- Docker: PHP-FPM + Nginx + Postgres 16 + Redis + MinIO
- Supervisor: Horizon + Reverb
- CI: GitHub Actions (lint, test, build)
- Deploy: Laravel Forge / manual VPS
