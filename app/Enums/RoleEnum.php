<?php

declare(strict_types=1);

namespace App\Enums;

enum RoleEnum: string
{
    case Superadmin = 'superadmin';
    case Admin = 'admin';
    case Owner = 'owner';
    case Cashier = 'cashier';
    case Staff = 'staff';
    case Salesman = 'salesman';

    public function label(): string
    {
        return match($this) {
            self::Superadmin => 'Super Administrator',
            self::Admin      => 'Administrator',
            self::Owner      => 'Pemilik',
            self::Cashier    => 'Kasir',
            self::Staff      => 'Staff',
            self::Salesman   => 'Salesman',
        };
    }
}
