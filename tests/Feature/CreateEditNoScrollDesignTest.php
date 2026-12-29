<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\OldBattery;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Warranty;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateEditNoScrollDesignTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_create_edit_pages_use_design1_normal_scroll_top_right_red_cancel(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();
        $brand = Brand::firstOrCreate(['name' => 'Pronix']);
        $category = Category::firstOrCreate(['name' => 'Car Battery']);
        $product = Product::create(['name' => 'Pronix 140Ah', 'brand_id' => $brand->id, 'category_id' => $category->id, 'type' => 'Car', 'sku' => 'SBT-TEST-1', 'purchase_price' => 21500, 'retail_price' => 25000]);
        $supplier = Supplier::create(['name' => 'Supplier One']);
        $customer = Customer::create(['name' => 'Customer One']);
        $expense = Expense::create(['category' => 'Rent', 'expense_date' => now()->toDateString(), 'amount' => 5000]);
        $old = OldBattery::create(['brand_name' => 'Osaka', 'condition' => 'Used', 'quantity' => 1, 'exchange_value' => 5000, 'received_date' => now()->toDateString()]);
        $warranty = Warranty::create(['customer_name' => 'Customer One', 'brand_name' => 'Pronix', 'purchase_date' => now()->toDateString(), 'warranty_months' => 12]);

        $pages = [
            '/products/create', "/products/{$product->id}/edit",
            '/brands/create', "/brands/{$brand->id}/edit",
            '/categories/create', "/categories/{$category->id}/edit",
            '/suppliers/create', "/suppliers/{$supplier->id}/edit",
            '/customers/create', "/customers/{$customer->id}/edit",
            '/users/create', "/users/{$admin->id}/edit",
            '/expenses/create', "/expenses/{$expense->id}/edit",
            '/old-batteries/create', "/old-batteries/{$old->id}/edit", "/old-batteries/{$old->id}/sell",
            '/warranties/create', "/warranties/{$warranty->id}/edit",
            '/purchases/create', '/sales/create',
            '/profile', '/settings',
        ];

        foreach ($pages as $url) {
            $html = $this->actingAs($admin)->get($url)->assertOk()->getContent();
            // Design 1 shell + normal scroll CSS (fields/Save kata nahi rahega)
            $this->assertStringContainsString('form-page', $html, $url);
            $this->assertStringContainsString('main:has(.form-page,.index-page,.show-page){height:auto', $html, $url);
            $this->assertStringNotContainsString('body:has(.form-page,.index-page,.show-page){overflow:hidden}', $html, $url);
            // Buttons top-right: form-head ke andar red Cancel pehle, phir Save
            preg_match('/<div class="form-head">.*?<\/div><\/div>/s', $html, $head);
            $this->assertNotEmpty($head, $url);
            $this->assertStringContainsString('btn-cancel-red', $head[0], $url);
            $this->assertStringContainsString('Cancel</a>', $head[0], $url);
            $this->assertLessThan(strpos($head[0], 'btn-primary'), strpos($head[0], 'btn-cancel-red'), $url);
            // Red cancel style asal CSS me hai
            $this->assertStringContainsString('.btn-cancel-red{', $html, $url);
            $this->assertStringContainsString('background:#dc2626', $html, $url);
        }
    }
}
