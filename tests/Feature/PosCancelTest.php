<?php
namespace Tests\Feature;
use Tests\TestCase;
class PosCancelTest extends TestCase {
    public function test_pos_cancel_button_clears_cart_and_resets_form(): void {
        $view = file_get_contents(resource_path('views/sales/form.blade.php'));
        // Cancel link nahi, button hai — click par page nahi badalta, cart saaf hota hai
        $this->assertStringContainsString('<button type="button" id="posCancel" onclick="return posCancelSale(event)" class="btn-cancel-red pos-cancel">', $view);
        $this->assertStringNotContainsString("route('sales.index')", $view);
        $this->assertStringContainsString('window.posCancelSale=function(e)', $view);
        $this->assertStringContainsString("if(rows)rows.innerHTML='';", $view);
        $this->assertStringContainsString("window.__posResetPaid=()=>{paidManual=false;n=0};", $view);
    }
    public function test_pos_cancel_works_even_if_main_script_fails(): void {
        $view = file_get_contents(resource_path('views/sales/form.blade.php'));
        // Cancel handler main script se pehle register hota hai (inline onclick + alag script)
        $this->assertLessThan(strpos($view, 'const PRODUCTS='), strpos($view, 'window.posCancelSale=function(e)'));
        $this->assertStringContainsString('onclick="return posCancelSale(event)"', $view);
    }
}
