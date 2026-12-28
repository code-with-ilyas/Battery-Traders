<?php
namespace Tests\Feature;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;
class PhaseEightExpensesCashBookTest extends TestCase
{
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(DatabaseSeeder::class); }
 private function admin(): User { return User::where('email','admin@sananbattery.local')->firstOrFail(); }

 public function test_expense_crud_search_and_image(): void
 {
  $admin=$this->admin();
  $this->actingAs($admin)->get('/expenses')->assertOk()->assertSee('Total Expense')->assertSee('>Image<',false);
  $this->get('/expenses/create')->assertOk()->assertSee('Add Expense')->assertSee('Receipt / Image');
  $this->post('/expenses',[
   'category'=>'Rent','title'=>'December shop rent','expense_date'=>now()->toDateString(),
   'amount'=>30000,'payment_method'=>'Cash','description'=>'Irum Plaza rent',
   'image'=>UploadedFile::fake()->image('receipt.png',100,100),
  ])->assertRedirect();
  $e=Expense::firstOrFail();
  $this->assertSame('Rent',$e->category);
  $this->assertStringStartsWith('uploads/expenses/',$e->image);
  $this->get('/expenses?search=December')->assertOk()->assertSee('December shop rent')->assertSee('30,000');
  $this->get('/expenses?category=Electricity')->assertOk()->assertSee('Koi expense nahi mila');
  // Edit + delete
  $this->put("/expenses/{$e->id}",['category'=>'Electricity','title'=>'Bijli bill','expense_date'=>now()->toDateString(),'amount'=>8500,'payment_method'=>'Bank'])->assertRedirect();
  $this->assertSame('Electricity',$e->fresh()->category);
  $this->delete("/expenses/{$e->id}")->assertRedirect();
  $this->assertSame(0,Expense::count());
  // Ghalat category / amount block
  $this->post('/expenses',['category'=>'Ghalat','expense_date'=>now()->toDateString(),'amount'=>100,'payment_method'=>'Cash'])->assertSessionHasErrors('category');
  $this->post('/expenses',['category'=>'Rent','expense_date'=>now()->toDateString(),'amount'=>0,'payment_method'=>'Cash'])->assertSessionHasErrors('amount');
 }

 public function test_cash_book_daily_summary_from_real_records(): void
 {
  $admin=$this->admin();
  $p=Product::create(['brand_id'=>Brand::where('name','Pronix')->firstOrFail()->id,'category_id'=>Category::where('name','Car Battery')->firstOrFail()->id,'name'=>'Phase8 Battery','model'=>'P8-70','type'=>'Car','sku'=>'SBT-P8','purchase_price'=>20000,'retail_price'=>25000,'wholesale_price'=>24000,'warranty_months'=>12,'is_active'=>true,'current_stock'=>10]);
  $c=Customer::create(['name'=>'Cash Customer','phone'=>'03001112222','is_active'=>true]);
  $s=Supplier::create(['name'=>'Cash Supplier','phone'=>'03003334444','is_active'=>true]);
  // Sale 25,000 paid poora
  $this->actingAs($admin)->post('/sales',['customer_id'=>$c->id,'sale_date'=>now()->toDateString(),'price_type'=>'retail','paid_amount'=>25000,'payment_method'=>'Cash','items'=>[['product_id'=>$p->id,'quantity'=>1,'unit_price'=>25000]]])->assertRedirect();
  // Purchase 20,000 paid 12,000 (8,000 payable)
  $this->post('/purchases',['supplier_id'=>$s->id,'purchase_date'=>now()->toDateString(),'paid_amount'=>12000,'payment_method'=>'Cash','items'=>[['product_id'=>$p->id,'quantity'=>1,'unit_price'=>20000]]])->assertRedirect();
  // Expense 3,000
  $this->post('/expenses',['category'=>'Transport','title'=>'Loading charges','expense_date'=>now()->toDateString(),'amount'=>3000,'payment_method'=>'Cash'])->assertRedirect();
  // Net cash = 25,000 - 12,000 - 3,000 = 10,000
  $this->get('/cash-book')->assertOk()->assertSee('Cash Book')->assertSee('Net Cash')->assertSee('10,000')
   ->assertSee('Sale Received')->assertSee('Purchase Paid')->assertSee('Supplier Payable');
  $this->get('/dashboard')->assertOk()->assertSee('Today Expense')->assertSee('Today Net Cash')->assertSee('Expenses')->assertSee('Cash Book');
  // Purani date par entry nahi
  $this->get('/cash-book?date=2020-01-01')->assertOk()->assertSee('koi cash entry nahi');
 }

 public function test_expense_migration_heals_skeleton_table(): void
 {
  Schema::dropIfExists('expenses');
  Schema::create('expenses',function($t){ $t->id(); $t->timestamps(); });
  \DB::table('expenses')->insert(['created_at'=>now(),'updated_at'=>now()]);
  $migration=require database_path('migrations/2026_12_28_030000_create_phase8_expenses_table.php');
  $migration->up();
  $this->assertTrue(Schema::hasColumn('expenses','amount'));
  $this->assertTrue(Schema::hasColumn('expenses','category'));
  $this->assertSame(1,\DB::table('expenses')->count());
  $migration->up(); // dobara run no-op
  $this->assertSame(1,\DB::table('expenses')->count());
 }
}
