<?php
namespace Tests\Feature;
use Tests\TestCase;
class PosCartSnoTest extends TestCase {
    public function test_pos_cart_has_sno_first_column_and_renumbers(): void {
        $view = file_get_contents(resource_path('views/sales/form.blade.php'));
        $this->assertStringContainsString('<th class="th w-12">S.No</th><th class="th w-16">Image</th>', $view);
        $this->assertStringContainsString('<td class="td sno font-extrabold">1</td>', $view);
        // Add/remove par calc() numbering dobara 1,2,3 tartib mein karta hai
        $this->assertStringContainsString("forEach((r,i)=>{r.querySelector('.sno').textContent=i+1;", $view);
        $this->assertStringContainsString("r.querySelector('.remove').addEventListener('click',()=>{r.remove();calc()});", $view);
    }
}
