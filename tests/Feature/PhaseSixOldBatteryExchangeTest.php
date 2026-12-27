<?php
namespace Tests\Feature;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\OldBattery;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;
class PhaseSixOldBatteryExchangeTest extends TestCase
{
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(DatabaseSeeder::class); }
 private function admin(): User { return User::where('email','admin@sananbattery.local')->firstOrFail(); }
 private function product(int $stock=5): Product { return Product::create(['brand_id'=>Brand::where('name','Pronix')->firstOrFail()->id,'category_id'=>Category::where('name','Car Battery')->firstOrFail()->id,'name'=>'Phase6 Battery','type'=>'Car','sku'=>'SBT-P6','purchase_price'=>20000,'retail_price'=>25000,'wholesale_price'=>24000,'is_active'=>true,'current_stock'=>$stock]); }

 public function test_pos_exchange_25000_minus_5000_payable_20000(): void
 {
  $admin=$this->admin(); $p=$this->product(5);
  $c=Customer::create(['name'=>'Exchange Customer','phone'=>'03001112222','is_active'=>true]);
  $this->actingAs($admin)->get('/sales/create')->assertOk()->assertSee('Old Battery Exchange')->assertSee('Exchange Value')->assertSee('Payable Total');
  // Nayi battery 25000, old battery 5000, payable 20000, paid 15000, remaining 5000
  $this->post('/sales',[
   'customer_id'=>$c->id,'sale_date'=>now()->toDateString(),'price_type'=>'retail','discount'=>0,'paid_amount'=>15000,'payment_method'=>'Cash',
   'has_exchange'=>1,'exchange_brand'=>'Osaka','exchange_model'=>'NS70','exchange_condition'=>'Weak','exchange_plates'=>'13 Plates','exchange_weight'=>18.5,'exchange_quantity'=>1,'exchange_value'=>5000,
   'exchange_image'=>UploadedFile::fake()->image('old.png',100,100),
   'items'=>[['product_id'=>$p->id,'quantity'=>1,'unit_price'=>25000]],
  ])->assertRedirect();
  $sale=Sale::firstOrFail();
  $this->assertSame(5000.0,(float)$sale->exchange_value);
  $this->assertSame(20000.0,(float)$sale->total);
  $this->assertSame(5000.0,$sale->remaining());
  $this->assertSame(4,$p->fresh()->current_stock);
  $this->assertSame(5000.0,$c->fresh()->balance());
  $old=OldBattery::firstOrFail();
  $this->assertSame($sale->id,$old->sale_id); $this->assertSame('Osaka',$old->brand_name);
  $this->assertSame('in_stock',$old->status); $this->assertSame(5000.0,(float)$old->exchange_value);
  $this->assertStringStartsWith('uploads/old-batteries/',$old->image);
  // Pages: sales list exchange, invoice detail, old batteries list + dashboard card
  $this->get('/sales')->assertOk()->assertSee('Exchange')->assertSee('− Rs 5,000',false)->assertSee('Rs 20,000');
  $this->get("/sales/{$sale->id}")->assertOk()->assertSee('Old Battery Exchange: Osaka NS70')->assertSee('Payable Total');
  $this->get('/old-batteries')->assertOk()->assertSee('>Image<',false)->assertSee('Old Battery Stock')->assertSee('Osaka NS70')->assertSee('In Stock')->assertSee($sale->invoice_no);
  $this->get('/dashboard')->assertOk()->assertSee('Old Battery Stock')->assertSee('Old Battery Exchange');
  // Exchange value total se zyada block, value khaali block
  $this->post('/sales',['customer_id'=>$c->id,'sale_date'=>now()->toDateString(),'price_type'=>'retail','paid_amount'=>0,'payment_method'=>'Cash','has_exchange'=>1,'exchange_value'=>99999,'items'=>[['product_id'=>$p->id,'quantity'=>1,'unit_price'=>25000]]])->assertSessionHasErrors('exchange_value');
  $this->post('/sales',['customer_id'=>$c->id,'sale_date'=>now()->toDateString(),'price_type'=>'retail','paid_amount'=>0,'payment_method'=>'Cash','has_exchange'=>1,'exchange_value'=>0,'items'=>[['product_id'=>$p->id,'quantity'=>1,'unit_price'=>25000]]])->assertSessionHasErrors('exchange_value');
  $this->assertSame(1,Sale::count()); $this->assertSame(4,$p->fresh()->current_stock);
  // Normal sale bina exchange waisi hi
  $this->post('/sales',['sale_date'=>now()->toDateString(),'price_type'=>'retail','paid_amount'=>25000,'payment_method'=>'Cash','items'=>[['product_id'=>$p->id,'quantity'=>1,'unit_price'=>25000]]])->assertRedirect();
  $this->assertSame(0.0,(float)Sale::latest('id')->first()->exchange_value);
  $this->assertSame(1,OldBattery::count());
 }

 public function test_old_battery_sell_profit_manual_add_and_delete_rules(): void
 {
  $admin=$this->admin(); $p=$this->product(3);
  $this->actingAs($admin)->post('/sales',['sale_date'=>now()->toDateString(),'price_type'=>'retail','paid_amount'=>20000,'payment_method'=>'Cash','has_exchange'=>1,'exchange_brand'=>'Phoenix','exchange_condition'=>'Dead','exchange_value'=>5000,'items'=>[['product_id'=>$p->id,'quantity'=>1,'unit_price'=>25000]]])->assertRedirect();
  $old=OldBattery::firstOrFail(); $sale=Sale::firstOrFail();
  // Exchange wali old battery direct delete block
  $this->delete("/old-batteries/{$old->id}")->assertSessionHasErrors('old_battery');
  // Sell: 5000 wali 6500 mein, profit 1500
  $this->get("/old-batteries/{$old->id}/sell")->assertOk()->assertSee('Sell Old Battery')->assertSee('Profit / Loss');
  $this->post("/old-batteries/{$old->id}/sell",['sold_amount'=>6500,'sold_date'=>now()->toDateString(),'sold_note'=>'Scrap dealer'])->assertRedirect(route('old-batteries.index'));
  $this->assertSame('sold',$old->fresh()->status); $this->assertSame(1500.0,$old->fresh()->profit());
  $this->get('/old-batteries?status=sold')->assertOk()->assertSee('Profit Rs 1,500')->assertSee('Sold');
  // Dobara sell block, sold old battery wali sale delete block
  $this->post("/old-batteries/{$old->id}/sell",['sold_amount'=>7000,'sold_date'=>now()->toDateString()])->assertSessionHasErrors('sold_amount');
  $this->delete("/sales/{$sale->id}")->assertSessionHasErrors('sale');
  $this->assertSame(2,$p->fresh()->current_stock);
  // Manual add with image, phir delete
  $this->post('/old-batteries',['received_date'=>now()->toDateString(),'brand_name'=>'AGS','condition'=>'Used','plates'=>'11 Plates','weight'=>15,'quantity'=>2,'exchange_value'=>7000,'image'=>UploadedFile::fake()->image('ags.png',100,100)])->assertRedirect(route('old-batteries.index'));
  $manual=OldBattery::where('brand_name','AGS')->firstOrFail();
  $this->assertStringStartsWith('uploads/old-batteries/',$manual->image);
  $this->get('/old-batteries')->assertSee('AGS')->assertSee('Rs 7,000');
  $this->delete("/old-batteries/{$manual->id}")->assertRedirect(route('old-batteries.index'));
  $this->assertDatabaseMissing('old_batteries',['id'=>$manual->id]);
 }

 public function test_sale_delete_removes_unsold_old_battery_and_stock_wapas(): void
 {
  $admin=$this->admin(); $p=$this->product(2);
  $this->actingAs($admin)->post('/sales',['sale_date'=>now()->toDateString(),'price_type'=>'retail','paid_amount'=>20000,'payment_method'=>'Cash','has_exchange'=>1,'exchange_brand'=>'Volta','exchange_value'=>5000,'items'=>[['product_id'=>$p->id,'quantity'=>1,'unit_price'=>25000]]])->assertRedirect();
  $sale=Sale::firstOrFail();
  $this->assertSame(1,OldBattery::count()); $this->assertSame(1,$p->fresh()->current_stock);
  $this->delete("/sales/{$sale->id}")->assertRedirect(route('sales.index'));
  $this->assertSame(0,OldBattery::count()); $this->assertSame(2,$p->fresh()->current_stock);
 }

 public function test_phase6_migration_heals_skeleton_old_batteries_table(): void
 {
  Schema::dropIfExists('old_batteries');
  Schema::create('old_batteries',function($t){$t->id();$t->timestamps();});
  \DB::table('old_batteries')->insert(['created_at'=>now(),'updated_at'=>now()]);
  $migration=require database_path('migrations/2026_12_28_010000_create_phase6_old_battery_exchange_tables.php');
  $migration->up();
  $this->assertTrue(Schema::hasColumn('old_batteries','exchange_value'));
  $this->assertTrue(Schema::hasColumn('sales','exchange_value'));
  $this->assertSame(1,\DB::table('old_batteries')->count());
  $migration->up(); // dobara no-op
  $this->assertSame(1,\DB::table('old_batteries')->count());
 }
}
