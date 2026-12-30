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
   ->assertSee('سنان بیٹری ٹریڈرز')->assertDontSee('SALES & SERVICE')->assertDontSee('Ret / DC No')->assertSee('<th>S.No</th>',false)->assertDontSee('<th>Sr #</th>',false)
   ->assertSee('inv-bw',false)->assertSee('print-color-adjust:exact',false)
   ->assertSee('inv-whatsapp',false)->assertSee('inv-phone',false)->assertSee('inv-band-wrap',false)->assertSee('inv-band-hatch',false)->assertSee('inv-band-barcode',false)->assertSee('font-size:32px',false)->assertSee('width:185px',false)->assertSee('Meezan Bank')->assertSee('PK84 MEZN 0007 1401 1240 7190')
   ->assertSee('Enter dabane par agla field',false);
 }
 public function test_claim_invoice_print_same_to_same(): void {
  $admin=$this->admin();
  $w=Warranty::create(['customer_name'=>'Sanan Traders Haji Camp','customer_phone'=>'03336268019','brand_name'=>'Phoenix','model'=>'A60','invoice_no'=>'IV-0001','purchase_date'=>now(),'warranty_months'=>12,'expiry_date'=>now()->addYear()]);
  $this->actingAs($admin)->get(route('warranties.show',$w))->assertOk()
   ->assertSee('CLAIM INVOICE')->assertSee('Claim Invoice No')->assertSee('Total Battery')
   ->assertSee('Claim Issue')->assertSee('Items: 1')->assertSee('Print Claim Invoice')->assertSee('inv-bw',false)->assertSee('inv-band-wrap',false)->assertSee('سنان بیٹری ٹریڈرز')->assertDontSee('SALES & SERVICE')->assertSee('Meezan Bank')->assertSee('PK84 MEZN 0007 1401 1240 7190');
  $this->actingAs($admin)->get(route('warranties.index'))->assertOk()->assertSee('Print Claim Invoice');
  $this->actingAs($admin)->get(route('warranties.show',[$w,'print'=>'claim']))->assertOk()->assertSee('printClaimInvoice',false);
 }

 public function test_pos_save_and_save_print_buttons_flow(): void {
  $admin=$this->admin();
  $brand=Brand::create(['name'=>'Pronix']); $cat=Category::create(['name'=>'Car Battery']);
  $product=Product::create(['name'=>'P-65','model'=>'P-65','brand_id'=>$brand->id,'category_id'=>$cat->id,'sku'=>'SBT-065','purchase_price'=>14000,'retail_price'=>17500,'wholesale_price'=>16000,'current_stock'=>5]);
  $this->actingAs($admin)->get(route('sales.create'))->assertOk()
   ->assertSee('name="action" value="save"',false)->assertSee('name="action" value="save_print"',false)
   ->assertSee('Save + Print')->assertDontSee('target="_blank"',false)
   ->assertSee("addEventListener('click',render)",false)->assertSee('pos-cancel',false)
   ->assertSee('.pos3-actions>*',false)->assertSee('.product-list{position:absolute',false);
  $payload=['sale_date'=>now()->toDateString(),'price_type'=>'retail','paid_amount'=>17500,'payment_method'=>'Cash','items'=>[['product_id'=>$product->id,'quantity'=>1,'unit_price'=>17500]]];
  $this->actingAs($admin)->post(route('sales.store'),$payload+['action'=>'save'])->assertRedirect(route('sales.create'));
  $this->actingAs($admin)->post(route('sales.store'),$payload+['action'=>'save_print'])
   ->assertRedirect(route('sales.show',[Sale::latest('id')->first(),'auto_print'=>1]));
  $this->actingAs($admin)->get(route('sales.show',[Sale::latest('id')->first(),'auto_print'=>1]))->assertOk()
   ->assertSee('afterprint',false)->assertSee(route('sales.create'),false)->assertSee('window.print()',false);
 }
}
