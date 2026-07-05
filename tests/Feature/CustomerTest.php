<?php

declare(strict_types=1);

use App\Models\Customer;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

test('can list customers', function () {
    Customer::factory(3)->create();

    $response = $this->get(route('customers.index'));

    $response->assertOk();
});

test('can create customer', function () {
    $response = $this->post(route('customers.store'), [
        'name'  => 'John Doe',
        'email' => 'john@example.com',
        'phone' => '08123456789',
    ]);

    $response->assertRedirect(route('customers.index'));
    expect(Customer::where('email', 'john@example.com')->exists())->toBeTrue();
});

test('customer requires name', function () {
    $response = $this->post(route('customers.store'), [
        'email' => 'no@name.com',
    ]);

    $response->assertSessionHasErrors('name');
});

test('customer email must be unique', function () {
    Customer::factory()->create(['email' => 'dup@example.com']);

    $response = $this->post(route('customers.store'), [
        'name'  => 'Dupe',
        'email' => 'dup@example.com',
    ]);

    $response->assertSessionHasErrors('email');
});

test('can update customer', function () {
    $customer = Customer::factory()->create();

    $response = $this->put(route('customers.update', $customer->id), [
        'name' => 'Updated Name',
    ]);

    $response->assertRedirect(route('customers.index'));
    expect($customer->fresh()->name)->toBe('Updated Name');
});

test('can delete customer', function () {
    $customer = Customer::factory()->create();

    $response = $this->delete(route('customers.destroy', $customer->id));

    $response->assertRedirect(route('customers.index'));
    expect(Customer::find($customer->id))->toBeNull();
});
