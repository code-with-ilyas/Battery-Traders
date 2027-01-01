<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Support\DatabaseBackup;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class NullOffsetSafetyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        File::deleteDirectory(DatabaseBackup::directory());
    }

    protected function tearDown(): void
    {
        File::deleteDirectory(DatabaseBackup::directory());
        parent::tearDown();
    }

    public function test_backup_page_opens_when_no_backup_exists(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();

        $this->actingAs($admin)->get('/backup')->assertOk()
            ->assertSee('Purani Backups')
            ->assertSee('Abhi koi backup nahi hai');
    }

    public function test_reports_page_opens_without_type_and_setting_cache_null_is_safe(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();

        $this->actingAs($admin)->get('/reports')->assertOk();

        Cache::forever('settings.all', null);
        $this->assertSame('Sanan Battery Traders', Setting::get('company_name', 'Sanan Battery Traders'));
    }
}
