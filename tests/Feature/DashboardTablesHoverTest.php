<?php
namespace Tests\Feature;
use Tests\TestCase;
class DashboardTablesHoverTest extends TestCase {
    public function test_dashboard_tables_and_chart_hover(): void {
        $view = file_get_contents(resource_path('views/dashboard.blade.php'));
        $this->assertStringContainsString('dash-table', $view);
        $this->assertStringContainsString('S.No', $view);
        $this->assertStringContainsString('Payment / Cash: Rs', $view);
        $this->assertStringContainsString('Stock: {{ number_format($seg', $view);
        $this->assertSame(1, substr_count($view, 'Customer Receivable'));
    }
}
