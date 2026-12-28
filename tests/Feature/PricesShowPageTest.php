<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PricesShowPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_prices_header_two_lines_and_show_page_without_stock_history(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();
        $product = Product::create([
            'brand_id' => Brand::where('name', 'Pronix')->firstOrFail()->id,
            'category_id' => Category::where('name', 'Car Battery')->firstOrFail()->id,
            'name' => 'Pronix Show Battery', 'model' => 'P-Show', 'type' => 'Car',
            'sku' => 'SBT-SHOW', 'purchase_price' => 10000, 'retail_price' => 12500,
            'wholesale_price' => 11500, 'warranty_months' => 12,
            'is_active' => true, 'current_stock' => 3,
        ]);

        // Prices header: pehli line Prices, dusri line P / R / W.
        $this->actingAs($admin)->get('/products')->assertOk()
            ->assertSee('>Prices</span>', false)
            ->assertSee('>P / R / W</span>', false)
            ->assertDontSee('Prices (P / R / W)');

        // Show page simple professional: detail table hai, Stock History nahi.
        // Header area (naam, brand/category/SKU, Back/Edit) main show card ke andar hai.
        $showHtml = $this->get("/products/{$product->id}")->assertOk()->getContent();
        $this->assertStringContainsString('class="show-head show-card-head"', $showHtml);
        $this->assertLessThan(strpos($showHtml, 'show-card-head'), strpos($showHtml, 'card show-body'));
        $this->assertSame(1, substr_count($showHtml, '<h2 class="show-title">Pronix Show Battery</h2>'));
        $this->get("/products/{$product->id}")->assertOk()
            ->assertSee('Pronix Show Battery')
            ->assertSee('Purchase Price')->assertSee('Retail Price')->assertSee('Wholesale Price')
            ->assertSee('Current Stock')->assertSee('show-img', false)
            ->assertDontSee('Stock History');
    }
}
