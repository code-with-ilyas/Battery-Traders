<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhaseThreeTest extends TestCase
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

    private function makeProduct(array $overrides = []): Product
    {
        return Product::create(array_merge([
            'brand_id' => Brand::where('name', 'Pronix')->firstOrFail()->id,
            'category_id' => Category::where('name', 'Car Battery')->firstOrFail()->id,
            'name' => 'Pronix P-65', 'model' => 'P-65', 'type' => 'Car',
            'ampere_ah' => 65, 'voltage' => 12, 'technology' => 'Lead Acid',
            'sku' => 'SBT-001', 'barcode' => '123456',
            'purchase_price' => 10000, 'retail_price' => 12500, 'wholesale_price' => 11500,
            'min_stock' => 2, 'warranty_months' => 12, 'is_active' => true,
        ], $overrides));
    }

    public function test_catalog_seeder_creates_brands_and_categories(): void
    {
        $this->assertDatabaseHas('brands', ['name' => 'Pronix']);
        $this->assertDatabaseHas('categories', ['name' => 'Car Battery']);
        // Idempotent rerun
        $this->seed(\Database\Seeders\CatalogSeeder::class);
        $this->assertSame(1, Brand::where('name', 'Pronix')->count());
    }

    public function test_admin_can_crud_brand_and_category(): void
    {
        $this->actingAs($this->admin())
            ->post('/brands', ['name' => 'TestBrand', 'is_active' => 1])->assertRedirect(route('brands.index'));
        $brand = Brand::where('name', 'TestBrand')->firstOrFail();
        $this->put("/brands/{$brand->id}", ['name' => 'TestBrand2', 'is_active' => 1])->assertRedirect(route('brands.index'));
        $this->assertDatabaseHas('brands', ['name' => 'TestBrand2']);
        $this->delete("/brands/{$brand->id}")->assertRedirect(route('brands.index'));
        $this->assertDatabaseMissing('brands', ['name' => 'TestBrand2']);

        $this->post('/categories', ['name' => 'TestCat', 'is_active' => 1])->assertRedirect(route('categories.index'));
        $this->get('/categories')->assertOk()->assertSee('TestCat');
    }

    public function test_brand_with_products_cannot_be_deleted(): void
    {
        $product = $this->makeProduct();
        $this->actingAs($this->admin())
            ->delete("/brands/{$product->brand_id}")->assertSessionHasErrors('item');
        $this->assertDatabaseHas('brands', ['id' => $product->brand_id]);
    }

    public function test_product_create_with_opening_stock_and_auto_sku(): void
    {
        $brand = Brand::where('name', 'Pronix')->firstOrFail();
        $category = Category::where('name', 'Car Battery')->firstOrFail();
        $this->actingAs($this->admin())->post('/products', [
            'brand_id' => $brand->id, 'category_id' => $category->id,
            'name' => 'Pronix P-100', 'type' => 'Car',
            'purchase_price' => 15000, 'retail_price' => 18000,
            'opening_stock' => 10, 'min_stock' => 3, 'is_active' => 1,
        ])->assertRedirect(route('products.index'));

        $product = Product::where('name', 'Pronix P-100')->firstOrFail();
        $this->assertNotEmpty($product->sku);
        $this->assertSame(10, $product->current_stock);
        $this->assertDatabaseHas('inventory_transactions', ['product_id' => $product->id, 'type' => 'opening', 'quantity' => 10, 'stock_after' => 10]);
        $this->get('/products?search=P-100')->assertOk()->assertSee('Pronix P-100');
        $this->get("/products/{$product->id}")->assertOk()->assertSee('Current Stock')->assertDontSee('Stock History');
    }

    public function test_simple_stock_add_kam_set_and_negative_prevention(): void
    {
        $product = $this->makeProduct();
        $admin = $this->admin();

        // Stock Add (+)
        $this->actingAs($admin)->post('/inventory/move', ['product_id' => $product->id, 'type' => 'add', 'quantity' => 5])
            ->assertSessionHas('success');
        $this->assertSame(5, $product->fresh()->current_stock);
        $this->assertDatabaseHas('inventory_transactions', ['product_id' => $product->id, 'type' => 'add', 'quantity' => 5, 'stock_after' => 5]);

        // Stock Kam zyada ho to block, stock waisa hi rahe
        $this->post('/inventory/move', ['product_id' => $product->id, 'type' => 'remove', 'quantity' => 9])
            ->assertSessionHasErrors('quantity');
        $this->assertSame(5, $product->fresh()->current_stock);

        $this->post('/inventory/move', ['product_id' => $product->id, 'type' => 'remove', 'quantity' => 2]);
        $this->assertSame(3, $product->fresh()->current_stock);

        // Stock Set: total itna kar do
        $this->post('/inventory/move', ['product_id' => $product->id, 'type' => 'set', 'quantity' => 7, 'note' => 'Count']);
        $this->assertSame(7, $product->fresh()->current_stock);
        $this->assertDatabaseHas('inventory_transactions', ['product_id' => $product->id, 'type' => 'set', 'quantity' => 4, 'stock_after' => 7]);

        // Complicated types ab nahi chalte
        $this->post('/inventory/move', ['product_id' => $product->id, 'type' => 'damaged', 'quantity' => 1])
            ->assertSessionHasErrors('type');
        $this->assertSame(7, $product->fresh()->current_stock);
    }

    public function test_inventory_page_is_simple_one_shop(): void
    {
        $this->makeProduct(['current_stock' => 4]);
        $this->actingAs($this->admin())->get('/inventory')
            ->assertOk()
            ->assertSee('Stock Update')->assertSee('Stock Add')->assertSee('Stock Kam')->assertSee('Stock Set')
            ->assertSee('Current Stock')->assertSee('Stock History')
            ->assertDontSee('Godown')->assertDontSee('Stock Transfer')->assertDontSee('Damaged')
            ->assertDontSee('Returned')->assertDontSee('Stock Locations')->assertDontSee('Physical Count');
    }

    public function test_salesman_can_view_but_not_create_product(): void
    {
        $salesman = User::create(['name' => 'Sales', 'email' => 'sales@test.local', 'password' => bcrypt('password'), 'is_active' => true]);
        $salesman->assignRole('Salesman');
        $this->actingAs($salesman)->get('/products')->assertOk();
        $this->get('/inventory')->assertOk();
        $this->post('/products', [])->assertForbidden();
        $this->post('/inventory/move', [])->assertForbidden();
    }

    public function test_dashboard_shows_real_stock_and_low_stock(): void
    {
        $product = $this->makeProduct(['current_stock' => 1, 'min_stock' => 5]);
        $this->actingAs($this->admin())->get('/dashboard')
            ->assertOk()->assertSee('Total Products')->assertSee('Low Stock Alert')->assertSee($product->name);
    }

    public function test_sidebar_has_phase3_links(): void
    {
        $this->actingAs($this->admin())->get('/dashboard')
            ->assertOk()->assertSee('Products')->assertSee('Inventory')->assertSee('Brands')->assertSee('Categories');
    }
}
