<?php
namespace Tests\Feature;
use Tests\TestCase;
class DashboardNoDuplicateTest extends TestCase {
    public function test_dashboard_data_appears_once(): void {
        $view = file_get_contents(resource_path('views/dashboard.blade.php'));
        $this->assertSame(1, substr_count($view, 'Aaj Ka Hisaab'));
        $this->assertStringNotContainsString('Today Sale', $view);
        $this->assertStringNotContainsString('Today Net Cash', $view);
        $this->assertStringNotContainsString('Today Expense', $view);
        $this->assertStringNotContainsString('Stock &amp; Products', $view);
        $this->assertStringNotContainsString('Old Battery &amp; Warranty', $view);
        $this->assertSame(1, substr_count($view, 'Customer Receivable'));
        $this->assertSame(1, substr_count($view, 'Low Stock Alert'));
        $this->assertStringContainsString('Cash in Hand — 7 Days', $view);
        $this->assertStringContainsString('Stock by Type', $view);
    }
}
