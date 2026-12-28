<?php
namespace Tests\Feature;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class CashBookDesign7WhatsappTest extends TestCase
{
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(DatabaseSeeder::class); }
 private function admin(): User { return User::where('email','admin@sananbattery.local')->firstOrFail(); }

 public function test_cash_book_design7_floating_rounded_scroll_and_periods(): void
 {
  $admin=$this->admin();
  Expense::create(['category'=>'Electricity','title'=>'Bijli bill','expense_date'=>now()->toDateString(),'amount'=>8500,'payment_method'=>'Cash']);
  Expense::create(['category'=>'Rent','title'=>'Purana rent','expense_date'=>now()->subDays(40)->toDateString(),'amount'=>30000,'payment_method'=>'Cash']);
  // Design 7: floating rounded scroll page, pills, Print A4, Balance column
  $this->actingAs($admin)->get('/cash-book')->assertOk()
   ->assertSee('scroll-page cashbook-page',false)->assertSee('Print A4')
   ->assertSee('Today')->assertSee('Yesterday')->assertSee('This Week')->assertSee('This Month')
   ->assertSee('Receivable / Payable')->assertSee('Balance')->assertSee('Bijli bill')
   ->assertDontSee('Purana rent')->assertDontSee('index-page',false);
  // This Month mein is month ki entry, 40 din purani nahi
  $this->get('/cash-book?period=month')->assertOk()->assertSee('Bijli bill')->assertDontSee('Purana rent');
  $this->get('/cash-book?period=yesterday')->assertOk()->assertSee('koi cash entry nahi');
 }

 public function test_customer_ledger_whatsapp_button_with_baqaya(): void
 {
  $admin=$this->admin();
  $c=Customer::create(['name'=>'Ahmed Khan','phone'=>'03001234567','whatsapp'=>'0300-1234567','opening_balance'=>15000,'is_active'=>true]);
  $url=$c->whatsappLedgerUrl();
  $this->assertStringStartsWith('https://wa.me/923001234567?text=',$url);
  $this->assertStringContainsString(rawurlencode('Baqaya (Udhar): Rs 15,000'),$url);
  // Ledger (show) page + customers index dono par WhatsApp button
  $this->actingAs($admin)->get("/customers/{$c->id}")->assertOk()
   ->assertSee('WhatsApp Hisaab')->assertSee('https://wa.me/923001234567',false);
  $this->get('/customers')->assertOk()->assertSee('https://wa.me/923001234567',false);
  // Number na ho to button nahi
  $c2=Customer::create(['name'=>'No Number','opening_balance'=>5000,'is_active'=>true]);
  $this->assertNull($c2->whatsappLedgerUrl());
  $this->get("/customers/{$c2->id}")->assertOk()->assertDontSee('WhatsApp Hisaab');
 }
}
