<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\BackupSetting;
use App\Models\Backup;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schedule;
use App\Http\Controllers\BackupController;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| ZAPCODEX Automatic Database Backup
|--------------------------------------------------------------------------
*/

Artisan::command('backup:automatic', function () {
    $settings = BackupSetting::first();

    if (!$settings || !$settings->automatic_backup_enabled) {
        $this->info('Automatic backups are disabled.');
        return;
    }

    try {
        app(BackupController::class)->createAutomaticBackupForScheduler();

        $this->info('Automatic database backup completed.');
    } catch (\Throwable $e) {
        report($e);

        $this->error('Automatic database backup failed.');
    }
})->purpose('Create an automatic ZAPCODEX database backup');

Schedule::command('backup:automatic')
    ->everyFiveMinutes()
    ->when(function () {
        $settings = BackupSetting::first();

        if (!$settings || !$settings->automatic_backup_enabled) {
            return false;
        }

        if (now()->format('H:i') < $settings->backup_time) {
            return false;
        }

        return !Backup::where('backup_type', 'automatic')
            ->where('backup_name', 'like', 'ZAPCODEX_Auto_Backup_%')
            ->whereDate('created_at', today())
            ->exists();
    })
    ->withoutOverlapping();

    Artisan::command('backup:clean', function () {
    $settings = BackupSetting::first();

    if (!$settings) {
        $this->info('Backup settings not found.');
        return;
    }

    $cutoff = now()->subDays($settings->retention_days);
    $deleted = 0;

    Backup::where('created_at', '<', $cutoff)
        ->where('status', '!=', 'in_progress')
        ->chunkById(100, function ($backups) use (&$deleted) {
            foreach ($backups as $backup) {
                try {
                    if ($backup->file_path) {
                        Storage::disk($backup->disk ?: 'local')
                            ->delete($backup->file_path);
                    }

                    $backup->delete();
                    $deleted++;
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        });

    $this->info("Expired backups deleted: {$deleted}");
})->purpose('Delete expired ZAPCODEX database backups');

Schedule::command('backup:clean')
    ->dailyAt('03:00')
    ->withoutOverlapping();


    /*
|--------------------------------------------------------------------------
| Subscription Expiry Notifications
|--------------------------------------------------------------------------
*/

Schedule::command('subscriptions:send-expiry-notifications')
    ->dailyAt('09:00')
    ->withoutOverlapping();