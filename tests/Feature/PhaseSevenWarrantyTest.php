<?php
namespace Tests\Feature;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use App\Models\Warranty;
use App\Models\WarrantyClaim;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;
class PhaseSevenWarrantyTest extends TestCase
{
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(DatabaseSeeder::class); }
 private function admin(): User { return User::where('email','admin@sananbattery.local')->firstOrFail(); }
 private function product(): Product { return Product::create(['brand_id'=>Brand::where('name','Pronix')->firstOrFail()->id,'category_id'=>Category::where('name','Car Battery')->firstOrFail()->id,'name'=>'Phase7 Battery','model'=>'P7-70','type'=>'Car','sku'=>'SBT-P7','purchase_price'=>20000,'retail_price'=>25000,'wholesale_price'=>24000,'warranty_months'=>12,'is_active'=>true,'current_stock'=>5]); }

 public function test_warranty_register_search_status_and_card(): void
 {
  $admin=$this->admin(); $p=$this->product();
  $c=Customer::create(['name'=>'Warranty Customer','phone'=>'03009998888','is_active'=>true]);
  $this->actingAs($admin)->get('/warranties')->assertOk()->assertSee('Active Warranty')->assertSee('Expiring Soon')->assertSee('>Image<',false);
  $this->get('/warranties/create')->assertOk()->assertSee('Add Warranty')->assertSee('Serial Number')->assertSee('Expiry Date (auto)');
  $this->post('/warranties',[
   'customer_id'=>$c->id,'product_id'=>$p->id,'invoice_no'=>'INV-7777','serial_no'=>'SER-12345',
   'purchase_date'=>'2026-01-15','warranty_months'=>12,
   'image'=>UploadedFile::fake()->image('warranty.png',100,100),
  ])->assertRedirect();
  $w=Warranty::firstOrFail();
  $this->assertSame('2027-01-15',$w->expiry_date->toDateString());
  $this->assertSame('Pronix',$w->brand_name); $this->assertSame('P7-70',$w->model);
  $this->assertSame('Warranty Customer',$w->customer_name); $this->assertSame('03009998888',$w->customer_phone);
  $this->assertStringStartsWith('uploads/warranties/',$w->image);
  // Search invoice, serial, phone teeno se mile
  foreach(['INV-7777','SER-12345','03009998888'] as $q){
   $this->get('/warranties?search='.urlencode($q))->assertOk()->assertSee('Warranty Customer')->assertSee('SER-12345');
  }
  $this->get('/warranties?search=nahi-milna')->assertOk()->assertSee('Koi warranty nahi mili');
  // Card print page
  $this->get("/warranties/{$w->id}")->assertOk()->assertSee('WARRANTY CARD')->assertSee('Print Warranty Card')
   ->assertSee('INV-7777')->assertSee('SER-12345')->assertSee('15-01-2027')->assertSee('Claim History');
  // Expiring soon + expired status
  Warranty::create(['customer_name'=>'Soon Customer','brand_name'=>'Osaka','purchase_date'=>today()->subMonths(12)->addDays(10),'warranty_months'=>12,'expiry_date'=>today()->addDays(10)]);
  Warranty::create(['customer_name'=>'Expired Customer','brand_name'=>'Phoenix','purchase_date'=>today()->subMonths(13),'warranty_months'=>12,'expiry_date'=>today()->subMonth()]);
  $this->get('/warranties?status=expiring_soon')->assertOk()->assertSee('Soon Customer')->assertDontSee('Expired Customer');
  $this->get('/warranties?status=expired')->assertOk()->assertSee('Expired Customer')->assertDontSee('Soon Customer');
  $this->get('/dashboard')->assertOk()->assertSee('Active Warranty')->assertSee('Expiring Soon Warranty')->assertSee('Warranty');
 }

 public function test_warranty_from_sale_and_claim_flow(): void
 {
  $admin=$this->admin(); $p=$this->product();
  $c=Customer::create(['name'=>'Sale Customer','phone'=>'03001110000','is_active'=>true]);
  $this->actingAs($admin)->post('/sales',['customer_id'=>$c->id,'sale_date'=>now()->toDateString(),'price_type'=>'retail','paid_amount'=>25000,'payment_method'=>'Cash','items'=>[['product_id'=>$p->id,'quantity'=>1,'unit_price'=>25000]]])->assertRedirect();
  $sale=Sale::firstOrFail();
  $this->get("/sales/{$sale->id}")->assertOk()->assertSee('Add Warranty');
  $this->get('/warranties/create?sale_id='.$sale->id)->assertOk()->assertSee($sale->invoice_no)->assertSee('Sale Customer');
  $this->post('/warranties',['sale_id'=>$sale->id,'product_id'=>$p->id,'serial_no'=>'SER-SALE-1','purchase_date'=>now()->toDateString(),'warranty_months'=>12])->assertRedirect();
  $w=Warranty::firstOrFail();
  $this->assertSame($sale->id,$w->sale_id); $this->assertSame($sale->invoice_no,$w->invoice_no); $this->assertSame($c->id,$w->customer_id);
  // Claim pending -> approved -> replaced (replacement detail lazmi)
  $this->post("/warranties/{$w->id}/claims",['claim_date'=>now()->toDateString(),'problem'=>'Battery charge nahi ho rahi'])->assertRedirect(route('warranties.show',$w));
  $claim=WarrantyClaim::firstOrFail();
  $this->assertSame('pending',$claim->status);
  $this->get("/warranties/{$w->id}")->assertOk()->assertSee('Battery charge nahi ho rahi')->assertSee('Pending');
  $this->put("/warranties/{$w->id}/claims/{$claim->id}",['status'=>'approved','resolution_note'=>'Check kar liya'])->assertRedirect();
  $this->assertSame('approved',$claim->fresh()->status);
  $this->put("/warranties/{$w->id}/claims/{$claim->id}",['status'=>'replaced'])->assertSessionHasErrors('replacement_detail');
  $this->put("/warranties/{$w->id}/claims/{$claim->id}",['status'=>'replaced','replacement_detail'=>'Pronix P7-70, Serial SER-NEW-9'])->assertRedirect();
  $this->assertSame('replaced',$claim->fresh()->status);
  $this->get("/warranties/{$w->id}")->assertOk()->assertSee('Replaced')->assertSee('SER-NEW-9');
  // Manual walk-in warranty + edit + delete
  $this->post('/warranties',['customer_name'=>'Walk-in Ahmed','customer_phone'=>'03002223333','brand_name'=>'AGS','model'=>'GL-65','invoice_no'=>'INV-MANUAL','serial_no'=>'SER-MANUAL','purchase_date'=>now()->toDateString(),'warranty_months'=>6])->assertRedirect();
  $manual=Warranty::where('serial_no','SER-MANUAL')->firstOrFail();
  $this->assertSame(now()->addMonthsNoOverflow(6)->toDateString(),$manual->expiry_date->toDateString());
  $this->put("/warranties/{$manual->id}",['customer_name'=>'Walk-in Ahmed','customer_phone'=>'03002223333','brand_name'=>'AGS','model'=>'GL-65','invoice_no'=>'INV-MANUAL','serial_no'=>'SER-MANUAL','purchase_date'=>now()->toDateString(),'warranty_months'=>18])->assertRedirect();
  $this->assertSame(18,$manual->fresh()->warranty_months);
  $this->delete("/warranties/{$manual->id}")->assertRedirect(route('warranties.index'));
  $this->assertDatabaseMissing('warranties',['id'=>$manual->id]);
 }

 public function test_phase7_migration_heals_skeleton_warranty_tables(): void
 {
  Schema::dropIfExists('warranty_claims'); Schema::dropIfExists('warranties');
  Schema::create('warranties',function($t){$t->id();$t->timestamps();});
  Schema::create('warranty_claims',function($t){$t->id();$t->timestamps();});
  \DB::table('warranties')->insert(['created_at'=>now(),'updated_at'=>now()]);
  $migration=require database_path('migrations/2026_12_28_020000_create_phase7_warranty_tables.php');
  $migration->up();
  $this->assertTrue(Schema::hasColumn('warranties','serial_no'));
  $this->assertTrue(Schema::hasColumn('warranties','expiry_date'));
  $this->assertTrue(Schema::hasColumn('warranty_claims','status'));
  $this->assertSame(1,\DB::table('warranties')->count());
  $migration->up(); // dobara no-op
  $this->assertSame(1,\DB::table('warranties')->count());
 }
}
