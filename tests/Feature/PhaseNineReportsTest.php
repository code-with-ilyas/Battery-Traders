<?php
namespace Tests\Feature;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\OldBattery;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Warranty;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class PhaseNineReportsTest extends TestCase
{
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(DatabaseSeeder::class); }
 private function admin(): User { return User::where('email','admin@sananbattery.local')->firstOrFail(); }

 public function test_reports_from_real_records(): void
 {
  $admin=$this->admin();
  $p=Product::create(['brand_id'=>Brand::where('name','Pronix')->firstOrFail()->id,'category_id'=>Category::where('name','Car Battery')->firstOrFail()->id,'name'=>'Phase9 Battery','model'=>'P9-70','type'=>'Car','sku'=>'SBT-P9','purchase_price'=>20000,'retail_price'=>25000,'wholesale_price'=>24000,'warranty_months'=>12,'is_active'=>true,'current_stock'=>3,'min_stock'=>5]);
  $c=Customer::create(['name'=>'Report Customer','phone'=>'03005556666','is_active'=>true]);
  $s=Supplier::create(['name'=>'Report Supplier','phone'=>'03007778888','is_active'=>true]);
  // Sale 25,000 paid 20,000 (receivable 5,000), cost 20,000
  $this->actingAs($admin)->post('/sales',['customer_id'=>$c->id,'sale_date'=>now()->toDateString(),'price_type'=>'retail','paid_amount'=>20000,'payment_method'=>'Cash','items'=>[['product_id'=>$p->id,'quantity'=>1,'unit_price'=>25000]]])->assertRedirect();
  // Purchase 20,000 paid 12,000 (payable 8,000)
  $this->post('/purchases',['supplier_id'=>$s->id,'purchase_date'=>now()->toDateString(),'paid_amount'=>12000,'payment_method'=>'Cash','items'=>[['product_id'=>$p->id,'quantity'=>1,'unit_price'=>20000]]])->assertRedirect();
  Expense::create(['category'=>'Rent','title'=>'Shop rent','expense_date'=>today(),'amount'=>3000,'payment_method'=>'Cash']);
  OldBattery::create(['received_date'=>today(),'brand_name'=>'Osaka','model'=>'Old-70','condition'=>'Used','quantity'=>1,'exchange_value'=>5000,'status'=>'sold','sold_amount'=>6500,'sold_date'=>today()]);
  Warranty::create(['customer_id'=>$c->id,'customer_name'=>'Report Customer','brand_name'=>'Pronix','model'=>'P9-70','invoice_no'=>'INV-9001','serial_no'=>'SER-9001','purchase_date'=>today(),'warranty_months'=>12,'expiry_date'=>today()->addYear()]);

  $from=today()->startOfMonth()->toDateString(); $to=today()->toDateString();
  $this->get("/reports?type=sales&from=$from&to=$to")->assertOk()->assertSee('Sales Report')->assertSee('Report Customer')->assertSee('25,000')->assertSee('Print A4')->assertSee('Download');
  $this->get("/reports?type=purchases&from=$from&to=$to")->assertOk()->assertSee('Report Supplier')->assertSee('20,000');
  $this->get("/reports?type=expenses&from=$from&to=$to")->assertOk()->assertSee('Shop rent')->assertSee('3,000');
  // Profit: sales 25,000 - cost 20,000 = 5,000 + old profit 1,500 - expenses 3,000 = 3,500
  $this->get("/reports?type=profit&from=$from&to=$to")->assertOk()->assertSee('Profit Report')->assertSee('Net Profit')->assertSee('3,500');
  $this->get('/reports?type=stock')->assertOk()->assertSee('Phase9 Battery')->assertSee('Low Stock');
  $this->get('/reports?type=stock&filter=low')->assertOk()->assertSee('Phase9 Battery');
  $this->get('/reports?type=customers')->assertOk()->assertSee('Report Customer')->assertSee('5,000');
  $this->get('/reports?type=suppliers')->assertOk()->assertSee('Report Supplier')->assertSee('8,000');
  $this->get("/reports?type=exchange&from=$from&to=$to")->assertOk()->assertSee('Osaka')->assertSee('Profit 1,500');
  $this->get("/reports?type=warranty&from=$from&to=$to")->assertOk()->assertSee('SER-9001')->assertSee('Active');
  $this->get('/dashboard')->assertOk()->assertSee('Reports');
 }

 public function test_reports_download_csv_all_types(): void
 {
  $admin=$this->admin();
  $c=Customer::create(['name'=>'Download Customer','phone'=>'03009998888','is_active'=>true]);
  Expense::create(['category'=>'Rent','title'=>'Download rent','expense_date'=>today(),'amount'=>3000,'payment_method'=>'Cash']);
  foreach(array_keys(\App\Http\Controllers\ReportController::TYPES) as $type){
   $res=$this->actingAs($admin)->get("/reports/download?type=$type");
   $res->assertOk();
   $this->assertStringContainsString('text/csv',(string)$res->headers->get('Content-Type'));
   $this->assertStringContainsString($type.'-report-',(string)$res->headers->get('Content-Disposition'));
  }
  $csv=$this->get('/reports/download?type=expenses&search=Download')->streamedContent();
  $this->assertStringContainsString('Download rent',$csv);
  $this->assertStringContainsString('3000',$csv);
 }
}
