<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchableDropdownsInventoryAlignTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_every_dropdown_gets_search_and_current_stock_fields_align(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();

        // Inventory: Current Stock search + filter + Stock Update product/type dropdowns
        $this->actingAs($admin)->get('/inventory')
            ->assertOk()
            ->assertSee('Current Stock')
            ->assertSee('Product, brand, category search...')
            ->assertSee('Sab Products')
            ->assertSee('Product select karen')
            // Global searchable-dropdown enhancer (layout): har select mein search
            ->assertSee('search-select', false)
            ->assertSee('ss-input', false)
            // Dropdown sirf select: field readonly, search list ke andar
            ->assertSee('input.readOnly=true', false)
            ->assertSee('ss-search', false)
            ->assertSee('Search karen...', false)
            ->assertSee('MutationObserver', false)
            // Dropdown list table/card ke neeche hide nahi: body par fixed portal, sab ke upar
            ->assertSee('.ss-list{position:fixed;z-index:9999', false)
            ->assertSee('document.body.appendChild(list)', false)
            ->assertSee('function place()', false)
            // Current Stock alignment: search field + products filter ek line, barabar height
            ->assertSee('inv-search .search-select', false)
            ->assertSee('height:42px', false)
            ->assertSee('inv-form .search-select .ss-input', false)
            ->assertSee('height:44px', false)
            // Topbar profile: Online text nahi, sirf Offline
            ->assertSee('Offline')
            ->assertDontSee('●</span> Online', false);

        // Doosri software pages par bhi wahi enhancer: Product form Brand/Category/Type dropdowns
        $this->actingAs($admin)->get('/products/create')
            ->assertOk()
            ->assertSee('Brand select karen')
            ->assertSee('Category select karen')
            ->assertSee('search-select', false)
            ->assertSee('input.readOnly=true', false)
            ->assertSee('ss-search', false);

        // POS product dropdown bhi sirf select: field readonly, search list ke andar
        $this->actingAs($admin)->get('/sales/create')
            ->assertOk()
            ->assertSee('Product select karen')
            ->assertSee('readonly', false)
            ->assertSee('product-list-search', false);
    }
}
