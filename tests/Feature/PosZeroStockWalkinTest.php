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
}
