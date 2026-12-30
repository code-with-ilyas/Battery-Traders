<?php
namespace Tests\Feature;
use App\Models\{Customer,CustomerPayment,Sale,User};
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class CustomerLedgerDesign3Test extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(DatabaseSeeder::class); }
 public function test_ledger_design3_month_custom_and_pdf(): void {
  $admin=User::where('email','admin@sananbattery.local')->firstOrFail();
  $c=Customer::create(['name'=>'Sanan Traders Haji Camp','whatsapp'=>'03336268019','phone'=>'03336268019','address'=>'Haji Camp Adda','opening_balance'=>1000]);
  Sale::create(['customer_id'=>$c->id,'user_id'=>$admin->id,'invoice_no'=>'IV-100','sale_date'=>'2026-12-03','subtotal'=>5000,'total'=>5000,'paid_amount'=>2000,'payment_method'=>'Cash']);
  CustomerPayment::create(['customer_id'=>$c->id,'user_id'=>$admin->id,'payment_date'=>'2026-12-10','amount'=>1000,'payment_method'=>'Bank','note'=>'Meezan']);
  $this->actingAs($admin)->get(route('customers.show',[$c,'month'=>'2026-12']))->assertOk()
   ->assertSee('CUSTOMER LEDGER')->assertSee('Filters')->assertSee('Month Wise')->assertSee('Custom Date')
   ->assertSee('Download PDF')->assertSee('WhatsApp Send')->assertSee('Print A4')
   ->assertSee('Opening Balance')->assertSee('IV-100')->assertSee('Running Total')
   ->assertSee('3,000.00')->assertSee('Meezan Bank IBAN')
   ->assertDontSee('<aside class="sb',false);
  $this->actingAs($admin)->get(route('customers.show',[$c,'from'=>'2026-12-01','to'=>'2026-12-05']))->assertOk()
   ->assertSee('IV-100')->assertDontSee('RCV-');
  $pdf=$this->actingAs($admin)->get(route('customers.ledger.pdf',[$c,'month'=>'2026-12']));
  $pdf->assertOk(); $this->assertStringStartsWith('%PDF',$pdf->getContent());
  $this->assertStringContainsString('CUSTOMER LEDGER',$pdf->getContent());
 }
}
