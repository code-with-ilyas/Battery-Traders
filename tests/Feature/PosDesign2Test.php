<?php
namespace Tests\Feature;
use App\Models\{Brand,Category,Product,User};
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class PosDesign2Test extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(DatabaseSeeder::class); }
 public function test_pos_design2_two_column_searchable_dropdown_bold_payment(): void {
  $admin=User::where('email','admin@sananbattery.local')->firstOrFail();
  $brand=Brand::create(['name'=>'Power Plus']); $cat=Category::create(['name'=>'Car Battery']);
  Product::create(['name'=>'Pronix P255','model'=>'P255','brand_id'=>$brand->id,'category_id'=>$cat->id,'sku'=>'SBT-255','purchase_price'=>20000,'retail_price'=>25000,'wholesale_price'=>24000,'current_stock'=>12]);
  $html=$this->actingAs($admin)->get('/sales/create')->assertOk()
   ->assertSee('pos-shell',false)->assertSee('pos-left',false)->assertSee('pos-pay',false)
   ->assertSee('pos-pay-big',false)->assertSee('pos-totals',false)
   ->assertSee('Product Search')->assertSee('product-combo',false)->assertSee('Pronix P255')
   ->assertSee('Walk-in Customer')->assertSee('Price Type')->assertSee('Sale Date')
   ->assertSee('Add Product')->assertSee('Old Battery Exchange')->assertSee('Exchange Value')
   ->assertSee('Discount (Rs)')->assertSee('Paid Amount (Rs)')->assertSee('Payment Method')->assertSee('Note')
   ->assertSee('Subtotal')->assertSee('Payable Total')->assertSee('Remaining')
   ->assertSee('Cancel')->assertSee('Save Sale')->assertSee('Enter = next field',false)
   ->getContent();
  // Design 2: products left, payment panel right (DOM mein products pehle, payment baad mein)
  $this->assertLessThan(strpos($html,'pos-pay'),strpos($html,'Product Search'));
  $this->assertLessThan(strpos($html,'Discount (Rs)'),strpos($html,'Old Battery Exchange'));
  // POS page par sidebar nahi hoga, baaki pages par hoga
  $this->assertStringNotContainsString('MAIN MENU',$html);
  $this->assertStringNotContainsString('data-sb-group',$html);
  $this->assertStringContainsString('Pronix P255',$html);
  $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee('MAIN MENU');
 }
}
