# Toko POS — Multi-tenant POS & Inventory System with AI

Laravel 13 + Vue 3 + Inertia.js multi-tenant Point of Sale system with AI assistant.

## Stack
- **Backend:** Laravel 13, PHP 8.4, PostgreSQL 16
- **Multi-tenancy:** stancl/tenancy v4 (per-schema)
- **Frontend:** Vue 3 + Inertia.js + Tailwind CSS 4
- **Admin:** Filament v3
- **AI:** Claude Sonnet via function-calling tools
- **Queue:** Laravel Horizon + Redis
- **WebSocket:** Laravel Reverb

## Quick Start

```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate
php artisan tenants:migrate
php artisan tenants:seed
npm install && npm run build
```

## Key Commands

```bash
php artisan migrate              # central DB
php artisan tenants:migrate      # all tenant schemas
php artisan tenants:seed         # seed per tenant
php artisan permission:cache-reset
php artisan test
npm run dev
php artisan queue:work
php artisan reverb:start
```

## Docker

```bash
docker compose up -d
```

## Roles
| Role | Access |
|------|--------|
| superadmin | all tenants |
| admin | full tenant |
| owner | products, orders, reports |
| cashier | orders + scan |
| staff | read only |
| salesman | orders + customers |
