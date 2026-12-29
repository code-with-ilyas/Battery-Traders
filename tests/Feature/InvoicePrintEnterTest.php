<?php
namespace Tests\Feature;
use App\Models\{Brand,Category,Customer,Product,Sale,SaleItem,User,Warranty};
use App\Support\AmountInWords;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class InvoicePrintEnterTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(DatabaseSeeder::class); }
 private function admin(): User { return User::where('email','admin@sananbattery.local')->firstOrFail(); }
 public function test_amount_in_words(): void {
  $this->assertSame('Two Lakh Thirty Five Thousand Thirty Four', AmountInWords::make(235034));
  $this->assertSame('Zero', AmountInWords::make(0));
 }
 public function test_sale_invoice_print_same_to_same_and_enter_script(): void {
  $admin=$this->admin();
  $brand=Brand::create(['name'=>'Phoenix']); $cat=Category::create(['name'=>'Car Battery']);
  $product=Product::create(['name'=>'XP220','model'=>'XP220','brand_id'=>$brand->id,'category_id'=>$cat->id,'sku'=>'SBT-001','purchase_price'=>20000,'retail_price'=>25555,'wholesale_price'=>24000,'current_stock'=>5]);
  $customer=Customer::create(['name'=>'Sanan Traders Haji Camp','phone'=>'03336268019','address'=>'Haji Camp Adda']);
  $sale=Sale::create(['customer_id'=>$customer->id,'user_id'=>$admin->id,'invoice_no'=>'IV-0001','sale_date'=>now(),'subtotal'=>51111,'discount'=>0,'exchange_value'=>5000,'total'=>46111,'paid_amount'=>40000,'payment_method'=>'Cash']);
  SaleItem::create(['sale_id'=>$sale->id,'product_id'=>$product->id,'quantity'=>2,'unit_price'=>25555.5,'total'=>51111]);
  $this->actingAs($admin)->get(route('sales.show',$sale))->assertOk()
   ->assertSee('SALE INVOICE')->assertSee('SANAN BATTERY')->assertSee('Irum Plaza, Near Kohat Road Flyover, Ring Road, Peshawar')
   ->assertSee('03336268019')->assertSee('03139777379')->assertSee('Amount in Words')
   ->assertSee('Scrap rate')->assertSee('Remaining Amount')->assertSee('Authorized Signature')->assertSee('Official Our Stamp')
   ->assertSee('Enter dabane par agla field',false);
 }
 public function test_claim_invoice_print_same_to_same(): void {
  $admin=$this->admin();
  $w=Warranty::create(['customer_name'=>'Sanan Traders Haji Camp','customer_phone'=>'03336268019','brand_name'=>'Phoenix','model'=>'A60','invoice_no'=>'IV-0001','purchase_date'=>now(),'warranty_months'=>12,'expiry_date'=>now()->addYear()]);
  $this->actingAs($admin)->get(route('warranties.show',$w))->assertOk()
   ->assertSee('CLAIM INVOICE')->assertSee('Claim Invoice No')->assertSee('Total Battery')
   ->assertSee('Claim Issue')->assertSee('Items: 1')->assertSee('Print Claim Invoice');
 }
}
