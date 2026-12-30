<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PhaseOneTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_homepage_shows_company_and_login(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('SANAN BATTERY TRADERS')
            ->assertSee('Old Battery Exchange')
            ->assertSee('Login');
    }

    public function test_homepage_shows_all_battery_types_with_real_photos(): void
    {
        $response = $this->get('/')->assertOk();

        foreach (['Pronix Car Battery', 'UPS / Inverter Battery', 'Solar Battery', 'Motorcycle Battery',
            'Truck / Commercial Battery', 'Generator Battery', 'Dry / Maintenance Free', 'Lithium Battery'] as $type) {
            $response->assertSee($type);
        }

        // Main battery name is just Pronix on the homepage.
        $this->assertStringContainsString('Pronix car battery', $response->getContent());
        $this->assertStringNotContainsString('Osaka', $response->getContent());

        // Hero photo + 8 type photos, all embedded real product photos.
        $this->assertSame(9, substr_count($response->getContent(), 'data:image/jpeg;base64,'));
        $this->assertCount(8, \App\Support\BatteryPhotos::PHOTOS);
    }

    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_super_admin_can_login_and_see_dashboard(): void
    {
        $this->post('/login', [
            'email' => 'admin@sananbattery.local',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->get('/dashboard')->assertOk()->assertSee('Super Admin')
            ->assertSee('images/logo-circle.svg?v=design10', false)
            ->assertSee('images/favicon.svg?v=circle', false)
            ->assertSee('Battery Management')
            ->assertSee('Offline')
            ->assertDontSee('MAIN MENU');
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->post('/login', [
            'email' => 'admin@sananbattery.local',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->create(['is_active' => false]);
        $user->assignRole('Salesman');

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_all_five_roles_exist_with_permissions(): void
    {
        foreach (['Super Admin', 'Manager', 'Salesman', 'Accountant', 'Storekeeper'] as $role) {
            $this->assertTrue(Role::where('name', $role)->exists(), $role);
        }
        $this->assertTrue(Role::findByName('Salesman')->hasPermissionTo('sales.create'));
        $this->assertFalse(Role::findByName('Salesman')->hasPermissionTo('users.delete'));
        $this->assertTrue(Role::findByName('Storekeeper')->hasPermissionTo('inventory.adjust'));
        $this->assertFalse(Role::findByName('Storekeeper')->hasPermissionTo('accounting.view'));
    }

    public function test_salesman_cannot_open_users_page(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Salesman');

        $this->actingAs($user)->get('/users')->assertForbidden();
        $this->actingAs($user)->get('/dashboard')->assertOk();
    }

    public function test_super_admin_can_create_user_with_role(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->first();

        $this->actingAs($admin)->post('/users', [
            'name' => 'Ali Salesman',
            'email' => 'ali@sananbattery.local',
            'phone' => '0300-0000000',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'role' => 'Salesman',
            'is_active' => 1,
        ])->assertRedirect('/users');

        $this->assertTrue(User::where('email', 'ali@sananbattery.local')->first()->hasRole('Salesman'));
    }

    public function test_registration_is_closed(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_seeder_is_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->assertSame(1, User::where('email', 'admin@sananbattery.local')->count());
        $this->assertSame(5, Role::count());
    }

    public function test_login_page_is_pro_with_logo_battery_image_one_home_icon_and_no_login_detail(): void
    {
        $html = $this->get('/login')->assertOk()->getContent();

        $this->assertStringContainsString('images/logo.svg?v=design10', $html);
        // Favicon is the Design 10 circle badge.
        $this->assertStringContainsString('images/favicon.svg?v=circle', $html);
        foreach (['logo.svg', 'logo-circle.svg', 'favicon.svg'] as $file) {
            $svg = file_get_contents(public_path('images/'.$file));
            $this->assertStringContainsString('Design 10', $svg);
            $this->assertStringContainsString('<circle', $svg);
            $this->assertStringContainsString('SBT', $svg);
        }
        $this->assertStringContainsString('Pronix car battery', $html);
        $this->assertStringNotContainsString('Osaka', $html);
        $this->assertStringContainsString('data:image/jpeg;base64,', $html);
        $this->assertSame(1, substr_count($html, 'class="home-icon"'));
        $this->assertStringNotContainsString('admin@sananbattery.local', $html);
        $this->assertStringNotContainsString('Login Detail', $html);
        // Professional no-scroll shell: page itself never scrolls.
        $this->assertStringContainsString('height:100dvh;overflow:hidden', $html);
        $this->assertStringContainsString('id="pwToggle"', $html);
    }

    public function test_favicon_stays_circle_even_when_square_logo_uploaded(): void
    {
        // Uploaded logos are square/box images; they must not become the favicon.
        \App\Models\Setting::set('company_logo', 'uploads/logo/square-logo.png');

        $this->assertStringContainsString('images/favicon.svg?v=circle', \App\Models\Setting::faviconUrl());
        $this->assertStringNotContainsString('square-logo.png', \App\Models\Setting::faviconUrl());

        foreach (['/login', '/'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringContainsString('rel="icon" href="'.url('images/favicon.svg').'?v=circle"', $html);
        }

        $admin = User::where('email', 'admin@sananbattery.local')->first();
        $html = $this->actingAs($admin)->get('/dashboard')->assertOk()->getContent();
        $this->assertStringContainsString('images/favicon.svg?v=circle', $html);
    }

    public function test_top_right_dropdown_has_bold_icon_links_and_settings_for_super_admin(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->first();
        $html = $this->actingAs($admin)->get('/dashboard')->assertOk()->getContent();

        $this->assertStringContainsString('id="userDropdown"', $html);
        $this->assertStringContainsString('class="dd-link"', $html);
        foreach (['My Profile', 'Settings', 'Homepage', 'Logout'] as $label) {
            $this->assertStringContainsString($label, $html);
        }
        $this->assertStringContainsString(route('settings.index'), $html);
        preg_match('/id="userDropdown".*?<\/header>/s', $html, $dd);
        $this->assertStringNotContainsString('> Dashboard</a>', $dd[0]);
        // Professional inline SVG icons, no emoji in dropdown links.
        $this->assertGreaterThanOrEqual(5, substr_count($html, '<svg viewBox="0 0 24 24"'));
    }

    public function test_sidebar_design1_has_dashboard_bold_white_and_no_homepage_link(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->first();
        $html = $this->actingAs($admin)->get('/dashboard')->assertOk()->getContent();

        // Sidebar Design 1: Dashboard in sidebar, no Homepage link there.
        preg_match('/<nav class="sb-nav.*?<\/nav>/s', $html, $nav);
        $this->assertNotEmpty($nav);
        $this->assertStringNotContainsString('Homepage', $nav[0]);
        $this->assertStringContainsString('Dashboard', $nav[0]);
        $this->assertStringContainsString('Users', $nav[0]);
        // Settings/My Profile sidebar me bhi hain aur top-right dropdown me bhi.
        $this->assertStringContainsString('> Settings</a>', $nav[0]);
        $this->assertStringContainsString('> My Profile</a>', $nav[0]);
        // Bold white text and bold white SVG icons, emerald pill active.
        $this->assertStringContainsString('.sb .nav-link{display:flex;align-items:center;gap:11px;border-radius:13px;padding:10px 13px;color:#0b2440;font-weight:800;font-size:14.5px', $html);
        $this->assertStringContainsString('linear-gradient(90deg,#059669,#10b981)', $html);
        $this->assertGreaterThanOrEqual(5, substr_count($nav[0], 'stroke-width="2.4"'));
        // Subtitle comes from Settings, not hardcoded.
        \App\Models\Setting::set('software_subtitle', 'Mera Battery System');
        $html = $this->actingAs($admin)->get('/dashboard')->assertOk()->getContent();
        $this->assertStringContainsString('Mera Battery System', $html);
        // Revised sidebar: software name sidebar header mein bhi dynamic hai.
        \App\Models\Setting::set('software_name', 'Meri Battery Shop');
        $html = $this->actingAs($admin)->get('/dashboard')->assertOk()->getContent();
        preg_match('/<aside.*?<\/aside>/s', $html, $aside);
        $this->assertStringContainsString('Meri Battery Shop', strip_tags($aside[0]));
        $this->assertStringContainsString('Meri Battery Shop', $html);
    }

    public function test_super_admin_can_save_settings_and_homepage_uses_them(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->first();

        $this->actingAs($admin)->get('/settings')->assertOk()
            ->assertSee('Company Settings')->assertSee('Sanan Battery Traders');

        $this->actingAs($admin)->put('/settings', [
            'software_name' => 'Sanan Battery Traders',
            'company_name' => 'Sanan Battery Traders',
            'company_tagline' => 'Battery Sales, Exchange & Warranty',
            'company_address' => 'Irum Plaza, Near Kohat Road Flyover, Ring Road, Peshawar',
            'company_phone' => '0300-1234567',
            'company_whatsapp' => '0300-1234567',
            'company_email' => 'info@sananbattery.local',
            'currency' => 'PKR',
            'date_format' => 'd-m-Y',
            'invoice_prefix' => 'SBT-',
            'tax_percent' => '0',
            'default_warranty_months' => '12',
        ])->assertRedirect('/settings')->assertSessionHas('success');

        $this->assertSame('SBT-', \App\Models\Setting::get('invoice_prefix'));
        $this->assertSame('0300-1234567', \App\Models\Setting::get('company_phone'));
    }

    public function test_salesman_has_no_settings_link_or_page(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Salesman');

        $html = $this->actingAs($user)->get('/dashboard')->assertOk()->getContent();
        $this->assertStringNotContainsString(route('settings.index'), $html);
        $this->actingAs($user)->get('/settings')->assertForbidden();
        $this->actingAs($user)->put('/settings', [])->assertForbidden();
    }

    public function test_manager_can_view_but_not_edit_settings(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Manager');

        $this->actingAs($user)->get('/settings')->assertOk()
            ->assertSee('change sirf Super Admin kar sakta hai');
        $this->actingAs($user)->put('/settings', [])->assertForbidden();
    }

    public function test_profile_page_is_pro_with_image_area_and_photo_upload_works(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->first();
        $html = $this->actingAs($admin)->get('/profile')->assertOk()
            ->assertSee('Personal Information')->assertSee('Change Password')->getContent();
        $this->assertStringContainsString('pf-photo', $html);
        $this->assertStringContainsString('name="avatar"', $html);

        $this->actingAs($admin)->put('/profile', [
            'name' => $admin->name,
            'email' => $admin->email,
            'phone' => '0300-1234567',
            'avatar' => \Illuminate\Http\UploadedFile::fake()->image('me.jpg', 200, 200),
        ])->assertRedirect()->assertSessionHas('success');

        $admin->refresh();
        $this->assertNotNull($admin->avatar);
        $this->assertFileExists(public_path($admin->avatar));
        // Dropdown/sidebar now show the photo.
        $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee($admin->avatar, false);
        \App\Support\PublicUpload::delete($admin->avatar);
    }

    public function test_settings_software_name_and_logo_upload_show_in_sidebar(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->first();
        $this->actingAs($admin)->get('/settings')->assertOk()
            ->assertSee('Software Name')->assertSee('Logo Upload Karen');

        $this->actingAs($admin)->put('/settings', [
            'software_name' => 'Sanan Battery Traders',
            'company_name' => 'Sanan Battery Traders',
            'currency' => 'PKR', 'date_format' => 'd-m-Y', 'invoice_prefix' => 'INV-',
            'tax_percent' => '0', 'default_warranty_months' => '12',
            'logo' => \Illuminate\Http\UploadedFile::fake()->image('logo.png', 300, 300),
        ])->assertRedirect('/settings')->assertSessionHas('success');

        $logo = \App\Models\Setting::get('company_logo');
        $this->assertNotEmpty($logo);
        $this->assertFileExists(public_path($logo));
        $this->actingAs($admin)->get('/dashboard')->assertOk()
            ->assertSee($logo, false)->assertSee('Sanan Battery Traders');
        $this->get('/')->assertOk()->assertSee($logo, false);
        \App\Support\PublicUpload::delete($logo);
    }

    public function test_login_logo_and_favicon_are_dynamic_from_settings(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->first();
        $this->actingAs($admin)->get('/settings')->assertOk()
            ->assertSee('Favicon Upload Karen')->assertSee('Browser Tab Icon');

        $this->actingAs($admin)->put('/settings', [
            'software_name' => 'Sanan Battery Traders',
            'company_name' => 'Sanan Battery Traders',
            'currency' => 'PKR', 'date_format' => 'd-m-Y', 'invoice_prefix' => 'INV-',
            'tax_percent' => '0', 'default_warranty_months' => '12',
            'logo' => \Illuminate\Http\UploadedFile::fake()->image('my-logo.png', 300, 300),
            'favicon' => \Illuminate\Http\UploadedFile::fake()->image('my-favicon.png', 64, 64),
        ])->assertRedirect('/settings')->assertSessionHas('success');

        $logo = \App\Models\Setting::get('company_logo');
        $favicon = \App\Models\Setting::get('company_favicon');
        $this->assertNotEmpty($logo);
        $this->assertNotEmpty($favicon);
        $this->assertFileExists(public_path($favicon));

        // Login page shows the uploaded logo (desktop + mobile) and favicon.
        auth()->logout();
        $html = $this->get('/login')->assertOk()->getContent();
        $this->assertGreaterThanOrEqual(2, substr_count($html, $logo));
        $this->assertStringContainsString('rel="icon" href="'.url('/favicon-circle').'?v='.substr(md5($favicon), 0, 8).'" type="image/png"', $html);
        $this->assertStringNotContainsString('images/logo.svg?v=design10', $html);

        // Homepage and dashboard use the same circle-cropped favicon.
        $this->get('/')->assertOk()->assertSee('/favicon-circle', false);
        $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee('/favicon-circle', false);

        // The served favicon is a circle: corners transparent, center opaque.
        $response = $this->get('/favicon-circle')->assertOk();
        $this->assertSame('image/png', $response->headers->get('Content-Type'));
        $img = imagecreatefromstring($response->getContent());
        $corner = imagecolorat($img, 0, 0);
        $center = imagecolorat($img, 96, 96);
        $this->assertSame(127, ($corner >> 24) & 0x7F, 'favicon corner must be transparent (circle)');
        $this->assertLessThan(127, ($center >> 24) & 0x7F, 'favicon center must be visible');

        \App\Support\PublicUpload::delete($logo);
        \App\Support\PublicUpload::delete($favicon);
    }
}
