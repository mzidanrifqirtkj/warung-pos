<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Customer;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(VerifyCsrfToken::class);
    }

    public function test_can_list_customers()
    {
        Customer::factory(3)->create();

        $response = $this->get(route('customers.index'));

        $response->assertOk();
    }

    public function test_can_create_customer()
    {
        $response = $this->post(route('customers.store'), [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '08123456789',
        ]);

        $response->assertRedirect(route('customers.index'));
        expect(Customer::where('email', 'john@example.com')->exists())->toBeTrue();
    }

    public function test_customer_requires_name()
    {
        $response = $this->post(route('customers.store'), [
            'email' => 'no@name.com',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_customer_email_must_be_unique()
    {
        Customer::factory()->create(['email' => 'dup@example.com']);

        $response = $this->post(route('customers.store'), [
            'name' => 'Dupe',
            'email' => 'dup@example.com',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_can_update_customer()
    {
        $customer = Customer::factory()->create();

        $response = $this->put(route('customers.update', $customer->id), [
            'name' => 'Updated Name',
        ]);

        $response->assertRedirect(route('customers.index'));
        expect($customer->fresh()->name)->toBe('Updated Name');
    }

    public function test_can_delete_customer()
    {
        $customer = Customer::factory()->create();

        $response = $this->delete(route('customers.destroy', $customer->id));

        $response->assertRedirect(route('customers.index'));
        expect(Customer::find($customer->id))->toBeNull();
    }
}
