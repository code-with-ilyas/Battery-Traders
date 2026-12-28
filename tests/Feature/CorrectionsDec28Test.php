<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CorrectionsDec28Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function admin(): User
    {
        return User::where('email', 'admin@sananbattery.local')->firstOrFail();
    }

    public function test_sku_label_simple_helper_text_and_roles_link_removed(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/products/create')->assertOk()
            ->assertSee('>SKU</label>', false)
            ->assertDontSee('khaali chorne par auto')
            ->assertDontSee('Optional');

        foreach (['/purchases/create', '/sales/create'] as $url) {
            $this->get($url)->assertOk()
                ->assertDontSee('Pehle supplier banayen')
                ->assertDontSee('Pehle product banayen');
        }

        $html = $this->get('/dashboard')->assertOk()->getContent();
        preg_match('/<nav class="sb-nav.*?<\/nav>/s', $html, $nav);
        $this->assertStringNotContainsString('Roles &amp; Permissions', $nav[0]);
        $this->assertStringNotContainsString('>Roles</a>', $html);
        // Roles page/route delete nahi hua, sirf link hata hai.
        $this->get('/roles')->assertOk();
    }

    public function test_users_list_has_no_add_or_action_buttons(): void
    {
        $html = $this->actingAs($this->admin())->get('/users')->assertOk()
            ->assertDontSee('Add User')
            ->assertSee('Staff Users')
            ->getContent();
        $this->assertStringNotContainsString('>Actions</th>', $html);
        $this->assertStringNotContainsString('aria-label="Edit User"', $html);
        $this->assertStringNotContainsString('aria-label="Delete User"', $html);
    }

    public function test_index_action_buttons_clear_visible_and_simple_show_page(): void
    {
        $admin = $this->admin();
        $html = $this->actingAs($admin)->get('/products')->assertOk()->getContent();
        // Action column sticky right + mazboot visible buttons, hide/clip nahi.
        $this->assertStringContainsString('td:has(.actions){position:sticky;right:0', $html);
        $this->assertStringContainsString('border:1.5px solid #94a3b8;background:#f1f5f9;color:#0f2a52;opacity:1;visibility:visible', $html);
        $this->assertStringContainsString('class="actions"', $html);

        $product = Product::create([
            'brand_id' => Brand::where('name', 'Pronix')->firstOrFail()->id,
            'category_id' => Category::where('name', 'Car Battery')->firstOrFail()->id,
            'name' => 'Pronix Show Test', 'type' => 'Car', 'sku' => 'SBT-SHOW-9',
            'purchase_price' => 10000, 'retail_price' => 12500, 'is_active' => 1, 'current_stock' => 5,
        ]);
        $this->get("/products/{$product->id}")->assertOk()
            ->assertSee('class="show-head show-card-head"', false)
            ->assertSee('detail-table', false)
            ->assertDontSee('h-40 w-full');
        $this->assertStringContainsString('.show-img{width:88px;height:88px', $html);
        $this->assertStringContainsString('.show-head{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;background:#fff', $html);
    }

    public function test_reports_and_expenses_scroll_allowed_professional(): void
    {
        $admin = $this->admin();
        foreach (['/reports', '/expenses'] as $url) {
            $html = $this->actingAs($admin)->get($url)->assertOk()->getContent();
            $this->assertStringContainsString('class="scroll-page"', $html, $url);
            $this->assertStringNotContainsString('class="index-page"', $html, $url);
            $this->assertStringContainsString('page-head', $html, $url);
            $this->assertStringContainsString('stat-card', $html, $url);
            $this->assertStringContainsString('table-card', $html, $url);
        }
        $this->get('/reports')->assertSee('Print A4')->assertSee('pill-row')->assertSee('Live search...');
        $this->get('/expenses')->assertSee('Total Expense')->assertSee('Entries')->assertSee('Add Expense')->assertSee('pill-row')->assertSee('Live search...');
    }
}
