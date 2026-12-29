<?php
namespace Tests\Feature;
use App\Models\{Brand,Category,Product,User};
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class PosDesign2Test extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(DatabaseSeeder::class); }
 public function test_pos_style1_three_cards_cart_60_payments_20_subtotal_20(): void {
  $admin=User::where('email','admin@sananbattery.local')->firstOrFail();
  $brand=Brand::create(['name'=>'Power Plus']); $cat=Category::create(['name'=>'Car Battery']);
  Product::create(['name'=>'Pronix P255','model'=>'P255','brand_id'=>$brand->id,'category_id'=>$cat->id,'sku'=>'SBT-255','purchase_price'=>20000,'retail_price'=>25000,'wholesale_price'=>24000,'current_stock'=>12]);
  $html=$this->actingAs($admin)->get('/sales/create')->assertOk()
   ->assertSee('pos-3cards',false)->assertSee('pos3-cartcard',false)->assertSee('pos3-paycard',false)->assertSee('pos3-totalcard',false)
   ->assertSee('POS Sale — Cart')->assertSee('Payments')->assertSee('Subtotal')
   ->assertDontSee('60%')->assertDontSee('20%')->assertDontSee('pos3-pct',false)
   ->assertDontSee('Add Product')
   ->assertSee('Product Search')->assertSee('product-combo',false)->assertSee('Pronix P255')
   ->assertSee('Walk-in Customer')->assertSee('Price Type')->assertSee('Sale Date')
   ->assertSee('Old Battery Exchange')->assertSee('Exchange Value')
   ->assertSee('Discount')->assertSee('Paid Amount')->assertSee('Payment Method')->assertSee('Note')
   ->assertSee('Payable Total')->assertSee('Remaining')
   ->assertSee('Cancel')->assertSee('Save Sale')->assertDontSee('Enter = next field')->assertDontSee('pos3-enter',false)
   ->getContent();
  // 3 cards order: Cart 60% pehle, phir Payments 20%, phir Subtotal 20%
  $this->assertStringContainsString('.pos-3cards{display:grid;grid-template-columns:minmax(0,6fr) minmax(0,2fr) minmax(0,2fr);',$html);
  $this->assertLessThan(strpos($html,'pos3-paycard'),strpos($html,'pos3-cartcard'));
  $this->assertLessThan(strpos($html,'pos3-totalcard'),strpos($html,'pos3-paycard'));
  $this->assertLessThan(strpos($html,'pos-cart'),strpos($html,'Product Search'));
  $this->assertLessThan(strpos($html,'pos3-paycard'),strpos($html,'Old Battery Exchange'));
  $this->assertLessThan(strpos($html,'Customer'),strpos($html,'pos3-paycard'));
  $this->assertLessThan(strpos($html,'pos3-totalcard'),strpos($html,'Note'));
  $this->assertLessThan(strpos($html,'Cancel'),strpos($html,'Remaining'));
  // POS page par sidebar bhi nahi, top header bhi bilkul nahi; baaki pages par dono honge
  $this->assertStringNotContainsString('MAIN MENU',$html);
  $this->assertStringNotContainsString('userDropdown',$html);
  $this->assertStringNotContainsString('data-sb-group',$html);
  $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee('MAIN MENU')->assertSee('userDropdown',false);
 }
 public function test_pos_style1_navy_headers_payable_emerald_remaining_red(): void {
  $admin=User::where('email','admin@sananbattery.local')->firstOrFail();
  $html=$this->actingAs($admin)->get('/sales/create')->assertOk()
   ->assertSee('pos3-head',false)->assertSee('pos3-payable',false)->assertSee('pos3-remaining',false)
   ->assertSee('Cart area — aur products yahan add honge')
   ->getContent();
  // Teeno cards white, upar navy header bar, percent text nahi
  $this->assertStringContainsString('.pos3-head{flex:0 0 auto;background:#062a45;color:#fff;',$html);
  $this->assertStringNotContainsString('.pos3-pct{',$html);
  $this->assertStringNotContainsString('.pos3-enter{',$html);
  $this->assertStringContainsString('.pos3-card{background:#fff;',$html);
  // Payable Total emerald box, Remaining halka red box, amounts bare bold
  $this->assertStringContainsString('background:#059669;border:0;border-radius:12px;',$html);
  $this->assertStringContainsString('background:#fef2f2;border:1px solid #fecaca;border-radius:12px;',$html);
  // Buttons normal size, neeche pinned
  $this->assertStringContainsString('.pos3-actions .btn-cancel-red,.pos3-actions .pos-save{flex:1;justify-content:center;min-height:42px;',$html);
  $this->assertStringNotContainsString('padding:.85rem .9rem;font-size:1rem;font-weight:900',$html);
 }
 public function test_pos_all_current_fields_preserved_in_three_cards(): void {
  $admin=User::where('email','admin@sananbattery.local')->firstOrFail();
  $this->actingAs($admin)->get('/sales/create')->assertOk()
   // Cart card fields
   ->assertSee('name="has_exchange"',false)->assertSee('name="exchange_brand"',false)->assertSee('name="exchange_model"',false)
   ->assertSee('name="exchange_condition"',false)->assertSee('name="exchange_plates"',false)->assertSee('name="exchange_weight"',false)
   ->assertSee('name="exchange_quantity"',false)->assertSee('name="exchange_value"',false)->assertSee('name="exchange_image"',false)
   ->assertSee('Brand')->assertSee('Model')->assertSee('Condition')->assertSee('Plates')->assertSee('Weight')->assertSee('Image')
   // Payments card fields
   ->assertSee('name="customer_id"',false)->assertSee('name="price_type"',false)->assertSee('name="sale_date"',false)
   ->assertSee('name="discount"',false)->assertSee('name="paid_amount"',false)->assertSee('name="payment_method"',false)->assertSee('name="note"',false)
   // Subtotal card totals
   ->assertSee('id="subtotal"',false)->assertSee('id="exchangeShow"',false)->assertSee('id="grand"',false)
   ->assertSee('id="paidShow"',false)->assertSee('id="remaining"',false);
 }
 public function test_pos_exchange_hidden_by_default_click_to_open_and_auto_check(): void {
  $admin=User::where('email','admin@sananbattery.local')->firstOrFail();
  $html=$this->actingAs($admin)->get('/sales/create')->assertOk()
   ->assertSee('id="exchangeToggle"',false)->assertSee('click karen, open hoga')
   ->assertSee('aria-expanded="false"',false)
   ->getContent();
  // Old Battery Exchange by default hide, heading click par open/close
  $this->assertStringContainsString('id="exchangeBox" class="pos3-exchange-grid"  hidden',$html);
  $this->assertStringContainsString('.pos3-exchange-grid[hidden]{display:none}',$html);
  $this->assertStringContainsString("exchangeToggle.addEventListener('click',()=>setExchangeOpen(exchangeBox.hidden))",$html);
  $this->assertStringContainsString('if(hasExchange.checked)setExchangeOpen(true)',$html);
  // Exchange fields bharte hi checkbox auto on, totals mein minus
  $this->assertStringContainsString("document.querySelectorAll('#exchangeBox input,#exchangeBox select')",$html);
  // Cart area mein zyada items: compact rows, choti thumb, kam padding
  $this->assertStringContainsString('.pos-3cards .pos-cart .td{padding:5px 12px;vertical-align:middle}',$html);
  $this->assertStringContainsString('h-9 w-9',$html);
  $this->assertStringContainsString('.pos3-cartwrap{flex:1 1 auto;min-height:0;overflow-y:auto;',$html);
 }
 public function test_pos_no_percent_or_enter_text_and_cursor_on_product_search(): void {
  $admin=User::where('email','admin@sananbattery.local')->firstOrFail();
  $html=$this->actingAs($admin)->get('/sales/create')->assertOk()
   ->assertDontSee('Enter = next field')
   ->assertDontSee('60%')->assertDontSee('20%')
   ->assertSee('id="productSearch"',false)->assertSee('autofocus',false)
   ->getContent();
  // Page open hotay hi cursor Product Select/Search field par
  $this->assertStringContainsString('id="productSearch" class="input product-search" autocomplete="off" autofocus',$html);
  $this->assertStringContainsString("productSearchInput.focus()",$html);
  // Card widths waisi hi, sirf percent labels gaye
  $this->assertStringContainsString('.pos-3cards{display:grid;grid-template-columns:minmax(0,6fr) minmax(0,2fr) minmax(0,2fr);',$html);
  $this->assertStringNotContainsString('pos3-pct',$html);
  $this->assertStringNotContainsString('pos3-enter',$html);
 }
}
