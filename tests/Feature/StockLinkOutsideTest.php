<?php
namespace Tests\Feature;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class StockLinkOutsideTest extends TestCase
{
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(DatabaseSeeder::class); }

 public function test_stock_link_is_direct_outside_dropdown_without_duplicate(): void
 {
  $admin = User::where('email','admin@sananbattery.local')->firstOrFail();
  $html = $this->actingAs($admin)->get('/dashboard')->assertOk()->getContent();
  // Desktop + mobile direct Stock link, dropdown ke andar duplicate nahi.
  // Layout mein sirf 2 Stock links (desktop + mobile); dashboard card alag hai.
  $this->assertSame(1, substr_count($html, '> Stock<span'));
  $this->assertSame(1, substr_count($html, '>Stock</a>'));
  $this->assertStringContainsString('> Stock<span', $html);
  $this->assertStringContainsString('>Stock</a>', $html);
  // Direct links ki tartib: Warranty ke baad Stock, phir Products & Stock group.
  $this->assertLessThan(strpos($html, 'Products &amp; Stock'), strpos($html, '> Stock<span'));
 }
}
