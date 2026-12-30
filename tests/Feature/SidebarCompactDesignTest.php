<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarCompactDesignTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_revised_sidebar_hidden_scrollbar_admin_card(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();
        $html = $this->actingAs($admin)->get('/dashboard')->assertOk()->getContent();

        // Revised sidebar: navy text, emerald 20px icons, white/mint background.
        $this->assertStringContainsString('.sb{background:#f7fbf8', $html);
        $this->assertStringContainsString('.sb .nav-link svg{width:20px;height:20px', $html);

        // Scrollbar ka nishan hidden, scroll phir bhi chalega (overflow-y-auto).
        $this->assertStringContainsString('.sb-nav{scrollbar-width:none', $html);
        $this->assertStringContainsString('.sb-nav::-webkit-scrollbar{display:none}', $html);
        $this->assertStringContainsString('class="sb-nav flex-1 space-y-1 overflow-y-auto', $html);

        // Neeche picture wala Admin card hai, purana footer card nahi.
        $this->assertStringNotContainsString('sb-user', $html);
        $this->assertStringNotContainsString('sb-avatar', $html);
        $this->assertStringContainsString('.sb-nav>*+*{margin-top:5px}', $html);
        $this->assertStringContainsString('.sb-group-label{', $html);
        $this->assertStringContainsString('sb-admin', $html);
        preg_match('/<aside.*?<\/aside>/s', $html, $aside);
        $this->assertNotEmpty($aside);
        $this->assertStringNotContainsString('Logout', $aside[0]);

        // Logout top-right profile dropdown me hai.
        preg_match('/id="userDropdown".*?<\/header>/s', $html, $dd);
        $this->assertStringContainsString('Logout', $dd[0]);

        // 20 links sidebar me hain (5 direct + 15 chip), Homepage/Roles nahi.
        preg_match('/<nav class="sb-nav.*?<\/nav>/s', $html, $nav);
        $this->assertSame(20, substr_count($nav[0], 'class="nav-link'));
        foreach (['Dashboard', 'Products', 'Stock', 'Customer Ledger', 'Backup', 'Suppliers', 'Purchases', 'Customers', 'POS Sale', 'Sales', 'Old Battery Exchange', 'Warranty', 'Expenses', 'Cash Book', 'Reports', 'Brands', 'Categories', 'Users', 'My Profile', 'Settings'] as $label) {
            $this->assertStringContainsString($label, $nav[0]);
        }
        $this->assertStringNotContainsString('Homepage', $nav[0]);
        $this->assertStringNotContainsString('Roles &amp; Permissions', $nav[0]);
        $this->assertStringContainsString('> My Profile</a>', $nav[0]);
        $this->assertStringContainsString('> Settings</a>', $nav[0]);
    }
}
