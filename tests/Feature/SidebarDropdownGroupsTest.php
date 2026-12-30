<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarDropdownGroupsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_revised_sidebar_design4_links_design5_color(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();
        $html = $this->actingAs($admin)->get('/dashboard')->assertOk()->getContent();

        preg_match('/<aside.*?<\/aside>/s', $html, $aside);
        $this->assertNotEmpty($aside);
        preg_match('/<nav class="sb-nav.*?<\/nav>/s', $html, $nav);
        $this->assertNotEmpty($nav);

        // Design 5 color style: mint/white sidebar, navy wave header, emerald accents.
        $this->assertStringContainsString('.sb{background:#f7fbf8', $html);
        $this->assertStringContainsString('linear-gradient(160deg,#041a33,#062a45)', $html);
        $this->assertStringContainsString('Roz ka kaam, ek tap par', $aside[0]);
        $this->assertStringContainsString('sb-offline', $aside[0]);
        $this->assertStringContainsString('Offline', $aside[0]);
        $this->assertStringNotContainsString('MAIN MENU', $aside[0]);

        // Design 4 links/layout: battery charge meter + vertical direct links.
        $this->assertStringContainsString('sb-charge-meter', $aside[0]);
        $this->assertStringContainsString('Shop charge · full power', $aside[0]);
        $direct = ['Dashboard', 'POS Sale', 'Customer Ledger', 'Warranty', 'Stock'];
        $pos = -1;
        foreach ($direct as $label) {
            $next = strpos($nav[0], $label);
            $this->assertNotFalse($next, $label);
            $this->assertGreaterThan($pos, $next, $label.' tartib');
            $pos = $next;
        }
        // Dashboard active emerald gradient + battery cells.
        $this->assertStringContainsString('nav-link active', $nav[0]);
        $this->assertStringContainsString('sb-cells', $nav[0]);

        // Circuit-node groups, chip links, saare current links/permissions.
        $this->assertSame(6, substr_count($nav[0], 'sb-group-label'));
        foreach (['Products &amp; Stock', 'Suppliers &amp; Purchases', 'Customers &amp; Sales', 'Battery Services', 'Accounts', 'System'] as $group) {
            $this->assertStringContainsString($group, $nav[0]);
        }
        $this->assertSame(15, substr_count($nav[0], 'sb-chip-link'));
        $this->assertSame(20, substr_count($nav[0], 'class="nav-link'));
        foreach (['Products', 'Brands', 'Categories', 'Suppliers', 'Purchases', 'Customers', 'Sales', 'Old Battery Exchange', 'Expenses', 'Cash Book', 'Reports', 'Users', 'My Profile', 'Settings', 'Backup'] as $label) {
            $this->assertStringContainsString($label, $nav[0]);
        }
        $this->assertStringNotContainsString('Roles &amp; Permissions', $nav[0]);
        $this->assertStringNotContainsString('data-sb-group-btn', $html);

        // Neeche picture wala Admin card, Logout sidebar mein nahi.
        $this->assertStringContainsString('sb-admin', $aside[0]);
        $this->assertStringContainsString('Super Admin · Offline', $aside[0]);
        $this->assertStringNotContainsString('Logout', $aside[0]);

        // Scrollbar hidden lekin scroll on.
        $this->assertStringContainsString('.sb-nav{scrollbar-width:none', $html);
        $this->assertStringContainsString('overflow-y-auto', $nav[0]);

        // Mobile menu mein bhi wahi links/groups.
        $this->assertSame(6, substr_count($html, '<details class="m-group" data-m-group>'));
        $this->assertStringContainsString('m-nav', $html);
    }

    public function test_sidebar_logo_dynamic_and_top_right_style5(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();
        $html = $this->actingAs($admin)->get('/dashboard')->assertOk()->getContent();

        preg_match('/<aside.*?<\/aside>/s', $html, $aside);
        $this->assertStringContainsString('class="sb-logo"', $aside[0]);
        $this->assertStringContainsString('class="sb-name">Sanan Battery Traders</p>', $aside[0]);

        // Top Right Style 5 waisa hi, Offline text extra nahi.
        $this->assertStringContainsString('.dd-btn{display:flex;align-items:center;gap:11px;background:#fff;border:1px solid #cbd5e1;border-radius:16px', $html);
        preg_match('/id="userDropdown".*?<\/header>/s', $html, $dd);
        $this->assertStringContainsString('Offline', $dd[0]);
        foreach (['> My Profile</a>', '> Settings</a>', '> Homepage</a>', 'Logout'] as $link) {
            $this->assertStringContainsString($link, $dd[0]);
        }
    }
}
