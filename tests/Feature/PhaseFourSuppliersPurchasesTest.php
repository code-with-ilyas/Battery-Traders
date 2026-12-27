<?php
namespace Tests\Feature;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;
class PhaseFourSuppliersPurchasesTest extends TestCase
{
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(DatabaseSeeder::class); }
 private function admin(): User { return User::where('email','admin@sananbattery.local')->firstOrFail(); }
 private function product(int $stock=2): Product { return Product::create(['brand_id'=>Brand::where('name','Pronix')->firstOrFail()->id,'category_id'=>Category::where('name','Car Battery')->firstOrFail()->id,'name'=>'Phase4 Battery','type'=>'Car','sku'=>'SBT-P4','purchase_price'=>10000,'retail_price'=>12500,'is_active'=>true,'current_stock'=>$stock]); }

 public function test_supplier_image_balance_and_payment(): void
 {
  $admin=$this->admin();
  $this->actingAs($admin)->post('/suppliers',['name'=>'Pronix Supplier','phone'=>'03001234567','opening_balance'=>5000,'is_active'=>1,'image'=>UploadedFile::fake()->image('s.png',100,100)])->assertRedirect(route('suppliers.index'));
  $s=Supplier::where('name','Pronix Supplier')->firstOrFail();
  $this->assertStringStartsWith('uploads/suppliers/',$s->image); $this->assertSame(5000.0,$s->balance());
  $this->get('/suppliers')->assertOk()->assertSee('>Image<',false)->assertSee('Pronix Supplier')->assertSee('Rs 5,000');
  $this->get("/suppliers/{$s->id}")->assertOk()->assertSee('Payment Karain')->assertSee('Remaining Balance');
  $this->post("/suppliers/{$s->id}/pay",['amount'=>2000,'payment_date'=>now()->toDateString(),'payment_method'=>'Cash'])->assertRedirect();
  $this->assertSame(3000.0,$s->fresh()->balance());
  $this->post("/suppliers/{$s->id}/pay",['amount'=>99999,'payment_date'=>now()->toDateString(),'payment_method'=>'Cash'])->assertSessionHasErrors('amount');
 }

 public function test_purchase_adds_stock_updates_price_and_supplier_balance_then_delete_reverses(): void
 {
  $admin=$this->admin(); $p=$this->product(2);
  $s=Supplier::create(['name'=>'Battery Supplier','opening_balance'=>1000,'is_active'=>true]);
  $this->actingAs($admin)->get('/purchases/create')->assertOk()->assertSee('New Purchase')->assertSee('Add Product')->assertSee('Grand Total');
  $this->post('/purchases',['supplier_id'=>$s->id,'invoice_no'=>'INV-100','purchase_date'=>now()->toDateString(),'discount'=>1000,'other_charges'=>500,'paid_amount'=>10000,'payment_method'=>'Cash','items'=>[['product_id'=>$p->id,'quantity'=>3,'unit_price'=>11000],['product_id'=>$p->id,'quantity'=>1,'unit_price'=>11000]]])
   ->assertRedirect();
  $purchase=Purchase::firstOrFail();
  $this->assertSame(44000.0,(float)$purchase->subtotal); $this->assertSame(43500.0,(float)$purchase->total); $this->assertSame(33500.0,$purchase->remaining());
  $this->assertSame(6,$p->fresh()->current_stock); $this->assertSame(11000.0,(float)$p->fresh()->purchase_price);
  $this->assertSame(34500.0,$s->fresh()->balance());
  $this->assertDatabaseHas('inventory_transactions',['product_id'=>$p->id,'type'=>'add','quantity'=>4,'reference'=>'PUR-'.$purchase->id]);
  $this->get('/purchases')->assertOk()->assertSee('>Image<',false)->assertSee('INV-100')->assertSee('Rs 33,500');
  $this->get("/purchases/{$purchase->id}")->assertOk()->assertSee('Phase4 Battery')->assertSee('Grand Total');
  // Paid total se zyada block
  $this->post('/purchases',['supplier_id'=>$s->id,'purchase_date'=>now()->toDateString(),'paid_amount'=>99999,'payment_method'=>'Cash','items'=>[['product_id'=>$p->id,'quantity'=>1,'unit_price'=>100]]])->assertSessionHasErrors('paid_amount');
  $this->delete("/purchases/{$purchase->id}")->assertRedirect(route('purchases.index'));
  $this->assertSame(2,$p->fresh()->current_stock); $this->assertSame(1000.0,$s->fresh()->balance());
 }

 public function test_sidebar_links_and_supplier_delete_guard(): void
 {
  $admin=$this->admin(); $s=Supplier::create(['name'=>'Guard Supplier','is_active'=>true]);
  Purchase::create(['supplier_id'=>$s->id,'purchase_date'=>now(),'subtotal'=>100,'total'=>100,'paid_amount'=>0]);
  $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee('Suppliers')->assertSee('Purchases');
  $this->delete("/suppliers/{$s->id}")->assertSessionHasErrors('item');
  $this->assertDatabaseHas('suppliers',['id'=>$s->id]);
 }
}
