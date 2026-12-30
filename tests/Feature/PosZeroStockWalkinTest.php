<?php
namespace Tests\Feature;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class PosZeroStockWalkinTest extends TestCase
{
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(DatabaseSeeder::class); }
 private function admin(): User { return User::where('email','admin@sananbattery.local')->firstOrFail(); }
 private function product(int $stock): Product { return Product::create(['brand_id'=>Brand::where('name','Pronix')->firstOrFail()->id,'category_id'=>Category::where('name','Car Battery')->firstOrFail()->id,'name'=>'Zero Stock Battery','type'=>'Car','sku'=>'SBT-ZERO','purchase_price'=>10000,'retail_price'=>12500,'wholesale_price'=>11500,'is_active'=>true,'current_stock'=>$stock]); }

 public function test_pos_walkin_default_previous_balance_and_zero_stock_popup(): void
 {
  $admin=$this->admin(); $p=$this->product(0);
  Customer::create(['name'=>'Baqaya Customer','opening_balance'=>5000,'is_active'=>true]);
  $html=$this->actingAs($admin)->get('/sales/create')->assertOk()->getContent();
  // Customer select na karein to Walk-in by default selected, Balance matlab previous baqaya.
  $this->assertStringContainsString('Walk-in Customer — Previous Balance (Baqaya) Rs 0',$html);
  $this->assertMatchesRegularExpression('/<option value="" selected[^>]*>Walk-in Customer/',$html);
  $this->assertStringContainsString('Baqaya Customer — Previous Balance (Baqaya) Rs 5,000',$html);
  // Zero-stock popup message page par maujood hai.
  $this->assertStringContainsString('stockPopup',$html);
  $this->assertStringContainsString('ki quantity zero hai, barah-e-meharbani ye add nahi kar sakte',$html);
  // Server guard: zero-stock sale reject, sale nahi banti, stock negative nahi hota.
  $this->post('/sales',['sale_date'=>now()->toDateString(),'price_type'=>'retail','paid_amount'=>12500,'payment_method'=>'Cash','items'=>[['product_id'=>$p->id,'quantity'=>1,'unit_price'=>12500]]])
   ->assertSessionHasErrors('items');
  $this->assertSame(0,Sale::count());
  $this->assertSame(0,$p->fresh()->current_stock);
 }

 public function test_walkin_default_sale_without_customer_still_works_with_stock(): void
 {
  $admin=$this->admin(); $p=$this->product(2);
  $this->actingAs($admin)->post('/sales',['sale_date'=>now()->toDateString(),'price_type'=>'retail','paid_amount'=>12500,'payment_method'=>'Cash','items'=>[['product_id'=>$p->id,'quantity'=>1,'unit_price'=>12500]]])->assertRedirect();
  $sale=Sale::firstOrFail();
  $this->assertNull($sale->customer_id);
  $this->assertSame(1,$p->fresh()->current_stock);
 }

 public function test_walkin_paid_auto_full_total_no_upfront_udhar_message(): void
 {
  $admin=$this->admin(); $this->product(2);
  $html=$this->actingAs($admin)->get('/sales/create')->assertOk()->getContent();
  // Walk-in default par Paid auto full Payable Total hota hai, Remaining zero rehta hai.
  $this->assertStringContainsString('id="customerSelect"',$html);
  $this->assertStringContainsString('isWalkin()&&!paidManual',$html);
  $this->assertStringContainsString('paidInput.value=Math.max(Math.round(grand*100)/100,0)',$html);
  // Manual Paid (zyada = Change) overwrite nahi hota, customer change par auto reset hota hai.
  $this->assertStringContainsString('paidManual=Math.abs((+paidInput.value||0)-lastGrand)>0.001',$html);
  $this->assertStringContainsString("paidManual=!isWalkin()",$html);
  $this->assertStringContainsString("'Change':'Remaining'",$html);
  // Udhar wala message page par upfront maujood nahi, sirf Save par server rok hai.
  $this->assertStringNotContainsString('Udhar (remaining) ke liye customer select karen',$html);
 }

 public function test_walkin_remaining_rejected_on_save_named_customer_udhar_allowed(): void
 {
  $admin=$this->admin(); $p=$this->product(3);
  $customer=Customer::create(['name'=>'Udhar Customer','opening_balance'=>0,'is_active'=>true]);
  // Walk-in par remaining wali sale server reject karta hai, sale nahi banti.
  $this->actingAs($admin)->post('/sales',['sale_date'=>now()->toDateString(),'price_type'=>'retail','paid_amount'=>5000,'payment_method'=>'Cash','items'=>[['product_id'=>$p->id,'quantity'=>1,'unit_price'=>12500]]])
   ->assertSessionHasErrors('customer_id');
  $this->assertSame(0,Sale::count());
  $this->assertSame(3,$p->fresh()->current_stock);
  // Named customer par udhar allowed hai, remaining baqaya mein jata hai.
  $this->post('/sales',['customer_id'=>$customer->id,'sale_date'=>now()->toDateString(),'price_type'=>'retail','paid_amount'=>5000,'payment_method'=>'Cash','items'=>[['product_id'=>$p->id,'quantity'=>1,'unit_price'=>12500]]])->assertRedirect();
  $sale=Sale::firstOrFail();
  $this->assertSame($customer->id,$sale->customer_id);
  $this->assertSame(7500.0,(float)($sale->total-$sale->paid_amount));
  $this->assertSame(2,$p->fresh()->current_stock);
 }
}
