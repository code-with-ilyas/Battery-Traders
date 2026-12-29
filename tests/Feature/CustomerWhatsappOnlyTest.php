<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerWhatsappOnlyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_customer_form_and_index_show_only_whatsapp(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();
        // Purana customer jiska number sirf Phone mein tha
        $old = Customer::create(['name' => 'Purana Customer', 'phone' => '03001234567']);

        $this->actingAs($admin)->get('/customers/create')
            ->assertOk()->assertSee('WhatsApp')->assertDontSee('name="phone"', false);
        $this->actingAs($admin)->get("/customers/{$old->id}/edit")
            ->assertOk()->assertSee('03001234567')->assertDontSee('name="phone"', false);
        $this->actingAs($admin)->get('/customers')
            ->assertOk()->assertSee('WhatsApp')->assertSee('03001234567');

        // Save par WhatsApp hi save hota hai, ledger button usi number se
        $this->actingAs($admin)->put("/customers/{$old->id}", [
            'name' => 'Purana Customer', 'whatsapp' => '03119876543', 'is_active' => 1,
        ])->assertRedirect(route('customers.index'));
        $this->assertDatabaseHas('customers', ['id' => $old->id, 'whatsapp' => '03119876543']);
        $this->assertSame('923119876543', $old->fresh()->whatsappNumber());
    }
}
