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

    public function test_sidebar_design3_blue_green_category_wise_without_dropdown(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();
        $html = $this->actingAs($admin)->get('/dashboard')->assertOk()->getContent();

        preg_match('/<nav class="sb-nav.*?<\/nav>/s', $html, $nav);
        $this->assertNotEmpty($nav);

        // Design 3 Blue Green Gradient Glass: 7 category cards, dropdown bilkul nahi.
        $this->assertSame(7, substr_count($nav[0], 'class="sb-cat"'));
        $this->assertStringContainsString('background:linear-gradient(180deg,#063a75 0%,#0b4f6c 34%,#0e6b63 68%,#07805c 100%)', $html);
        $this->assertStringContainsString('.sb-cat{background:rgba(255,255,255,.10)', $html);
        $this->assertStringContainsString('.sb-letter{', $html);
        $this->assertStringContainsString('.sb .nav-link.active{background:#fff;color:#0b2a4a', $html);
        $this->assertStringNotContainsString('data-sb-group', $html);
        $this->assertStringNotContainsString('sb-group-btn', $html);
        foreach (['Main', 'Products &amp; Stock', 'Suppliers &amp; Purchases', 'Customers &amp; Sales', 'Battery Services', 'Accounts', 'System'] as $group) {
            $this->assertStringContainsString($group, $nav[0]);
        }

        // Links wahi tarteeb mein, Logout System category ke aakhir mein.
        $this->assertSame(19, substr_count($nav[0], 'class="nav-link'));
        $this->assertStringNotContainsString('Roles &amp; Permissions', $nav[0]);
        $this->assertStringContainsString('> My Profile</a>', $nav[0]);
        $this->assertStringContainsString('> Settings</a>', $nav[0]);
        $this->assertStringContainsString('> Logout</button>', $nav[0]);
        preg_match('/id="userDropdown".*?<\/header>/s', $html, $dd);
        $this->assertStringContainsString('> My Profile</a>', $dd[0]);
        $this->assertStringContainsString('> Settings</a>', $dd[0]);
        $this->assertSame(1, substr_count($html, '>Settings</a>'));
        $this->assertLessThan(strpos($nav[0], 'Products &amp; Stock'), strpos($nav[0], 'Dashboard'));

        // Scrollbar line hide, scroll phir bhi chalega; footer card nahi hai.
        $this->assertStringContainsString('.sb-nav{scrollbar-width:none', $html);
        $this->assertStringContainsString('.sb-nav::-webkit-scrollbar{display:none}', $html);
        $this->assertStringContainsString('overflow-y-auto', $nav[0]);
        preg_match('/<aside.*?<\/aside>/s', $html, $aside);
        $this->assertStringNotContainsString('sb-user', $aside[0]);
        $this->assertStringNotContainsString('sb-avatar', $html);
        $this->assertStringContainsString('.sb-nav>*+*{margin-top:10px}', $html);
        $this->assertStringContainsString('Logout', $dd[0]);

        // Mobile menu mein bhi dropdown nahi, links direct hain.
        $this->assertSame(0, substr_count($html, '<details class="m-group" data-m-group>'));
    }

    public function test_sidebar_design3_brand_and_top_right_style5_modern_card(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();
        $html = $this->actingAs($admin)->get('/dashboard')->assertOk()->getContent();

        // Design 3 brand: circle logo, white naam, green subtitle (Settings se dynamic).
        $this->assertStringContainsString('.sb-brand{margin:16px 16px 8px;display:flex;align-items:center;gap:11px', $html);
        $this->assertStringContainsString('.sb-logo{width:48px;height:48px;flex:0 0 48px', $html);
        $this->assertStringContainsString('.sb-name{color:#fff;font-weight:800;font-size:17px', $html);
        $this->assertStringContainsString('.sb-sub{color:#34d399;font-weight:800;font-size:13px', $html);
        preg_match('/<aside.*?<\/aside>/s', $html, $aside);
        $this->assertStringContainsString('class="sb-sub">Battery Management System</p>', $aside[0]);
        $this->assertStringContainsString('class="sb-logo"', $aside[0]);

        // Top Right Style 5 — Modern Card waisa hi hai.
        $this->assertStringContainsString('.dd-btn{display:flex;align-items:center;gap:11px;background:#fff;border:1px solid #cbd5e1;border-radius:16px', $html);
        $this->assertStringContainsString('.dd-btn .dd-avatar{border-radius:12px;background:#041a33}', $html);
        $this->assertStringContainsString('.dd-chev-wrap{width:28px;height:28px;border-radius:9999px;background:#059669', $html);
        preg_match('/id="userDropdown".*?<\/header>/s', $html, $dd);
        $this->assertStringContainsString('class="dd-chev-wrap"', $dd[0]);
        $this->assertStringContainsString('Offline', $dd[0]);
        foreach (['> My Profile</a>', '> Settings</a>', '> Homepage</a>', 'Logout'] as $link) {
            $this->assertStringContainsString($link, $dd[0]);
        }

        $this->assertStringNotContainsString('sb-user', $aside[0]);
    }

    public function test_active_page_link_is_white_pill(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();
        $html = $this->actingAs($admin)->get('/products')->assertOk()->getContent();

        // Products page par Products link white pill active hai, dropdown koi nahi.
        $this->assertStringContainsString('class="nav-link active"><span class="sb-letter">P</span> Products</a>', $html);
        $this->assertStringNotContainsString('data-sb-group', $html);
    }
}
