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
use Illuminate\Http\UploadedFile;
use Tests\TestCase;
class PhaseFiveCustomersSalesTest extends TestCase
{
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(DatabaseSeeder::class); }
 private function admin(): User { return User::where('email','admin@sananbattery.local')->firstOrFail(); }
 private function product(int $stock=5): Product { return Product::create(['brand_id'=>Brand::where('name','Pronix')->firstOrFail()->id,'category_id'=>Category::where('name','Car Battery')->firstOrFail()->id,'name'=>'Phase5 Battery','type'=>'Car','sku'=>'SBT-P5','purchase_price'=>10000,'retail_price'=>12500,'wholesale_price'=>11500,'is_active'=>true,'current_stock'=>$stock]); }

 public function test_customer_image_balance_and_payment(): void
 {
  $admin=$this->admin();
  $this->actingAs($admin)->post('/customers',['name'=>'Ahmed Customer','phone'=>'03001234567','opening_balance'=>5000,'is_active'=>1,'image'=>UploadedFile::fake()->image('c.png',100,100)])->assertRedirect(route('customers.index'));
  $c=Customer::where('name','Ahmed Customer')->firstOrFail();
  $this->assertStringStartsWith('uploads/customers/',$c->image); $this->assertSame(5000.0,$c->balance());
  $this->get('/customers')->assertOk()->assertSee('>Image<',false)->assertSee('Ahmed Customer')->assertSee('Rs 5,000');
  $this->get("/customers/{$c->id}")->assertOk()->assertSee('Payment Karain')->assertSee('Remaining Balance')->assertSee('Sale History');
  $this->post("/customers/{$c->id}/pay",['amount'=>2000,'payment_date'=>now()->toDateString(),'payment_method'=>'Cash'])->assertRedirect();
  $this->assertSame(3000.0,$c->fresh()->balance());
  $this->post("/customers/{$c->id}/pay",['amount'=>99999,'payment_date'=>now()->toDateString(),'payment_method'=>'Cash'])->assertSessionHasErrors('amount');
 }

 public function test_pos_sale_walkin_and_customer_udhar_stock_and_invoice(): void
 {
  $admin=$this->admin(); $p=$this->product(5);
  $c=Customer::create(['name'=>'Udhar Customer','opening_balance'=>1000,'is_active'=>true]);
  $this->actingAs($admin)->get('/sales/create')->assertOk()->assertSee('POS Sale')->assertSee('Walk-in Customer')->assertSee('Product Search')->assertSee('Wholesale Price')->assertSee('Payable Total');
  // Customer udhar sale: 2 x 12500 - 1000 discount = 24000, paid 10000
  $this->post('/sales',['customer_id'=>$c->id,'sale_date'=>now()->toDateString(),'price_type'=>'retail','discount'=>1000,'paid_amount'=>10000,'payment_method'=>'Cash','items'=>[['product_id'=>$p->id,'quantity'=>2,'unit_price'=>12500]]])->assertRedirect();
  $sale=Sale::firstOrFail();
  $this->assertSame('INV-0001',$sale->invoice_no); $this->assertSame(24000.0,(float)$sale->total); $this->assertSame(14000.0,$sale->remaining());
  $this->assertSame(3,$p->fresh()->current_stock); $this->assertSame(15000.0,$c->fresh()->balance());
  $this->assertDatabaseHas('inventory_transactions',['product_id'=>$p->id,'type'=>'remove','quantity'=>-2,'reference'=>'SALE-'.$sale->id]);
  $this->get('/sales')->assertOk()->assertSee('>Image<',false)->assertSee('INV-0001')->assertSee('Udhar Customer')->assertSee('Rs 14,000');
  $this->get("/sales/{$sale->id}")->assertOk()->assertSee('Phase5 Battery')->assertSee('Payable Total');
  // Walk-in full paid wholesale
  $this->post('/sales',['sale_date'=>now()->toDateString(),'price_type'=>'wholesale','paid_amount'=>11500,'payment_method'=>'Cash','items'=>[['product_id'=>$p->id,'quantity'=>1,'unit_price'=>11500]]])->assertRedirect();
  $this->assertSame(2,$p->fresh()->current_stock);
  $this->get('/sales')->assertSee('Walk-in Customer');
  // Walk-in udhar block, stock se zyada block, paid total se zyada block
  $this->post('/sales',['sale_date'=>now()->toDateString(),'price_type'=>'retail','paid_amount'=>0,'payment_method'=>'Cash','items'=>[['product_id'=>$p->id,'quantity'=>1,'unit_price'=>12500]]])->assertSessionHasErrors('customer_id');
  $this->post('/sales',['customer_id'=>$c->id,'sale_date'=>now()->toDateString(),'price_type'=>'retail','paid_amount'=>0,'payment_method'=>'Cash','items'=>[['product_id'=>$p->id,'quantity'=>99,'unit_price'=>12500]]])->assertSessionHasErrors('items');
  $this->post('/sales',['customer_id'=>$c->id,'sale_date'=>now()->toDateString(),'price_type'=>'retail','paid_amount'=>99999,'payment_method'=>'Cash','items'=>[['product_id'=>$p->id,'quantity'=>1,'unit_price'=>12500]]])->assertSessionHasErrors('paid_amount');
  $this->assertSame(2,$p->fresh()->current_stock);
  // Dashboard today sale asal number
  $this->get('/dashboard')->assertOk()->assertSee('Today Sale')->assertSee('Rs 35,500')->assertSee('Customers')->assertSee('POS Sale')->assertSee('Sales');
  // Delete sale stock wapas
  $this->delete("/sales/{$sale->id}")->assertRedirect(route('sales.index'));
  $this->assertSame(4,$p->fresh()->current_stock); $this->assertSame(1000.0,$c->fresh()->balance());
 }

 public function test_customer_delete_guard(): void
 {
  $admin=$this->admin(); $c=Customer::create(['name'=>'Guard Customer','is_active'=>true]);
  Sale::create(['customer_id'=>$c->id,'sale_date'=>now(),'subtotal'=>100,'total'=>100,'paid_amount'=>100]);
  $this->actingAs($admin)->delete("/customers/{$c->id}")->assertSessionHasErrors('item');
  $this->assertDatabaseHas('customers',['id'=>$c->id]);
 }
}
