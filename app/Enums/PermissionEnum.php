<?php

declare(strict_types=1);

namespace App\Enums;

enum PermissionEnum: string
{
    // Products
    case ProductsCreate = 'products:create';
    case ProductsRead   = 'products:read';
    case ProductsUpdate = 'products:update';
    case ProductsDelete = 'products:delete';

    // Orders / Sales
    case OrdersCreate = 'orders:create';
    case OrdersRead   = 'orders:read';
    case OrdersUpdate = 'orders:update';
    case OrdersDelete = 'orders:delete';

    // Reports
    case ReportsRead = 'reports:read';

    // Customers
    case CustomersCreate = 'customers:create';
    case CustomersRead   = 'customers:read';
    case CustomersUpdate = 'customers:update';
    case CustomersDelete = 'customers:delete';

    // Suppliers
    case SuppliersCreate = 'suppliers:create';
    case SuppliersRead   = 'suppliers:read';
    case SuppliersUpdate = 'suppliers:update';
    case SuppliersDelete = 'suppliers:delete';

    // Scan
    case ScanBarcode = 'scan:barcode';

    // Inventory
    case InventoryAdjust = 'inventory:adjust';
    case InventoryRead   = 'inventory:read';

    // Users / RBAC
    case UsersManage = 'users:manage';

    // Settings
    case SettingsManage = 'settings:manage';

    /** All permissions grouped by role for seeding. */
    public static function forRole(RoleEnum $role): array
    {
        return match ($role) {
            RoleEnum::Superadmin => array_column(self::cases(), 'value'),
            RoleEnum::Admin      => array_column(self::cases(), 'value'),
            RoleEnum::Owner      => [
                self::ProductsCreate->value, self::ProductsRead->value,
                self::ProductsUpdate->value, self::ProductsDelete->value,
                self::OrdersCreate->value,   self::OrdersRead->value,
                self::ReportsRead->value,    self::ScanBarcode->value,
                self::InventoryRead->value,  self::InventoryAdjust->value,
                self::CustomersRead->value,  self::SuppliersRead->value,
            ],
            RoleEnum::Cashier => [
                self::OrdersCreate->value, self::OrdersRead->value,
                self::ScanBarcode->value,
            ],
            RoleEnum::Staff => [
                self::ProductsRead->value, self::OrdersRead->value,
                self::InventoryRead->value,
            ],
            RoleEnum::Salesman => [
                self::OrdersCreate->value,
                self::CustomersCreate->value, self::CustomersRead->value,
                self::CustomersUpdate->value,
                self::ScanBarcode->value,
            ],
        };
    }
}
