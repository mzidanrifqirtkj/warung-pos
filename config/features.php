<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Feature Flag Tier Defaults
    |--------------------------------------------------------------------------
    | Maps subscription tier → default enabled feature flags.
    | TenantSetting overrides take precedence.
    */
    'tiers' => [
        'warung' => [
            'qr_scan_enabled' => false,
            'multi_warehouse' => false,
            'shift_cashier' => true,
            'promo_engine' => false,
            'sales_order' => false,
            'salesman' => false,
            'debt_tracking' => false,
            'advanced_reporting' => false,
            'public_api' => false,
        ],
        'umkm' => [
            'qr_scan_enabled' => true,
            'multi_warehouse' => false,
            'shift_cashier' => true,
            'promo_engine' => true,
            'sales_order' => false,
            'salesman' => false,
            'debt_tracking' => true,
            'advanced_reporting' => false,
            'public_api' => false,
        ],
        'enterprise' => [
            'qr_scan_enabled' => true,
            'multi_warehouse' => true,
            'shift_cashier' => true,
            'promo_engine' => true,
            'sales_order' => true,
            'salesman' => true,
            'debt_tracking' => true,
            'advanced_reporting' => true,
            'public_api' => true,
        ],
    ],

    'ai_rate_limits' => [
        'warung' => 30,      // req/hour
        'umkm' => 100,
        'enterprise' => 500,
    ],
];
