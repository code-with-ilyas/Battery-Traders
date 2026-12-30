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

    public function test_sidebar_design1_compact_footer_hidden_scrollbar(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();
        $html = $this->actingAs($admin)->get('/dashboard')->assertOk()->getContent();

        // Compact links: 13px bold white text, 17px icons, kam padding.
        $this->assertStringContainsString('padding:8.5px 12px;color:#fff;font-weight:800;font-size:13px', $html);
        $this->assertStringContainsString('.sb .nav-link svg{width:17px;height:17px', $html);

        // Scrollbar ka nishan hidden, scroll phir bhi chalega (overflow-y-auto).
        $this->assertStringContainsString('.sb-nav{scrollbar-width:none', $html);
        $this->assertStringContainsString('.sb-nav::-webkit-scrollbar{display:none}', $html);
        $this->assertStringContainsString('class="sb-nav flex-1 space-y-1 overflow-y-auto', $html);

        // Sidebar footer / bottom user card remove hai; links mein thora space hai.
        $this->assertStringNotContainsString('sb-user', $html);
        $this->assertStringNotContainsString('sb-avatar', $html);
        $this->assertStringContainsString('.sb-nav>*+*{margin-top:8px}', $html);
        $this->assertStringContainsString('.sb-group-btn{', $html);
        $this->assertStringContainsString('padding:9px 10px;color:#fff', $html);
        preg_match('/<aside.*?<\/aside>/s', $html, $aside);
        $this->assertNotEmpty($aside);
        $this->assertStringNotContainsString('Logout', $aside[0]);

        // Logout top-right profile dropdown me hai.
        preg_match('/id="userDropdown".*?<\/header>/s', $html, $dd);
        $this->assertStringContainsString('Logout', $dd[0]);

        // 18 links sidebar me hain, Homepage/Roles nahi, Settings/My Profile hain.
        preg_match('/<nav class="sb-nav.*?<\/nav>/s', $html, $nav);
        $this->assertSame(18, substr_count($nav[0], 'class="nav-link'));
        foreach (['Dashboard', 'Products', 'Inventory', 'Suppliers', 'Purchases', 'Customers', 'POS Sale', 'Sales', 'Old Battery Exchange', 'Warranty', 'Expenses', 'Cash Book', 'Reports', 'Brands', 'Categories', 'Users', 'My Profile', 'Settings'] as $label) {
            $this->assertStringContainsString($label, $nav[0]);
        }
        $this->assertStringNotContainsString('Homepage', $nav[0]);
        $this->assertStringNotContainsString('Roles &amp; Permissions', $nav[0]);
        $this->assertStringContainsString('> My Profile</a>', $nav[0]);
        $this->assertStringContainsString('> Settings</a>', $nav[0]);
    }
}
