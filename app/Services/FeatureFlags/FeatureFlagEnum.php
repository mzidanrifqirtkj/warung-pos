<?php

declare(strict_types=1);

namespace App\Services\FeatureFlags;

enum FeatureFlagEnum: string
{
    case QrScanEnabled      = 'qr_scan_enabled';
    case MultiWarehouse     = 'multi_warehouse';
    case ShiftCashier       = 'shift_cashier';
    case PromoEngine        = 'promo_engine';
    case SalesOrder         = 'sales_order';
    case Salesman           = 'salesman';
    case DebtTracking       = 'debt_tracking';
    case AdvancedReporting  = 'advanced_reporting';
    case PublicApi          = 'public_api';

    public function label(): string
    {
        return match ($this) {
            self::QrScanEnabled     => 'QR / Barcode Scan',
            self::MultiWarehouse    => 'Multi Gudang',
            self::ShiftCashier      => 'Shift Kasir',
            self::PromoEngine       => 'Promo Engine',
            self::SalesOrder        => 'Sales Order',
            self::Salesman          => 'Salesman',
            self::DebtTracking      => 'Pencatatan Hutang',
            self::AdvancedReporting => 'Laporan Lanjutan',
            self::PublicApi         => 'Public API',
        };
    }
}
