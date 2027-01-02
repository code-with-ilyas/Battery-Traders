<?php
namespace Tests\Feature;
use Tests\TestCase;
class PosCancelTest extends TestCase {
    public function test_pos_cancel_button_clears_cart_and_resets_form(): void {
        $view = file_get_contents(resource_path('views/sales/form.blade.php'));
        // Cancel link nahi, button hai — click par page nahi badalta, cart saaf hota hai
        $this->assertStringContainsString('<button type="button" id="posCancel" class="btn-cancel-red pos-cancel">', $view);
        $this->assertStringNotContainsString("route('sales.index')", $view);
        $this->assertStringContainsString("document.getElementById('posCancel').addEventListener('click'", $view);
        $this->assertStringContainsString("rows.innerHTML='';n=0;", $view);
        $this->assertStringContainsString("customerSelect.value='';paidManual=false;", $view);
        $this->assertStringContainsString('calc();topCombo.focusField()});', $view);
    }
}
