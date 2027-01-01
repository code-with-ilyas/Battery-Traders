<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Support\DatabaseBackup;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class BackupSimpleDesignTest extends TestCase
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

    public function test_backup_page_simple_design_with_gmail_button_and_auto_meaning(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();
        Setting::set('backup_email', 'shaamkhan547@gmail.com', 'backup');
        Setting::set('backup_email_enabled', '1', 'backup');

        $this->actingAs($admin)->get('/backup')->assertOk()
            ->assertSee('Backup Banayen + Gmail Par Bhejen')
            ->assertSee('Auto Backup')
            ->assertSee('khud banega')
            ->assertSee('shaamkhan547@gmail.com')
            ->assertSee('Purani Backups')
            ->assertSee('S.No');
    }

    public function test_backup_list_shows_gmail_status(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();
        $name = DatabaseBackup::create();
        Setting::set('backup_emailed_files', json_encode([$name]), 'backup');

        $this->actingAs($admin)->get('/backup')->assertOk()
            ->assertSee('Gmail par gaya')
            ->assertDontSee('Sirf system mein');
    }

    public function test_backup_page_no_sidebar_and_31_per_page(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();
        DatabaseBackup::create();
        $this->actingAs($admin)->get('/backup')->assertOk()
            ->assertDontSee('class="sb-nav')
            ->assertDontSee('bkp-title')
            ->assertSee('bkp-check-row')
            ->assertSee('position:sticky', false)
            ->assertSee('Dashboard')
            ->assertDontSee('bkp-del')
            ->assertDontSee('bkp-warn')
            ->assertDontSee('Gmail bhejne ki setting');
    }

    public function test_backup_file_name_sanan_and_date_time_separate(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();
        $name = DatabaseBackup::create();

        $this->assertStringStartsWith('sanan-battery-traders-backup-', $name);
        $this->assertStringEndsWith('.sql', $name);
        $this->assertNotNull(DatabaseBackup::pathFor($name));
        // Purani backup- wali file bhi download ho sakay.
        File::put(DatabaseBackup::directory().'/backup-2026-01-01_120000.sql', '-- old');
        $this->assertNotNull(DatabaseBackup::pathFor('backup-2026-01-01_120000.sql'));

        $this->actingAs($admin)->get('/backup')->assertOk()
            ->assertSee('<th>Date</th>', false)
            ->assertSee('<th>Time</th>', false)
            ->assertDontSee('Date / Time');
    }

    public function test_backup_download_saves_with_sanan_name_even_old_file(): void
    {
        $admin = User::where('email', 'admin@sananbattery.local')->firstOrFail();
        File::ensureDirectoryExists(DatabaseBackup::directory());
        File::put(DatabaseBackup::directory().'/backup-2026-01-01_120000.sql', '-- old');

        $this->assertSame(
            'sanan-battery-traders-backup-2026-01-01_120000.sql',
            DatabaseBackup::downloadName('backup-2026-01-01_120000.sql')
        );

        $this->actingAs($admin)
            ->get('/backup/backup-2026-01-01_120000.sql/download')
            ->assertOk()
            ->assertDownload('sanan-battery-traders-backup-2026-01-01_120000.sql');
    }
}
