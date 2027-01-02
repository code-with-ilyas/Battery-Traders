<?php
namespace Tests\Feature;
use Tests\TestCase;
class PosCancelTest extends TestCase {
    public function test_pos_cancel_button_goes_to_dashboard(): void {
        $view = file_get_contents(resource_path('views/sales/form.blade.php'));
        // Cancel ab Dashboard ka link hai — click par Dashboard khulta hai
        $this->assertStringContainsString('<a href="{{ route(\'dashboard\') }}" id="posCancel" class="btn-cancel-red pos-cancel">', $view);
        $this->assertStringNotContainsString('posCancelSale', $view);
        $this->assertStringNotContainsString("route('sales.index')", $view);
    }
}
