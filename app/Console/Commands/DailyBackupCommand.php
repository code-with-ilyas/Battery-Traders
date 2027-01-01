<?php

namespace App\Console\Commands;

use App\Models\Setting;
use App\Support\DatabaseBackup;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class DailyBackupCommand extends Command
{
    protected $signature = 'backup:daily';

    protected $description = 'Rozana database backup banayen (aur agar email on ho to backup email par bhejen)';

    public function handle(): int
    {
        $name = DatabaseBackup::create();
        $this->info("Backup ban gaya: {$name}");

        $email = trim((string) Setting::get('backup_email', ''));
        $enabled = Setting::get('backup_email_enabled', '0') === '1';

        if ($enabled && $email !== '' && config('mail.default') !== 'log') {
            try {
                Mail::raw(
                    "Sanan Battery Traders ka rozana database backup attached hai: {$name}",
                    function ($message) use ($email, $name) {
                        $message->to($email)
                            ->subject('Sanan Battery Traders - Daily Backup '.$name)
                            ->attach(DatabaseBackup::pathFor($name), ['as' => DatabaseBackup::downloadName($name), 'mime' => 'application/sql']);
                    }
                );
                $emailed = json_decode((string) Setting::get('backup_emailed_files', '[]'), true) ?: [];
                $emailed[] = $name;
                Setting::set('backup_emailed_files', json_encode(array_values(array_unique(array_slice($emailed, -50)))), 'backup');
                $this->info("Backup email bhej diya: {$email}");
            } catch (\Throwable $e) {
                $this->warn('Backup email nahi gaya: '.$e->getMessage());
            }
        }

        return self::SUCCESS;
    }
}
