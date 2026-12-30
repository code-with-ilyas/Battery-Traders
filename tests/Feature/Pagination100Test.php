<?php
namespace Tests\Feature;
use App\Models\Brand;
use App\Models\Expense;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class Pagination100Test extends TestCase
{
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(DatabaseSeeder::class); }
 private function admin(): User { return User::where('email','admin@sananbattery.local')->firstOrFail(); }

 public function test_index_lists_show_100_per_page_and_serial_continues_101(): void
 {
  // Seeder ke brands ke ilawa 105 aur, taake page 2 lazmi bane.
  for ($i = 1; $i <= 105; $i++) {
   Brand::create(['name' => sprintf('PageBrand-%03d', $i), 'is_active' => true]);
  }
  $this->actingAs($this->admin())->get('/brands')
   ->assertOk()->assertViewHas('items', fn ($items) => $items->perPage() === 100 && $items->count() === 100);
  // Page 2 par serial 101 se continue hota hai, 1 se reset nahi hota.
  $this->get('/brands?page=2')->assertOk()->assertSee('>101<', false);
 }

 public function test_cash_book_entries_paginate_100_with_running_balance(): void
 {
  for ($i = 1; $i <= 105; $i++) {
   Expense::create([
    'category' => 'Transport', 'title' => 'CashPage-'.$i,
    'expense_date' => now()->toDateString(), 'amount' => 100,
    'payment_method' => 'Cash',
   ]);
  }
  $this->actingAs($this->admin())->get('/cash-book')
   ->assertOk()->assertViewHas('entries', fn ($entries) => $entries->perPage() === 100 && $entries->count() === 100);
  // Page 2: serial 101 aur running balance -10,500 tak continue.
  $this->get('/cash-book?page=2')->assertOk()
   ->assertSee('>101<', false)->assertSee('-10,500');
 }
}
