<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Warranty;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SkuShowIndexNoScrollTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function admin(): User
    {
        return User::where('email', 'admin@sananbattery.local')->firstOrFail();
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'brand_id' => Brand::where('name', 'Pronix')->firstOrFail()->id,
            'category_id' => Category::where('name', 'Car Battery')->firstOrFail()->id,
            'name' => 'Pronix SKU Test', 'type' => 'Car',
            'purchase_price' => 10000, 'retail_price' => 12500, 'is_active' => 1,
        ], $overrides);
    }

    public function test_sku_optional_entered_saved_blank_auto_and_no_barcode_field(): void
    {
        $admin = $this->admin();

        // SKU enter kare to wahi save hoga
        $this->actingAs($admin)->post('/products', $this->payload(['sku' => 'MY-SKU-99']))
            ->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', ['sku' => 'MY-SKU-99']);

        // SKU khaali chore to system khud auto banayega
        $this->post('/products', $this->payload(['name' => 'Pronix Auto SKU', 'sku' => '']))
            ->assertRedirect(route('products.index'));
        $auto = Product::where('name', 'Pronix Auto SKU')->firstOrFail();
        $this->assertNotEmpty($auto->sku);
        $this->assertStringStartsWith('SBT-', $auto->sku);

        // Barcode field kahin nahi: form, index, show
        $this->get('/products/create')->assertOk()
            ->assertSee('>SKU</label>', false)
            ->assertDontSee('khaali chorne par auto')
            ->assertDontSee('Barcode')
            ->assertDontSee('name="barcode"', false);
        $this->get('/products')->assertOk()->assertDontSee('barcode');
        $this->get("/products/{$auto->id}")->assertOk()
            ->assertSee($auto->sku)
            ->assertDontSee('Barcode');
    }

    public function test_cancel_button_has_no_x_icon(): void
    {
        $html = $this->actingAs($this->admin())->get('/products/create')->assertOk()->getContent();
        preg_match('/<a[^>]*btn-cancel-red[^>]*>(.*?)<\/a>/s', $html, $m);
        $this->assertNotEmpty($m);
        $this->assertSame('Cancel', trim(strip_tags($m[1])));
        $this->assertStringNotContainsString('<svg', $m[1]);
    }

    public function test_index_and_show_pages_normal_scroll_pro_shell(): void
    {
        $admin = $this->admin();
        $product = Product::create($this->payload(['sku' => 'SBT-SHOW-1']) + ['current_stock' => 5]);
        $customer = Customer::create(['name' => 'Customer One']);
        $supplier = Supplier::create(['name' => 'Supplier One']);
        $warranty = Warranty::create(['customer_name' => 'Customer One', 'brand_name' => 'Pronix', 'purchase_date' => now()->toDateString(), 'warranty_months' => 12]);

        foreach (['/products', '/brands', '/categories', '/customers', '/suppliers', '/sales', '/purchases', '/inventory', '/old-batteries', '/warranties', '/users', '/roles', '/cash-book'] as $url) {
            $html = $this->actingAs($admin)->get($url)->assertOk()->getContent();
            $this->assertStringContainsString('class="index-page"', $html, $url);
            // Normal professional scroll: page scroll band nahi, table scrollbar chhupa nahi
            $this->assertStringContainsString('body:has(.form-page,.index-page,.show-page){overflow-y:auto}', $html, $url);
            $this->assertStringNotContainsString('body:has(.form-page,.index-page,.show-page){overflow:hidden}', $html, $url);
            $this->assertStringNotContainsString('.index-page .overflow-x-auto::-webkit-scrollbar{display:none}', $html, $url);
        }

        foreach (["/products/{$product->id}", "/customers/{$customer->id}", "/suppliers/{$supplier->id}", "/warranties/{$warranty->id}"] as $url) {
            $html = $this->actingAs($admin)->get($url)->assertOk()->getContent();
            $this->assertStringContainsString('class="show-page"', $html, $url);
            $this->assertStringContainsString('class="show-head', $html, $url);
        }
    }

    public function test_customer_edit_save_buttons_and_enter_reaches_save(): void
    {
        $admin = $this->admin();
        $customer = Customer::create(['name' => 'Customer Save', 'whatsapp' => '0300']);
        $html = $this->actingAs($admin)->get("/customers/{$customer->id}/edit")->assertOk()->getContent();
        // Save upar bhi hai aur form ke andar neeche bhi, taake scroll karke hamesha mile
        $this->assertGreaterThanOrEqual(2, substr_count($html, '> Save</button>'));
        // Enter flow form ke bahar wale Save button tak bhi pohnchta hai
        $this->assertStringContainsString('button[form="', $html);
        // Asal save kaam karta hai
        $this->put("/customers/{$customer->id}", ['name' => 'Customer Saved', 'whatsapp' => '0311', 'is_active' => 1])
            ->assertRedirect(route('customers.index'));
        $this->assertDatabaseHas('customers', ['id' => $customer->id, 'name' => 'Customer Saved', 'whatsapp' => '0311']);
    }
}
