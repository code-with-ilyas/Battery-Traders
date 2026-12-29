<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\InventoryTransaction;
use App\Models\OldBattery;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Models\User;
use App\Models\Warranty;
use App\Models\WarrantyClaim;
use App\Support\BatteryPhotos;
use Illuminate\Database\Seeder;

/**
 * Demo data: 5 categories, 5 products (real brand names + real battery
 * photos), aur baaki modules mein 5, 5 entries.
 *
 * SALE create nahi hoti — sale user khud POS se create karega.
 * Dobara chalane par duplicate nahi banta, asal data delete/change nahi hota.
 *
 * Chalane ke liye: php artisan db:seed --class=DemoDataSeeder
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $userId = User::query()->orderBy('id')->value('id');

        // 5 categories with real battery photo each
        $categories = [];
        foreach ([
            ['Car Battery', 'car'],
            ['UPS / Inverter Battery', 'ups'],
            ['Solar Battery', 'solar'],
            ['Motorcycle Battery', 'motorcycle'],
            ['Truck / Commercial Battery', 'truck'],
        ] as [$name, $photo]) {
            $categories[$name] = Category::firstOrCreate(
                ['name' => $name],
                ['image' => $this->demoImage($photo), 'is_active' => true]
            );
            if (! $categories[$name]->image) {
                $categories[$name]->update(['image' => $this->demoImage($photo)]);
            }
        }

        // 5 real brands with image
        $brands = [];
        foreach ([
            ['Pronix', 'car'], ['Osaka', 'ups'], ['Phoenix', 'solar'],
            ['AGS', 'motorcycle'], ['Exide', 'truck'],
        ] as [$name, $photo]) {
            $brands[$name] = Brand::firstOrCreate(
                ['name' => $name],
                ['image' => $this->demoImage($photo), 'is_active' => true]
            );
            if (! $brands[$name]->image) {
                $brands[$name]->update(['image' => $this->demoImage($photo)]);
            }
        }

        // 5 products with images, prices — stock purchase se ayega
        $products = [];
        foreach ([
            // sku, name, model, brand, category, type, Ah, technology, purchase, retail, wholesale, warranty months, photo, purchase qty
            ['DEMO-001', 'Pronix P-65 Car Battery', 'P-65', 'Pronix', 'Car Battery', 'Car', 65, 'Lead Acid', 14500, 17500, 16200, 12, 'car', 10],
            ['DEMO-002', 'Osaka U-150 UPS Battery', 'U-150', 'Osaka', 'UPS / Inverter Battery', 'UPS / Inverter', 150, 'Tubular', 32000, 37500, 35000, 12, 'ups', 6],
            ['DEMO-003', 'Phoenix S-200 Solar Battery', 'S-200', 'Phoenix', 'Solar Battery', 'Solar', 200, 'Tubular', 48000, 55000, 52000, 18, 'solar', 5],
            ['DEMO-004', 'AGS M-9 Motorcycle Battery', 'M-9', 'AGS', 'Motorcycle Battery', 'Motorcycle', 9, 'Dry Charged', 3200, 4200, 3800, 6, 'motorcycle', 20],
            ['DEMO-005', 'Exide T-150 Truck Battery', 'T-150', 'Exide', 'Truck / Commercial Battery', 'Truck / Commercial', 150, 'Lead Acid', 38500, 44500, 41500, 12, 'truck', 4],
        ] as [$sku, $name, $model, $brand, $category, $type, $ah, $tech, $purchase, $retail, $wholesale, $warranty, $photo, $qty]) {
            $products[] = [
                'qty' => $qty,
                'product' => Product::firstOrCreate(['sku' => $sku], [
                    'brand_id' => $brands[$brand]->id,
                    'category_id' => $categories[$category]->id,
                    'name' => $name, 'model' => $model, 'type' => $type,
                    'ampere_ah' => $ah, 'voltage' => 12, 'technology' => $tech,
                    'specifications' => $ah.'Ah 12V '.$tech.' battery',
                    'purchase_price' => $purchase, 'retail_price' => $retail,
                    'wholesale_price' => $wholesale, 'min_stock' => 2,
                    'warranty_months' => $warranty,
                    'image' => $this->demoImage($photo),
                    'is_active' => true, 'current_stock' => 0,
                ]),
            ];
        }

        // 5 suppliers with names
        $suppliers = [];
        foreach ([
            ['Pronix Battery Distributor', '0300-1234501', 'Ring Road, Peshawar'],
            ['Osaka Power House', '0300-1234502', 'Kohat Road, Peshawar'],
            ['Phoenix Battery Agency', '0300-1234503', 'GT Road, Peshawar'],
            ['AGS Battery Traders', '0300-1234504', 'University Road, Peshawar'],
            ['Exide Battery Center', '0300-1234505', 'Charsadda Road, Peshawar'],
        ] as [$name, $phone, $address]) {
            $suppliers[] = Supplier::firstOrCreate(['name' => $name], [
                'phone' => $phone, 'whatsapp' => $phone, 'address' => $address, 'is_active' => true,
            ]);
        }

        // 5 customers with names
        $customers = [];
        foreach ([
            ['Ahmed Khan', '0321-1234501', 'Hayatabad, Peshawar'],
            ['Bilal Ahmed', '0321-1234502', 'University Town, Peshawar'],
            ['Usman Ali', '0321-1234503', 'Gulbahar, Peshawar'],
            ['Hassan Raza', '0321-1234504', 'Cantt, Peshawar'],
            ['Imran Shah', '0321-1234505', 'Ring Road, Peshawar'],
        ] as [$name, $phone, $address]) {
            $customers[] = Customer::firstOrCreate(['name' => $name], [
                'phone' => $phone, 'whatsapp' => $phone, 'address' => $address, 'is_active' => true,
            ]);
        }

        // 5 purchases — stock inhi se ayega, taake POS sale create ho sake
        foreach ($products as $i => $row) {
            $product = $row['product'];
            $qty = $row['qty'];
            $total = $qty * (float) $product->purchase_price;
            $purchase = Purchase::firstOrCreate(['invoice_no' => 'DEMO-PUR-00'.($i + 1)], [
                'supplier_id' => $suppliers[$i]->id, 'user_id' => $userId,
                'purchase_date' => today()->subDays(5 - $i),
                'subtotal' => $total, 'discount' => 0, 'other_charges' => 0,
                'total' => $total, 'paid_amount' => $total,
                'payment_method' => 'Cash', 'note' => 'Demo purchase',
            ]);
            if ($purchase->wasRecentlyCreated) {
                $purchase->items()->create([
                    'product_id' => $product->id, 'quantity' => $qty,
                    'unit_price' => $product->purchase_price, 'total' => $total,
                ]);
                $product->increment('current_stock', $qty);
                InventoryTransaction::create([
                    'product_id' => $product->id, 'user_id' => $userId,
                    'type' => 'receiving', 'quantity' => $qty,
                    'stock_after' => $product->fresh()->current_stock,
                    'reference' => $purchase->invoice_no, 'note' => 'Demo purchase stock',
                ]);
                SupplierPayment::create([
                    'supplier_id' => $suppliers[$i]->id, 'user_id' => $userId,
                    'payment_date' => $purchase->purchase_date, 'amount' => $total,
                    'payment_method' => 'Cash', 'note' => 'Demo purchase payment '.$purchase->invoice_no,
                ]);
            }
        }

        // 5 expenses
        foreach ([
            ['Rent', 'Shop Rent', 45000], ['Electricity', 'Electricity Bill', 8500],
            ['Salary', 'Staff Salary', 60000], ['Transport', 'Battery Delivery Transport', 3500],
            ['Maintenance', 'Shop Maintenance', 2500],
        ] as $i => [$category, $title, $amount]) {
            Expense::firstOrCreate(['title' => $title], [
                'expense_date' => today()->subDays($i),
                'user_id' => $userId, 'category' => $category,
                'amount' => $amount, 'payment_method' => 'Cash',
                'description' => 'Demo expense',
            ]);
        }

        // 5 old batteries (exchange stock)
        foreach ([
            ['Osaka', 'U-120', 5000], ['AGS', 'GL-65', 3500], ['Phoenix', 'XP-100', 4500],
            ['Exide', 'N-70', 4000], ['Volta', 'V-150', 5500],
        ] as $i => [$brand, $model, $value]) {
            OldBattery::firstOrCreate(
                ['brand_name' => $brand, 'model' => $model, 'note' => 'Demo old battery'],
                [
                    'customer_id' => $customers[$i]->id, 'user_id' => $userId,
                    'received_date' => today()->subDays($i), 'condition' => 'Used',
                    'plates' => '13 plates', 'weight' => 18 + $i,
                    'exchange_value' => $value, 'status' => 'in_stock',
                    'image' => $this->demoImage('car'),
                ]
            );
        }

        // 5 warranties + 5 claims (sale ke baghair, sale user khud banayega)
        foreach ($products as $i => $row) {
            $product = $row['product'];
            $warranty = Warranty::firstOrCreate(['serial_no' => 'DEMO-SER-00'.($i + 1)], [
                'customer_id' => $customers[$i]->id, 'product_id' => $product->id,
                'user_id' => $userId,
                'customer_name' => $customers[$i]->name,
                'customer_phone' => $customers[$i]->phone,
                'brand_name' => $product->brand?->name, 'model' => $product->model,
                'invoice_no' => 'DEMO-INV-00'.($i + 1),
                'purchase_date' => today()->subDays(10 - $i),
                'warranty_months' => $product->warranty_months,
                'expiry_date' => today()->subDays(10 - $i)->addMonths((int) $product->warranty_months),
                'image' => $product->image, 'note' => 'Demo warranty',
            ]);
            WarrantyClaim::firstOrCreate(
                ['warranty_id' => $warranty->id, 'problem' => 'Demo claim — battery weak'],
                [
                    'user_id' => $userId, 'claim_date' => today()->subDays($i),
                    'status' => 'pending', 'resolution_note' => 'Demo claim',
                ]
            );
        }
    }

    /** Real battery photo (embedded) ko public/uploads/demo mein likh kar path deta hai. */
    private function demoImage(string $key): ?string
    {
        $dataUri = BatteryPhotos::PHOTOS[$key] ?? null;
        if (! $dataUri || ! str_contains($dataUri, ',')) {
            return null;
        }
        $dir = public_path('uploads/demo');
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $path = $dir.'/'.$key.'.jpg';
        if (! is_file($path)) {
            file_put_contents($path, base64_decode(substr($dataUri, strpos($dataUri, ',') + 1)));
        }

        return 'uploads/demo/'.$key.'.jpg';
    }
}
