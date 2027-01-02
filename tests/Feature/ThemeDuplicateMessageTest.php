<?php
namespace Tests\Feature;
use Tests\TestCase;
class ThemeDuplicateMessageTest extends TestCase {
    public function test_backup_success_message_shows_once_from_layout_only(): void {
        $layout = file_get_contents(resource_path('views/layouts/app.blade.php'));
        $backup = file_get_contents(resource_path('views/backup/index.blade.php'));
        $this->assertSame(1, substr_count($layout, "session('success')"));
        $this->assertStringNotContainsString("session('success')", $backup);
    }
    public function test_sidebar_blue_green_theme_applies_whole_software(): void {
        $layout = file_get_contents(resource_path('views/layouts/app.blade.php'));
        $css = file_get_contents(resource_path('css/app.css'));
        foreach (['--sb-grad','#063a75','#0b4f6c','#0e6b63','#07805c','.btn-primary','.scroll-page .page-head','thead th'] as $s) {
            $this->assertStringContainsString($s, $layout);
        }
        $this->assertStringContainsString('linear-gradient(90deg,#063a75', $css);
    }
}
