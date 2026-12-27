<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockLocation;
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

    public function test_catalog_seeder_creates_brands_categories_locations(): void
    {
        $this->assertDatabaseHas('brands', ['name' => 'Pronix']);
        $this->assertDatabaseHas('categories', ['name' => 'Car Battery']);
        $this->assertDatabaseHas('stock_locations', ['name' => 'Main Shop']);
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
        $this->get("/products/{$product->id}")->assertOk()->assertSee('Stock Ledger');
    }

    public function test_stock_moves_and_negative_prevention(): void
    {
        $product = $this->makeProduct();
        $admin = $this->admin();
        $this->actingAs($admin)->post('/inventory/move', ['product_id' => $product->id, 'type' => 'receiving', 'quantity' => 5])
            ->assertSessionHas('success');
        $this->assertSame(5, $product->fresh()->current_stock);

        // Issuing more than stock is blocked
        $this->post('/inventory/move', ['product_id' => $product->id, 'type' => 'issuing', 'quantity' => 9])
            ->assertSessionHasErrors('quantity');
        $this->assertSame(5, $product->fresh()->current_stock);

        $this->post('/inventory/move', ['product_id' => $product->id, 'type' => 'issuing', 'quantity' => 2]);
        $this->assertSame(3, $product->fresh()->current_stock);

        // Damaged moves to damaged pool
        $this->post('/inventory/move', ['product_id' => $product->id, 'type' => 'damaged', 'quantity' => 1, 'note' => 'Crack']);
        $this->assertSame(2, $product->fresh()->current_stock);
        $this->assertSame(1, $product->fresh()->damaged_stock);
        $this->assertDatabaseHas('stock_adjustments', ['product_id' => $product->id, 'type' => 'damaged']);

        // Returned goes to separate pool, sellable stock unchanged
        $this->post('/inventory/move', ['product_id' => $product->id, 'type' => 'returned', 'quantity' => 4]);
        $this->assertSame(2, $product->fresh()->current_stock);
        $this->assertSame(4, $product->fresh()->returned_stock);

        // Physical count sets total
        $this->post('/inventory/move', ['product_id' => $product->id, 'type' => 'physical', 'quantity' => 7, 'note' => 'Count']);
        $this->assertSame(7, $product->fresh()->current_stock);
    }

    public function test_stock_transfer_between_locations(): void
    {
        $product = $this->makeProduct();
        $main = StockLocation::where('name', 'Main Shop')->firstOrFail();
        $godown = StockLocation::where('name', 'Godown')->firstOrFail();
        $this->actingAs($this->admin())->post('/inventory/move', ['product_id' => $product->id, 'type' => 'receiving', 'quantity' => 10]);
        $this->post('/inventory/transfer', [
            'product_id' => $product->id, 'from_location_id' => $main->id, 'to_location_id' => $godown->id, 'quantity' => 4,
        ])->assertSessionHas('success');
        $this->assertSame(10, $product->fresh()->current_stock);
        $this->assertDatabaseHas('product_stock_locations', ['product_id' => $product->id, 'stock_location_id' => $godown->id, 'quantity' => 4]);
        $this->assertDatabaseHas('inventory_transactions', ['product_id' => $product->id, 'type' => 'transfer_out', 'quantity' => -4]);

        // Transfer more than location stock blocked
        $this->post('/inventory/transfer', [
            'product_id' => $product->id, 'from_location_id' => $godown->id, 'to_location_id' => $main->id, 'quantity' => 99,
        ])->assertSessionHasErrors('quantity');
    }

    public function test_serial_numbers_unique_and_status(): void
    {
        $product = $this->makeProduct(['serial_tracking' => true]);
        $this->actingAs($this->admin())
            ->post("/products/{$product->id}/serials", ['serial_number' => 'SN-001'])
            ->assertSessionHas('success');
        $this->post("/products/{$product->id}/serials", ['serial_number' => 'SN-001'])
            ->assertSessionHasErrors('serial_number');
        $serial = $product->serials()->firstOrFail();
        $this->put("/serials/{$serial->id}", ['status' => 'damaged']);
        $this->assertSame('damaged', $serial->fresh()->status);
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
