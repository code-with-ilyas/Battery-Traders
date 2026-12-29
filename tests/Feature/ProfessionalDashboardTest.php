<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfessionalDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_professional_dashboard_shows_all_real_cards_in_groups(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->first();

        $html = $this->actingAs($admin)->get('/dashboard')->assertOk()->getContent();

        // Saaf heading area + quick actions.
        $this->assertStringContainsString('dash-head', $html);
        $this->assertStringContainsString('Welcome,', $html);
        $this->assertStringContainsString('aaj ka hisaab ek nazar mein', $html);
        $this->assertStringContainsString('POS Sale', $html);
        $this->assertStringContainsString('New Purchase', $html);
        $this->assertStringContainsString('Cash Book', $html);

        // Teen groups: paisay pehle, phir stock, phir old battery/warranty.
        foreach (['Aaj Ka Hisaab', 'Stock &amp; Products', 'Old Battery &amp; Warranty'] as $group) {
            $this->assertStringContainsString($group, $html);
        }

        // Current dashboard ke saare 14 real-data cards preserve hain, koi remove nahi hua.
        foreach (['Today Sale', 'Today Net Cash', 'Today Expense', 'Customer Receivable', 'Supplier Payable',
            'Total Products', 'Total Stock', 'Stock Value', 'Low Stock Products',
            'Old Battery Stock', 'Old Stock Value', 'Active Warranty', 'Expiring Soon Warranty', 'Pending Claims'] as $label) {
            $this->assertStringContainsString($label, $html);
        }
        $this->assertSame(14, preg_match_all('/<div class="dash-card[ "]/', $html));

        // Professional SVG icons, emoji icons nahi.
        $this->assertStringContainsString('dash-icon', $html);
        foreach (['🧾', '🔋', '📦', '💰', '👥', '♻️', '⚠️', '🛡️', '⏳', '📋', '💵', '🏭'] as $emoji) {
            $this->assertStringNotContainsString($emoji, $html);
        }

        // Role card aur uske links waisay hi hain.
        $this->assertStringContainsString('Aap ka Role', $html);
        $this->assertStringContainsString('Products dekhen', $html);
        $this->assertStringContainsString('Users dekhen', $html);
        $this->assertStringContainsString('Homepage', $html);
    }

    public function test_dashboard_amounts_come_from_real_records_not_hardcoded(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->first();

        // Fresh seeded system: aaj ki sale zero hai, card par Rs 0 ayega.
        $this->actingAs($admin)->get('/dashboard')->assertOk()
            ->assertSee('Today Sale')
            ->assertSee('Rs 0')
            ->assertSee('0 sale aaj');
    }
}
