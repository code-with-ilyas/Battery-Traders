<?php
namespace Tests\Feature;
use App\Models\{Brand,Category,Product,User};
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class PosDesign2Test extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(DatabaseSeeder::class); }
 public function test_pos_design1_classic_card_dropdown_select_big_cart_bold_payment(): void {
  $admin=User::where('email','admin@sananbattery.local')->firstOrFail();
  $brand=Brand::create(['name'=>'Power Plus']); $cat=Category::create(['name'=>'Car Battery']);
  Product::create(['name'=>'Pronix P255','model'=>'P255','brand_id'=>$brand->id,'category_id'=>$cat->id,'sku'=>'SBT-255','purchase_price'=>20000,'retail_price'=>25000,'wholesale_price'=>24000,'current_stock'=>12]);
  $html=$this->actingAs($admin)->get('/sales/create')->assertOk()
   ->assertSee('pos-card',false)->assertSee('pos-cart',false)->assertSee('pos-payrow',false)
   ->assertSee('pos-pay-big',false)->assertSee('pos-totalsbar',false)->assertDontSee('pos-shell',false)->assertDontSee('Add Product')
   ->assertSee('Product Search')->assertSee('product-combo',false)->assertSee('Pronix P255')
   ->assertSee('Walk-in Customer')->assertSee('Price Type')->assertSee('Sale Date')
   ->assertSee('Old Battery Exchange')->assertSee('Exchange Value')
   ->assertSee('Discount (Rs)')->assertSee('Paid Amount (Rs)')->assertSee('Payment Method')->assertSee('Note')
   ->assertSee('Subtotal')->assertSee('Payable Total')->assertSee('Remaining')
   ->assertSee('Cancel')->assertSee('Save Sale')->assertSee('Enter = next field',false)
   ->getContent();
  // Design 1: Customer upar, phir Product Search dropdown, cart, payment, exchange, totals
  $this->assertLessThan(strpos($html,'Product Search'),strpos($html,'Customer'));
  $this->assertLessThan(strpos($html,'pos-cart'),strpos($html,'Product Search'));
  $this->assertLessThan(strpos($html,'Old Battery Exchange'),strpos($html,'Discount (Rs)'));
  $this->assertLessThan(strpos($html,'pos-totalsbar'),strpos($html,'Note'));
  // POS page par sidebar nahi hoga, baaki pages par hoga
  $this->assertStringNotContainsString('MAIN MENU',$html);
  $this->assertStringNotContainsString('data-sb-group',$html);
  $this->assertStringContainsString('Pronix P255',$html);
  $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee('MAIN MENU');
 }
}
