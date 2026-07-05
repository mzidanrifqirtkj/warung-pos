<?php

declare(strict_types=1);

namespace App\Actions\Customer;

use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final class CreateCustomerAction
{
    public function execute(array $data): array
    {
        $customer = DB::transaction(function () use ($data): Customer {
            $customer = Customer::create([
                'name'         => $data['name'],
                'phone'        => $data['phone'] ?? null,
                'email'        => $data['email'] ?? null,
                'address'      => $data['address'] ?? null,
                'credit_limit' => $data['credit_limit'] ?? 0,
                'points'       => $data['points'] ?? 0,
            ]);

            Log::info('Customer created', ['customer_id' => $customer->id, 'name' => $customer->name]);

            return $customer;
        });

        return ['success' => true, 'data' => $customer, 'message' => 'Customer created'];
    }
}
