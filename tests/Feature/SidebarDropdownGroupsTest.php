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

    public function test_sidebar_related_links_dropdown_groups_design2(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();
        $html = $this->actingAs($admin)->get('/dashboard')->assertOk()->getContent();

        preg_match('/<nav class="sb-nav.*?<\/nav>/s', $html, $nav);
        $this->assertNotEmpty($nav);

        // 6 dropdown groups, Design 2 Navy Group Card style.
        $this->assertSame(6, substr_count($nav[0], 'data-sb-group>'));
        $this->assertStringContainsString('.sb-group{background:rgba(255,255,255,.045)', $html);
        $this->assertStringContainsString('.sb-chip{', $html);
        foreach (['Products &amp; Stock', 'Suppliers &amp; Purchases', 'Customers &amp; Sales', 'Battery Services', 'Accounts', 'System'] as $group) {
            $this->assertStringContainsString($group, $nav[0]);
        }

        // Dashboard akela upar, 18 links groups ke andar (Roles link remove, Settings/My Profile sidebar me hain).
        $this->assertSame(18, substr_count($nav[0], 'class="nav-link'));
        $this->assertStringNotContainsString('Roles &amp; Permissions', $nav[0]);
        $this->assertStringContainsString('> My Profile</a>', $nav[0]);
        $this->assertStringContainsString('> Settings</a>', $nav[0]);
        // Top-right dropdown me dono links mojood hain.
        preg_match('/id="userDropdown".*?<\/header>/s', $html, $dd);
        $this->assertStringContainsString('> My Profile</a>', $dd[0]);
        $this->assertStringContainsString('> Settings</a>', $dd[0]);
        // Mobile menu me bhi Settings link wapas hai.
        $this->assertSame(1, substr_count($html, '>Settings</a>'));
        $this->assertLessThan(strpos($nav[0], 'Products &amp; Stock'), strpos($nav[0], 'Dashboard'));

        // Dashboard par koi group khula nahi; accordion JS mojood hai.
        $this->assertSame(0, substr_count($nav[0], 'sb-group open'));
        $this->assertStringContainsString('data-sb-group-btn', $html);
        $this->assertStringContainsString("querySelectorAll('[data-sb-group].open')", $html);

        // Scrollbar hidden lekin scroll on; sidebar footer card remove hai,
        // links mein thora space hai.
        $this->assertStringContainsString('.sb-nav{scrollbar-width:none', $html);
        $this->assertStringContainsString('overflow-y-auto', $nav[0]);
        preg_match('/<aside.*?<\/aside>/s', $html, $aside);
        $this->assertStringNotContainsString('sb-user', $aside[0]);
        $this->assertStringNotContainsString('sb-avatar', $html);
        $this->assertStringNotContainsString('Logout', $aside[0]);
        $this->assertStringContainsString('.sb-nav>*+*{margin-top:8px}', $html);
        $this->assertStringContainsString('padding:8.5px 12px;color:#fff', $html);
        $this->assertStringContainsString('.sb-group .nav-link{padding:7.5px 10px 7.5px 14px', $html);
        // Logout top-right dropdown aur mobile menu mein waisa hi hai.
        $this->assertStringContainsString('Logout', $dd[0]);

        // Mobile menu mein bhi wahi grouping.
        $this->assertSame(6, substr_count($html, '<details class="m-group" data-m-group>'));
    }

    public function test_top_logo_style3_white_card_and_top_right_style5_modern_card(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();
        $html = $this->actingAs($admin)->get('/dashboard')->assertOk()->getContent();

        // Top Logo Style 3 — White Brand Card: white card, naam wala text remove,
        // card size baaki text ke hisaab se compact, emerald subtitle.
        $this->assertStringContainsString('.sb-brand{margin:12px 14px 4px;display:flex;align-items:center;gap:10px;background:#fff;border-radius:16px;padding:10px 12px', $html);
        $this->assertStringContainsString('.sb-logo{width:44px;height:44px;flex:0 0 44px', $html);
        $this->assertStringNotContainsString('.sb-name{', $html);
        $this->assertStringContainsString('.sb-sub{color:#059669;font-weight:800;font-size:13px', $html);
        preg_match('/<aside.*?<\/aside>/s', $html, $aside);
        $this->assertStringNotContainsString('class="sb-name">Sanan Battery Traders</p>', $aside[0]);
        $this->assertStringContainsString('class="sb-sub">Battery Management System</p>', $aside[0]);
        $this->assertStringContainsString('class="sb-logo"', $aside[0]);

        // Top Right Style 5 — Modern Card: white card, navy square avatar, emerald circle chevron.
        $this->assertStringContainsString('.dd-btn{display:flex;align-items:center;gap:11px;background:#fff;border:1px solid #cbd5e1;border-radius:16px', $html);
        $this->assertStringContainsString('.dd-btn .dd-avatar{border-radius:12px;background:#041a33}', $html);
        $this->assertStringContainsString('.dd-chev-wrap{width:28px;height:28px;border-radius:9999px;background:#059669', $html);
        preg_match('/id="userDropdown".*?<\/header>/s', $html, $dd);
        $this->assertStringContainsString('class="dd-chev-wrap"', $dd[0]);
        $this->assertStringContainsString('Online', $dd[0]);
        foreach (['> My Profile</a>', '> Settings</a>', '> Homepage</a>', 'Logout'] as $link) {
            $this->assertStringContainsString($link, $dd[0]);
        }

        // Sidebar footer remove wala haal waisa hi hai.
        $this->assertStringNotContainsString('sb-user', $aside[0]);
        $this->assertStringNotContainsString('Logout', $aside[0]);
    }

    public function test_active_page_group_opens_automatically(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();
        $html = $this->actingAs($admin)->get('/products')->assertOk()->getContent();

        // Products page par sirf Products & Stock group khula hai.
        $this->assertSame(1, substr_count($html, 'sb-group open'));
        $openPos = strpos($html, 'sb-group open');
        $groupPos = strpos($html, 'Products &amp; Stock');
        $this->assertLessThan($groupPos, $openPos);
        $this->assertStringContainsString('aria-expanded="true"', $html);
    }
}
