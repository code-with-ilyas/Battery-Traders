<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CategoryProductImageTest extends TestCase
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

    public function test_category_image_upload_show_and_remove(): void
    {
        $this->actingAs($this->admin())->post('/categories', [
            'name' => 'Image Cat', 'is_active' => 1,
            'image' => UploadedFile::fake()->image('cat.jpg', 200, 200),
        ])->assertRedirect(route('categories.index'));

        $category = Category::where('name', 'Image Cat')->firstOrFail();
        $this->assertNotEmpty($category->image);
        $this->assertStringStartsWith('uploads/categories/', $category->image);
        $this->assertFileExists(public_path($category->image));

        // List aur edit form mein image show ho
        $this->get('/categories')->assertOk()->assertSee($category->image);
        $this->get("/categories/{$category->id}/edit")->assertOk()
            ->assertSee('Category Image')->assertSee($category->image);

        // Remove
        $path = public_path($category->image);
        $this->put("/categories/{$category->id}", [
            'name' => 'Image Cat', 'is_active' => 1, 'remove_image' => 1,
        ])->assertRedirect(route('categories.index'));
        $this->assertNull($category->fresh()->image);
        $this->assertFileDoesNotExist($path);
    }

    public function test_product_image_upload_show_and_remove(): void
    {
        $brand = Brand::where('name', 'Pronix')->firstOrFail();
        $category = Category::where('name', 'Car Battery')->firstOrFail();

        $this->actingAs($this->admin())->post('/products', [
            'brand_id' => $brand->id, 'category_id' => $category->id,
            'name' => 'Pronix Image', 'type' => 'Car',
            'purchase_price' => 10000, 'retail_price' => 12500, 'is_active' => 1,
            'image' => UploadedFile::fake()->image('battery.jpg', 300, 300),
        ])->assertRedirect(route('products.index'));

        $product = Product::where('name', 'Pronix Image')->firstOrFail();
        $this->assertNotEmpty($product->image);
        $this->assertFileExists(public_path($product->image));
        $this->get('/products')->assertOk()->assertSee($product->image);
        $this->get("/products/{$product->id}")->assertOk()->assertSee($product->image);
        $this->get("/products/{$product->id}/edit")->assertOk()->assertSee('Product Image');

        $path = public_path($product->image);
        $this->put("/products/{$product->id}", [
            'brand_id' => $brand->id, 'category_id' => $category->id,
            'name' => 'Pronix Image', 'type' => 'Car',
            'purchase_price' => 10000, 'retail_price' => 12500, 'is_active' => 1,
            'remove_image' => 1,
        ])->assertRedirect(route('products.index'));
        $this->assertNull($product->fresh()->image);
        $this->assertFileDoesNotExist($path);
    }

    public function test_product_page_has_no_complicated_inventory_sections(): void
    {
        $product = Product::create([
            'brand_id' => Brand::where('name', 'Pronix')->firstOrFail()->id,
            'category_id' => Category::where('name', 'Car Battery')->firstOrFail()->id,
            'name' => 'Simple Product', 'type' => 'Car', 'sku' => 'SBT-900',
            'purchase_price' => 10000, 'retail_price' => 12500, 'is_active' => true, 'current_stock' => 3,
        ]);

        $this->actingAs($this->admin())->get("/products/{$product->id}")
            ->assertOk()->assertSee('Current Stock')->assertDontSee('Stock History')
            ->assertDontSee('Location Stock')->assertDontSee('Serial Numbers')
            ->assertDontSee('Damaged / Returned');
    }
}
