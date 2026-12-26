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

        foreach (['Car Battery', 'UPS / Inverter Battery', 'Solar Battery', 'Motorcycle Battery',
            'Truck / Commercial Battery', 'Generator Battery', 'Dry / Maintenance Free', 'Lithium Battery'] as $type) {
            $response->assertSee($type);
        }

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
            ->assertSee('images/logo-circle.svg', false)
            ->assertSee('Battery Management')
            ->assertSee('MAIN MENU')
            ->assertSee('Online');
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

        $this->assertStringContainsString('images/logo.svg', $html);
        $this->assertStringContainsString('Osaka car battery', $html);
        $this->assertStringContainsString('data:image/jpeg;base64,', $html);
        $this->assertSame(1, substr_count($html, 'class="home-icon"'));
        $this->assertStringNotContainsString('admin@sananbattery.local', $html);
        $this->assertStringNotContainsString('Login Detail', $html);
    }
}
