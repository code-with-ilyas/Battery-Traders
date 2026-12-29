<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryStyle1Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_inventory_page_uses_style1_classic_navy_header_with_all_fields(): void
    {
        Product::create([
            'brand_id' => Brand::where('name', 'Pronix')->firstOrFail()->id,
            'category_id' => Category::where('name', 'Car Battery')->firstOrFail()->id,
            'name' => 'Pronix P-65', 'model' => 'P-65', 'type' => 'Car',
            'ampere_ah' => 65, 'voltage' => 12, 'technology' => 'Lead Acid',
            'sku' => 'SBT-001', 'barcode' => '123456',
            'purchase_price' => 10000, 'retail_price' => 12500, 'wholesale_price' => 11500,
            'min_stock' => 2, 'warranty_months' => 12, 'is_active' => true,
            'current_stock' => 4,
        ]);

        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();

        $this->actingAs($admin)->get('/inventory')
            ->assertOk()
            // Style 1 Classic Navy Header
            ->assertSee('inv-card-head', false)
            ->assertSee('Stock add / kam / set — simple one shop hisaab')
            // Stat cards
            ->assertSee('Total Stock')->assertSee('Stock Value')->assertSee('Low Stock Products')
            // Stock Update form, all fields
            ->assertSee('Stock Update')->assertSee('Product select karen')
            ->assertSee('Stock Add')->assertSee('Stock Kam')->assertSee('Stock Set')
            ->assertSee('Quantity')->assertSee('Note (optional)')->assertSee('Save')
            // Current Stock table + live search + filter
            ->assertSee('Current Stock')->assertSee('Product, brand, category search...')
            ->assertSee('Sab Products')->assertSee('Low Stock')
            ->assertSee('S.No')->assertSee('Image')->assertSee('Brand / Category')
            ->assertSee('Min Stock')->assertSee('History')
            ->assertSee('Pronix P-65')
            // Stock History
            ->assertSee('Stock History')->assertSee('Stock After')
            // Simple one-shop: no complicated inventory
            ->assertDontSee('Godown')->assertDontSee('Stock Transfer')
            ->assertDontSee('Stock Locations')->assertDontSee('Physical Count');
    }
}
