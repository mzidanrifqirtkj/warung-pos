<?php

declare(strict_types=1);

use App\Actions\Customer\CreateCustomerAction;
use App\Models\Customer;

test('creates customer with all fields', function () {
    $result = (new CreateCustomerAction())->execute([
        'name'         => 'Jane Doe',
        'phone'        => '0811111111',
        'email'        => 'jane@example.com',
        'address'      => 'Jl. Merdeka No.1',
        'credit_limit' => 500000,
        'points'       => 100,
    ]);

    expect($result['success'])->toBeTrue();
    expect($result['data'])->toBeInstanceOf(Customer::class);
    expect($result['data']->name)->toBe('Jane Doe');
    expect($result['data']->phone)->toBe('0811111111');
    expect(Customer::where('email', 'jane@example.com')->exists())->toBeTrue();
});

test('creates customer with minimal fields', function () {
    $result = (new CreateCustomerAction())->execute([
        'name' => 'Minimal Customer',
    ]);

    expect($result['success'])->toBeTrue();
    expect($result['data']->name)->toBe('Minimal Customer');
    expect($result['data']->credit_limit)->toBe(0.0);
    expect($result['data']->points)->toBe(0);
});
