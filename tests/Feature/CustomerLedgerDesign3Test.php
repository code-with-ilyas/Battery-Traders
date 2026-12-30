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
  \App\Models\Setting::set('company_address','Irum Plaza, Near Kohat Road Flyover, Ring Road, Peshawar');
  $this->actingAs($admin)->get(route('customers.show',[$c,'month'=>'2026-12']))->assertOk()
   ->assertSee('CUSTOMER LEDGER')->assertSee('Filters')->assertSee('Month Wise')->assertSee('Custom Date')
   ->assertSee('Download PDF')->assertSee('WhatsApp Send')->assertSee('Print A4')
   ->assertSee('Opening Balance')->assertSee('IV-100')->assertSee('Running Total')
   ->assertSee('3,000.00')->assertSee('Meezan Bank IBAN')
   ->assertSee('ایڈریس: دکان نمبر 2، مشترکہ مارکیٹ، نزد Daewoo بس اڈہ، حاجی کیمپ، پشاور')->assertSee('dir="auto"',false)->assertSee('WhatsApp 03336268019')->assertDontSee('Irum Plaza')
   ->assertDontSee('<aside class="sb',false);
  $this->actingAs($admin)->get(route('customers.show',[$c,'from'=>'2026-12-01','to'=>'2026-12-05']))->assertOk()
   ->assertSee('IV-100')->assertDontSee('RCV-');
  $pdf=$this->actingAs($admin)->get(route('customers.ledger.pdf',[$c,'month'=>'2026-12']));
  $pdf->assertOk(); $this->assertStringStartsWith('%PDF',$pdf->getContent());
  $this->assertStringContainsString('CUSTOMER LEDGER',$pdf->getContent());
  $this->assertStringContainsString('0.027 0.122 0.302 rg',$pdf->getContent()); // navy colorful, B&W nahi
  $this->assertStringContainsString('0.02 0.59 0.41 rg',$pdf->getContent()); // emerald band
  // Invoice style PDF: SBT logo, aligned header, table form lines
  $this->assertStringContainsString('(SBT)',$pdf->getContent());
  $this->assertStringContainsString('SANAN BATTERY TRADERS',$pdf->getContent());
  $this->assertStringContainsString('Meezan Bank IBAN: PK84 MEZN 0007 1401 1240 7190',$pdf->getContent());
  $this->assertStringContainsString('/Subtype /Image',$pdf->getContent()); // Urdu naam image
  $this->assertStringContainsString(' l S',$pdf->getContent()); // table lines draw
  // Numbers ke saath WhatsApp (green) aur phone (navy) icons
  $this->assertStringContainsString('0.145 0.827 0.4 rg',$pdf->getContent());
  $this->assertStringContainsString('(03336268019)',$pdf->getContent());
  $this->assertStringContainsString('(03139777379)',$pdf->getContent());
  // Main ledger page wala uploaded logo PDF mein bhi wahi image
  $logoPath=public_path('uploads/test-ledger-logo.jpg');
  @mkdir(dirname($logoPath),0777,true);
  file_put_contents($logoPath,base64_decode('/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////2wBDAf//////////////////////////////////////////////////////////////////////////////////////wAARCAABAAEDASIAAhEBAxEB/8QAFAABAAAAAAAAAAAAAAAAAAAACf/EABQQAQAAAAAAAAAAAAAAAAAAAAD/xAAUAQEAAAAAAAAAAAAAAAAAAAAA/8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAwDAQACEQMRAD8AvwH/2Q=='));
  \App\Models\Setting::set('company_logo','uploads/test-ledger-logo.jpg');
  $pdf2=$this->actingAs($admin)->get(route('customers.ledger.pdf',[$c,'month'=>'2026-12']));
  $this->assertStringContainsString('/Logo',$pdf2->getContent());
  $this->assertStringContainsString('DCTDecode',$pdf2->getContent());
  \App\Models\Setting::set('company_logo',''); @unlink($logoPath);
  $this->assertStringContainsString('Running Total',$pdf->getContent());
 }
 public function test_ledger_separate_link_top_small_buttons_live_search(): void {
  $admin=User::where('email','admin@sananbattery.local')->firstOrFail();
  $c=Customer::create(['name'=>'Ledger Link Customer','whatsapp'=>'03001234567','phone'=>'03001234567','opening_balance'=>0]);
  $this->actingAs($admin)->get(route('customer-ledger.index'))->assertOk()
   ->assertSee('CUSTOMER LEDGER')->assertSee('led-top',false)->assertSee('led-small',false)->assertSee('led-page',false)->assertSee('led-headers',false)->assertSee('led-side',false)->assertSee('led-toolbar',false)->assertSee('led-topgrid',false)->assertSee('led-brand',false)->assertSeeInOrder(['led-toolbar','led-brand','SANAN BATTERY TRADERS','CUSTOMER LEDGER'],false)->assertDontSee('led-wrap',false)->assertDontSee('led-left',false)
   ->assertSee('Download PDF')->assertDontSee('>Apply<',false)
   ->assertDontSee('<aside class="sb',false);
  $dash=$this->actingAs($admin)->get(route('dashboard'))->assertOk();
  $html=$dash->getContent();
  $this->assertSame(2,substr_count($html,route('customer-ledger.index')));
  $this->assertSame(2,substr_count($html,route('sales.create')));
  $this->assertSame(2,substr_count($html,route('warranties.index')));
  $this->assertLessThan(strpos($html,'Products &amp; Stock'),strpos($html,'Customer Ledger'));
 }
 public function test_logo_address_numbers_bank_settings_dynamic_everywhere(): void {
  $admin=User::where('email','admin@sananbattery.local')->firstOrFail();
  $c=Customer::create(['name'=>'Dynamic Customer','whatsapp'=>'03001112222','phone'=>'03001112222','opening_balance'=>0]);
  \App\Models\Setting::set('company_address','New Test Address, Peshawar');
  \App\Models\Setting::set('company_whatsapp','03009998888');
  \App\Models\Setting::set('company_phone','03007776666');
  \App\Models\Setting::set('bank_name','Test Bank');
  \App\Models\Setting::set('bank_iban','PK00 TEST 0000 1111');
  $this->actingAs($admin)->get(route('customers.show',$c))->assertOk()
   ->assertSee('New Test Address, Peshawar')->assertSee('03009998888')->assertSee('03007776666')
   ->assertSee('Test Bank IBAN: PK00 TEST 0000 1111')->assertDontSee('Irum Plaza');
  $pdf=$this->actingAs($admin)->get(route('customers.ledger.pdf',$c));
  $this->assertStringContainsString('New Test Address, Peshawar',$pdf->getContent());
  $this->assertStringContainsString('(03009998888)',$pdf->getContent());
  $this->assertStringContainsString('Test Bank IBAN: PK00 TEST 0000 1111',$pdf->getContent());
  $this->actingAs($admin)->get(route('settings.index'))->assertOk()->assertSee('Bank IBAN')->assertSee('PK00 TEST 0000 1111');
 }

 public function test_empty_settings_means_empty_everywhere_no_old_fallback(): void {
  $admin=User::where('email','admin@sananbattery.local')->firstOrFail();
  $c=Customer::create(['name'=>'Empty Settings Customer','whatsapp'=>'03005554444','phone'=>'03005554444','opening_balance'=>0]);
  // Settings mein sab khaali chhor diya — old address/numbers/bank kahin wapas na aye
  foreach(['company_address','company_whatsapp','company_phone','bank_name','bank_account_title','bank_iban'] as $k) \App\Models\Setting::set($k,'');
  $this->assertSame('',\App\Models\Setting::companyAddress());
  $this->assertSame('',\App\Models\Setting::companyWhatsapp());
  $this->assertSame('',\App\Models\Setting::bankIban());
  $this->actingAs($admin)->get(route('customers.show',$c))->assertOk()
   ->assertDontSee('Irum Plaza')->assertDontSee('03336268019')->assertDontSee('03139777379')
   ->assertDontSee('Meezan')->assertDontSee('MEZN')->assertDontSee('IBAN:');
  $pdf=$this->actingAs($admin)->get(route('customers.ledger.pdf',$c));
  $pdf->assertOk();
  foreach(['Irum Plaza','(03336268019)','(03139777379)','Meezan','MEZN','IBAN:','0.145 0.827 0.4 rg'] as $gone)
   $this->assertStringNotContainsString($gone,$pdf->getContent());
  $this->actingAs($admin)->get(route('home'))->assertOk()
   ->assertDontSee('Irum Plaza')->assertDontSee('03336268019')->assertDontSee('03139777379');
  $this->actingAs($admin)->get(route('settings.index'))->assertOk()->assertDontSee('Irum Plaza');
 }
}
