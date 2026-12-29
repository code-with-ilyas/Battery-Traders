<?php
namespace Tests\Feature;
use App\Models\{Brand,Category,Product,User};
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class PosDesign2Test extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(DatabaseSeeder::class); }
 public function test_pos_jalil_style_no_top_header_cart_70_side_30_side_by_side_no_scroll(): void {
  $admin=User::where('email','admin@sananbattery.local')->firstOrFail();
  $brand=Brand::create(['name'=>'Power Plus']); $cat=Category::create(['name'=>'Car Battery']);
  Product::create(['name'=>'Pronix P255','model'=>'P255','brand_id'=>$brand->id,'category_id'=>$cat->id,'sku'=>'SBT-255','purchase_price'=>20000,'retail_price'=>25000,'wholesale_price'=>24000,'current_stock'=>12]);
  $html=$this->actingAs($admin)->get('/sales/create')->assertOk()
   ->assertSee('pos-jalil',false)->assertSee('pos-cart70',false)->assertSee('pos-side30',false)->assertSee('pos-side-style3',false)->assertSee('pos-cart',false)
   ->assertSee('pos-side-title',false)->assertSee('pos-pair',false)->assertSee('Payment')
   ->assertSee('pos-pay-big',false)->assertSee('pos-totalsbar',false)->assertDontSee('pos-shell',false)->assertDontSee('Add Product')
   ->assertSee('Product Search')->assertSee('product-combo',false)->assertSee('Pronix P255')
   ->assertSee('Walk-in Customer')->assertSee('Price Type')->assertSee('Sale Date')
   ->assertSee('Old Battery Exchange')->assertSee('Exchange Value')
   ->assertSee('Discount (Rs)')->assertSee('Paid Amount (Rs)')->assertSee('Payment Method')->assertSee('Note')
   ->assertSee('Subtotal')->assertSee('Payable Total')->assertSee('Remaining')
   ->assertSee('Cancel')->assertSee('Save Sale')->assertSee('Enter = next field',false)
   ->getContent();
  // Jalil style: cart 70% left (search, cart, exchange), baaki 30% side right, upar fields side-by-side (customer, payment, totals)
  $this->assertLessThan(strpos($html,'pos-side30'),strpos($html,'pos-cart70'));
  $this->assertLessThan(strpos($html,'pos-cart'),strpos($html,'Product Search'));
  $this->assertLessThan(strpos($html,'pos-side30'),strpos($html,'Old Battery Exchange'));
  $this->assertLessThan(strpos($html,'Customer'),strpos($html,'pos-side30'));
  $this->assertLessThan(strpos($html,'pos-totalsbar'),strpos($html,'Note'));
  // POS page par sidebar bhi nahi, top header bhi bilkul nahi; baaki pages par dono honge
  $this->assertStringNotContainsString('MAIN MENU',$html);
  $this->assertStringNotContainsString('userDropdown',$html);
  $this->assertStringNotContainsString('data-sb-group',$html);
  $this->assertStringContainsString('Pronix P255',$html);
  $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee('MAIN MENU')->assertSee('userDropdown',false);
 }
 public function test_pos_buttons_normal_size_no_header_conflict(): void {
  $admin=User::where('email','admin@sananbattery.local')->firstOrFail();
  $html=$this->actingAs($admin)->get('/sales/create')->assertOk()
   ->assertSee('Cancel')->assertSee('Save Sale')->assertSee('Product Search')
   ->assertSee('Customer')->assertSee('Price Type')->assertSee('Sale Date')
   ->getContent();
  // Buttons normal size: bare padding/font nahi, 34px normal height
  $this->assertStringContainsString('.pos-side-style3 .pos-side-actions .btn-cancel-red,.pos-side-style3 .pos-save{border-radius:8px;padding:.35rem .7rem;font-size:.8125rem;font-weight:800;line-height:1.2;min-height:34px}',$html);
  $this->assertStringNotContainsString('padding:.85rem .9rem;font-size:1rem;font-weight:900',$html);
  // Start waly headers conflict nahi: searchbar fixed height, combo min-width 0, side fields min-width 0
  $this->assertStringContainsString('.pos-searchbar{display:flex;align-items:center;gap:12px;flex:0 0 auto;min-width:0}',$html);
  $this->assertStringContainsString('.pos-side-style3 .pos-side-scroll>div{min-width:0}',$html);
 }
 public function test_pos_totals_area_35_percent_upper_payment_detail(): void {
  $admin=User::where('email','admin@sananbattery.local')->firstOrFail();
  $html=$this->actingAs($admin)->get('/sales/create')->assertOk()
   ->assertSee('Subtotal')->assertSee('Old Battery Exchange')->assertSee('Payable Total')
   ->assertSee('Paid')->assertSee('Remaining')->assertSee('Cancel')->assertSee('Save Sale')
   ->assertSee('Customer')->assertSee('Discount (Rs)')->assertSee('Paid Amount (Rs)')
   ->assertSee('Payment Method')->assertSee('Note')
   ->getContent();
  // Totals/buttons area side ki height ka 35%, upper payment detail 65%
  $this->assertStringContainsString('.pos-side-style3 .pos-side-pay{flex:0 0 35%;',$html);
  $this->assertStringContainsString('.pos-side-style3 .pos-side-scroll{flex:1 1 65%;',$html);
  // Buttons aur chotay/normal, totals font bhi normal
  $this->assertStringContainsString('min-height:34px}',$html);
  $this->assertStringContainsString('.pos-side-style3 .pos-side-pay .pos-totalsbar b{font-size:16px;font-weight:900}',$html);
  $this->assertStringNotContainsString('font-size:.875rem;font-weight:800;line-height:1.25;min-height:38px',$html);
 }
}
