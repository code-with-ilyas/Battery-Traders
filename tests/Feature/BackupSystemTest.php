<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Support\DatabaseBackup;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class BackupSystemTest extends TestCase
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

    private function admin(): User
    {
        return User::where('email', 'admin@sananbattery.local')->firstOrFail();
    }

    public function test_super_admin_can_open_backup_page_and_create_download_delete_backup(): void
    {
        $admin = $this->admin();
        $this->assertTrue($admin->can('backup.manage'));

        $this->actingAs($admin)->get('/backup')->assertOk()
            ->assertSee('Database backup')
            ->assertSee('Abhi Backup Banayen')
            ->assertSee('Daily Auto Backup')
            ->assertSee('Last Backup')
            ->assertSee('Backup Email Settings')
            ->assertSee('Purani Backups')
            ->assertSee('Restore hidayat')
            ->assertDontSee('MAIN MENU');

        $this->actingAs($admin)->post('/backup')->assertRedirect()->assertSessionHas('success');

        $backups = DatabaseBackup::list();
        $this->assertCount(1, $backups);
        $name = $backups[0]['name'];
        $this->assertMatchesRegularExpression('/^backup-\d{4}-\d{2}-\d{2}_\d{6}(-\d+)?\.sql$/', $name);

        $sql = File::get(DatabaseBackup::pathFor($name));
        $this->assertStringContainsString('users', $sql);
        $this->assertStringContainsString('admin@sananbattery.local', $sql);

        $this->actingAs($admin)->get('/backup/'.$name.'/download')->assertOk();
        $this->actingAs($admin)->delete('/backup/'.$name)->assertRedirect();
        $this->assertCount(0, DatabaseBackup::list());
    }

    public function test_salesman_cannot_use_backup_and_sidebar_hides_it(): void
    {
        $salesman = User::factory()->create();
        $salesman->assignRole('Salesman');

        $this->actingAs($salesman)->get('/backup')->assertForbidden();
        $this->actingAs($salesman)->post('/backup')->assertForbidden();
        $this->actingAs($salesman)->get('/dashboard')->assertOk()->assertDontSee('> Backup</a>', false);

        // Super Admin ko sidebar mein Backup link nazar ayega.
        $this->actingAs($this->admin())->get('/dashboard')->assertOk()->assertSee('> Backup</a>', false)->assertDontSee('MAIN MENU');
    }

    public function test_backup_email_settings_save_and_old_backups_prune_to_keep_limit(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->put('/backup/settings', [
            'backup_email' => 'admin@gmail.com',
            'backup_email_enabled' => '1',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertSame('admin@gmail.com', Setting::get('backup_email'));
        $this->assertSame('1', Setting::get('backup_email_enabled'));

        // Keep limit se zyada purani backups khud saaf ho jati hain.
        config(['backup.keep' => 2]);
        File::ensureDirectoryExists(DatabaseBackup::directory());
        foreach (['backup-2026-01-01_000001.sql', 'backup-2026-01-02_000001.sql', 'backup-2026-01-03_000001.sql'] as $i => $old) {
            File::put(DatabaseBackup::directory().'/'.$old, '-- old');
            touch(DatabaseBackup::directory().'/'.$old, time() - (100 - $i));
        }
        DatabaseBackup::prune();
        $this->assertCount(2, DatabaseBackup::list());

        // Bahar ki file path se download/delete nahi hoga.
        $this->assertNull(DatabaseBackup::pathFor('../../.env'));
        $this->actingAs($admin)->get('/backup/..%2F..%2F.env/download')->assertNotFound();
    }

    public function test_daily_backup_command_creates_backup(): void
    {
        $this->artisan('backup:daily')->assertSuccessful();
        $this->assertCount(1, DatabaseBackup::list());
    }
}
