<?php
namespace Tests\Feature;
use Tests\TestCase;
class SidebarStayTest extends TestCase {
    public function test_sidebar_scroll_position_is_remembered(): void {
        $layout = file_get_contents(resource_path('views/layouts/app.blade.php'));
        $this->assertStringContainsString('sanan-sidebar-scroll', $layout);
        $this->assertStringContainsString('sessionStorage.getItem', $layout);
        $this->assertStringContainsString('sessionStorage.setItem', $layout);
        $this->assertStringContainsString("querySelector('.nav-link.active')", $layout);
    }
}
