<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Support\DatabaseBackup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class BackupController extends Controller
{
    /** Backup sirf Super Admin (ya backup.manage permission wala) dekh sakta hai. */
    private function authorizeBackup(Request $request): void
    {
        $user = $request->user();
        abort_unless($user && ($user->can('backup.manage') || $user->hasRole('Super Admin')), 403);
    }

    public function index(Request $request)
    {
        $this->authorizeBackup($request);

        $allBackups = collect(DatabaseBackup::list());

        return view('backup.index', [
            'lastBackup' => $allBackups->first(),
            'backups' => (function () use ($request, $allBackups) {
                $all = $allBackups;
                $page = max(1, (int) $request->page);
                return new \Illuminate\Pagination\LengthAwarePaginator($all->forPage($page, 100), $all->count(), 100, $page, ['path' => $request->url(), 'query' => $request->query()]);
            })(),
            'keep' => DatabaseBackup::keepCount(),
            'backupEmail' => (string) Setting::get('backup_email', ''),
            'backupEmailEnabled' => Setting::get('backup_email_enabled', '0') === '1',
            'mailConfigured' => config('mail.default') !== 'log',
            'dailyTime' => config('backup.daily_time', '23:30'),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeBackup($request);

        $name = DatabaseBackup::create();
        $message = "Backup ban gaya: {$name}";

        // Agar email on hai aur mail settings set hain to backup email bhi jayega.
        $email = trim((string) Setting::get('backup_email', ''));
        if (Setting::get('backup_email_enabled', '0') === '1' && $email !== '' && config('mail.default') !== 'log') {
            try {
                Mail::raw(
                    "Sanan Battery Traders ka database backup attached hai: {$name}",
                    function ($mail) use ($email, $name) {
                        $mail->to($email)
                            ->subject('Sanan Battery Traders - Backup '.$name)
                            ->attach(DatabaseBackup::pathFor($name));
                    }
                );
                $message .= " — email bhi bhej diya ({$email}).";
            } catch (\Throwable) {
                $message .= ' — lekin email nahi gaya, mail settings check karen.';
            }
        }

        return back()->with('success', $message);
    }

    public function download(Request $request, string $file)
    {
        $this->authorizeBackup($request);

        $path = DatabaseBackup::pathFor($file);
        abort_unless($path, 404);

        return response()->download($path, basename($path));
    }

    public function destroy(Request $request, string $file)
    {
        $this->authorizeBackup($request);

        $deleted = DatabaseBackup::delete($file);

        return back()->with($deleted ? 'success' : 'error', $deleted ? 'Backup delete ho gaya.' : 'Backup delete nahi hua.');
    }

    public function updateSettings(Request $request)
    {
        $this->authorizeBackup($request);

        $data = $request->validate([
            'backup_email' => ['nullable', 'email', 'max:255'],
            'backup_email_enabled' => ['nullable', 'boolean'],
        ]);

        Setting::set('backup_email', trim((string) ($data['backup_email'] ?? '')), 'backup');
        Setting::set('backup_email_enabled', $request->boolean('backup_email_enabled') ? '1' : '0', 'backup');

        return back()->with('success', 'Backup email settings save ho gayin.');
    }
}
