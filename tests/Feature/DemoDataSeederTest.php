<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\OldBattery;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Supplier;
use App\Models\Warranty;
use App\Models\WarrantyClaim;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_data_has_five_of_each_and_no_sale(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DemoDataSeeder::class);
        // Dobara chalane par duplicate nahi banna chahiye
        $this->seed(DemoDataSeeder::class);

        $this->assertSame(5, Product::where('sku', 'like', 'DEMO-%')->count());
        foreach (['Car Battery', 'UPS / Inverter Battery', 'Solar Battery', 'Motorcycle Battery', 'Truck / Commercial Battery'] as $name) {
            $category = Category::where('name', $name)->firstOrFail();
            $this->assertNotEmpty($category->image, $name.' image');
        }
        foreach (['Pronix', 'Osaka', 'Phoenix', 'AGS', 'Exide'] as $name) {
            $brand = Brand::where('name', $name)->firstOrFail();
            $this->assertNotEmpty($brand->image, $name.' image');
        }
        foreach (Product::where('sku', 'like', 'DEMO-%')->get() as $product) {
            $this->assertNotEmpty($product->image, $product->name.' image');
            $this->assertGreaterThan(0, $product->current_stock, $product->name.' stock');
            $this->assertGreaterThan(0, (float) $product->retail_price);
        }

        $this->assertSame(5, Supplier::count());
        $this->assertSame(5, Customer::count());
        $this->assertSame(5, Purchase::where('invoice_no', 'like', 'DEMO-PUR-%')->count());
        $this->assertSame(5, Expense::count());
        $this->assertSame(5, OldBattery::count());
        $this->assertSame(5, Warranty::where('serial_no', 'like', 'DEMO-SER-%')->count());
        $this->assertSame(5, WarrantyClaim::count());

        // SALE bilkul nahi — sale user khud create karega
        $this->assertSame(0, Sale::count());
    }
}
