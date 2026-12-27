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

class ProfessionalButtonsImageFieldTest extends TestCase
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

    public function test_brand_image_upload_show_and_remove(): void
    {
        $this->actingAs($this->admin())->post('/brands', [
            'name' => 'Image Brand', 'is_active' => 1,
            'image' => UploadedFile::fake()->image('brand.png', 200, 200),
        ])->assertRedirect(route('brands.index'));

        $brand = Brand::where('name', 'Image Brand')->firstOrFail();
        $this->assertNotEmpty($brand->image);
        $this->assertStringStartsWith('uploads/brands/', $brand->image);
        $this->assertFileExists(public_path($brand->image));

        // Table mein alag Image column + image show ho, edit form mein image area ho
        $this->get('/brands')->assertOk()
            ->assertSee('>Image<', false)->assertSee($brand->image);
        $this->get("/brands/{$brand->id}/edit")->assertOk()
            ->assertSee('Brand Image')->assertSee('data-image-box', false)
            ->assertSee($brand->image);

        $path = public_path($brand->image);
        $this->put("/brands/{$brand->id}", [
            'name' => 'Image Brand', 'is_active' => 1, 'remove_image' => 1,
        ])->assertRedirect(route('brands.index'));
        $this->assertNull($brand->fresh()->image);
        $this->assertFileDoesNotExist($path);
    }

    public function test_every_table_has_separate_image_column_and_small_icon_buttons(): void
    {
        $admin = $this->admin();

        foreach (['/brands', '/categories', '/products', '/inventory', '/users'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk()
                ->assertSee('>Image<', false)
                ->assertSee('icon-btn', false)
                ->assertSee('img-thumb', false);
        }

        Product::create([
            'brand_id' => Brand::where('name', 'Pronix')->firstOrFail()->id,
            'category_id' => Category::where('name', 'Car Battery')->firstOrFail()->id,
            'name' => 'Button Test Battery', 'type' => 'Car', 'sku' => 'SBT-BTN',
            'purchase_price' => 10000, 'retail_price' => 12500, 'is_active' => true, 'current_stock' => 2,
        ]);

        // Products table: View / Edit / Delete teeno chhote icon buttons
        $this->actingAs($admin)->get('/products')->assertOk()
            ->assertSee('title="View"', false)
            ->assertSee('title="Edit"', false)
            ->assertSee('title="Delete"', false)
            ->assertDontSee('btn-light px-2 py-1', false);
    }

    public function test_category_and_product_forms_have_proper_image_area(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/categories/create')->assertOk()
            ->assertSee('Category Image')
            ->assertSee('data-image-box', false)
            ->assertSee('Image choose karen');
        $this->actingAs($admin)->get('/products/create')->assertOk()
            ->assertSee('Product Image')
            ->assertSee('data-image-box', false)
            ->assertSee('Image choose karen');
        $this->actingAs($admin)->get('/brands/create')->assertOk()
            ->assertSee('Brand Image')
            ->assertSee('data-image-box', false)
            ->assertSee('Image choose karen');
    }
}
