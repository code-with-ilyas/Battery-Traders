<?php
namespace Tests\Feature;
use Tests\TestCase;
class DashboardDesignBTest extends TestCase {
    public function test_dashboard_design_b_hero_and_charts_exist(): void {
        $view = file_get_contents(resource_path('views/dashboard.blade.php'));
        $this->assertStringContainsString('Aaj Ka Hisaab', $view);
        $this->assertStringContainsString('Cash Mila', $view);
        $this->assertStringContainsString('Baqaya Bana', $view);
        $this->assertStringContainsString('Cash in Hand — 7 Days', $view);
        $this->assertStringContainsString('Stock by Type', $view);
        $this->assertStringContainsString('Recent Sales + Warranty', $view);
        $controller = file_get_contents(app_path('Http/Controllers/DashboardController.php'));
        $this->assertStringContainsString('cashTrend', $controller);
        $this->assertStringContainsString('stockByType', $controller);
    }
}
