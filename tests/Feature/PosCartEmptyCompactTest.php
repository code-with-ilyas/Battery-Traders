<?php
namespace Tests\Feature;
use Tests\TestCase;
class PosCartEmptyCompactTest extends TestCase {
    public function test_pos_cart_starts_empty_and_page_is_compact(): void {
        $view = file_get_contents(resource_path('views/sales/form.blade.php'));
        // Cart shuru mein empty: dummy row / empty-area text nahi, product upar se add hota hai
        $this->assertStringNotContainsString('Cart area', $view);
        $this->assertStringNotContainsString('posCartEmpty', $view);
        $this->assertStringContainsString('let r=addRow(false);', $view);
        $this->assertStringNotContainsString("addRow(false);\n/* Page open", $view);
        // Compact page
        $this->assertStringContainsString('.pos-3cards{gap:10px}', $view);
        $this->assertStringContainsString('.pos-3cards .pos-cart .td{padding:3px 10px}', $view);
    }
}
