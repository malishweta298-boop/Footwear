<?php

namespace App\Http\Controllers;

use App\Models\Backup;
use App\Models\BackupSetting;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;
use RuntimeException;
use Throwable;
use ZipArchive;

class BackupController extends Controller
{
    /**
     * Display backup history and settings.
     */
    public function index()
    {
        $backups = Backup::with('creator')
            ->latest()
            ->paginate(15);

        $settings = BackupSetting::first();

        return view('backups.index', compact('backups', 'settings'));
    }

    /**
     * Create a manual database backup.
     */
   /**
 * Create a manual database backup.
 */
public function store()
{
    try {
        $backup = $this->createDatabaseBackup(
            'manual',
            'ZAPCODEX_Backup_'
        );

        try {
            app(ActivityLogger::class)->log(
                'Backup Management',
                'backup_created',
                'Manual database backup created: ' . $backup->backup_name,
                $backup
            );
        } catch (Throwable $logError) {
            Log::warning('Could not record backup creation activity.', [
                'error' => $logError->getMessage(),
            ]);
        }

        return redirect()
            ->route('backups.index')
            ->with('success', 'Database backup created successfully.');

    } catch (Throwable $e) {
        Log::error('Manual database backup failed.', [
            'error' => $e->getMessage(),
        ]);

        return redirect()
            ->route('backups.index')
            ->with('error', 'Backup failed. Please check the application log.');
    }
}

    /**
     * Shared backup creation method.
     */
    private function createDatabaseBackup(
        string $type,
        string $prefix
    ): Backup {
        $backupName = $prefix . now()->format('Ymd_His');
        $fileName = $backupName . '.zip';
        $relativePath = 'backups/' . $fileName;
        $dumpRelativePath = 'backups/' . $backupName . '.tmp.sql';

        $disk = Storage::disk('local');

        $backup = Backup::create([
            'backup_name' => $backupName,
            'file_name' => $fileName,
            'file_path' => $relativePath,
            'disk' => 'local',
            'backup_type' => $type,
            'file_size' => 0,
            'status' => 'in_progress',
            'started_at' => now(),
            'created_by' => Auth::id(),
        ]);

        $zipPath = null;

        try {
            if (config('database.default') !== 'mysql') {
                throw new RuntimeException(
                    'The configured database connection is not MySQL.'
                );
            }

            $connection = config('database.connections.mysql');
            $database = $connection['database'] ?? null;

            if (empty($database)) {
                throw new RuntimeException('Database name is not configured.');
            }

            $disk->makeDirectory('backups');

            $dumpPath = $disk->path($dumpRelativePath);
            $zipPath = $disk->path($relativePath);

            $dumpUtility = config(
                'backup.mysqldump_path',
                'C:\\xampp\\mysql\\bin\\mysqldump.exe'
            );

            if (!file_exists($dumpUtility)) {
                throw new RuntimeException(
                    'mysqldump.exe was not found at: ' . $dumpUtility
                );
            }

            $host = $connection['host'] ?? '127.0.0.1';
            $port = (string) ($connection['port'] ?? 3306);
            $username = $connection['username'] ?? 'root';
            $password = $connection['password'] ?? '';

            $commandParts = [
                $dumpUtility,
                '--host=' . $host,
                '--port=' . $port,
                '--user=' . $username,
                '--single-transaction',
                '--routines',
                '--triggers',
                '--events',
                '--hex-blob',
                '--default-character-set=utf8mb4',
                '--databases',
                $database,
                '--result-file=' . $dumpPath,
            ];

            if ($password !== '') {
                array_splice(
                    $commandParts,
                    4,
                    0,
                    ['--password=' . $password]
                );
            }

            $process = new Process(
                $commandParts,
                base_path(),
                $this->getWindowsProcessEnvironment()
            );

            $process->setTimeout(3600);
            $process->run();

            if (!$process->isSuccessful()) {
                throw new RuntimeException(
                    $process->getErrorOutput()
                    ?: $process->getOutput()
                    ?: 'Database dump process failed.'
                );
            }

            clearstatcache(true, $dumpPath);

            if (!file_exists($dumpPath) || filesize($dumpPath) === 0) {
                throw new RuntimeException('SQL dump was not created correctly.');
            }

            $sqlContent = file_get_contents($dumpPath);

            if ($sqlContent === false || $sqlContent === '') {
                throw new RuntimeException('Could not read the SQL dump.');
            }

            $jsonPayload = [
                'backup_info' => [
                    'application' => 'ZAPCODEX',
                    'format_version' => '1.0',
                    'database' => $database,
                    'backup_type' => $type,
                    'created_at' => now()->toIso8601String(),
                ],
                'database_schema' => [
                    'format' => 'mysql_sql_dump',
                ],
                'restore_payload' => [
                    'type' => 'mysql_sql',
                    'content' => $sqlContent,
                ],
            ];

            $jsonContent = json_encode(
                $jsonPayload,
                JSON_PRETTY_PRINT
                | JSON_UNESCAPED_SLASHES
                | JSON_THROW_ON_ERROR
            );

            $zip = new ZipArchive();

            $result = $zip->open(
                $zipPath,
                ZipArchive::CREATE | ZipArchive::OVERWRITE
            );

            if ($result !== true) {
                throw new RuntimeException('Could not create ZIP archive.');
            }

            if (!$zip->addFromString('database.json', $jsonContent)) {
                $zip->close();

                throw new RuntimeException('Could not add database.json to ZIP.');
            }

            if (!$zip->close()) {
                throw new RuntimeException('Could not finish ZIP archive.');
            }

            $verifyZip = new ZipArchive();

            if ($verifyZip->open($zipPath) !== true) {
                throw new RuntimeException('Generated ZIP archive is invalid.');
            }

            $jsonIndex = $verifyZip->locateName('database.json');
            $verifyZip->close();

            if ($jsonIndex === false) {
                throw new RuntimeException('database.json is missing from ZIP.');
            }

            clearstatcache(true, $zipPath);

            if (!file_exists($zipPath) || filesize($zipPath) === 0) {
                throw new RuntimeException('ZIP file was not created correctly.');
            }

            $fileSize = filesize($zipPath);

            $disk->delete($dumpRelativePath);

            $backup->update([
                'status' => 'success',
                'file_size' => $fileSize,
                'completed_at' => now(),
                'error_message' => null,
            ]);

            Log::info('Database ZIP backup completed.', [
                'backup_id' => $backup->id,
                'backup_type' => $type,
                'file_size' => $fileSize,
            ]);

            if ($type !== 'manual') {
    try {
        $activityAction = str_contains($prefix, 'Safety')
            ? 'safety_backup_created'
            : 'automatic_backup_created';

        app(ActivityLogger::class)->log(
            'Backup Management',
            $activityAction,
            'Database backup created: ' . $backup->backup_name,
            $backup
        );
    } catch (Throwable $logError) {
        Log::warning('Could not record automatic backup activity.', [
            'error' => $logError->getMessage(),
            'backup_id' => $backup->id,
        ]);
    }
}

            return $backup->fresh();

        } catch (Throwable $e) {
            $disk->delete($relativePath);
            $disk->delete($dumpRelativePath);

            $backup->update([
                'status' => 'failed',
                'file_size' => 0,
                'error_message' => Str::limit($e->getMessage(), 5000),
                'completed_at' => now(),
            ]);

            Log::error('Database backup failed.', [
                'backup_id' => $backup->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Prepare Windows environment for MySQL utilities.
     */
    private function getWindowsProcessEnvironment(): array
    {
        $environment = getenv();

        if (!is_array($environment)) {
            $environment = [];
        }

        $environment['SYSTEMROOT'] = getenv('SYSTEMROOT') ?: 'C:\\Windows';
        $environment['WINDIR'] = getenv('WINDIR') ?: 'C:\\Windows';
        $environment['PATH'] = (getenv('PATH') ?: '')
            . ';C:\\Windows\\System32;C:\\xampp\\mysql\\bin';

        return $environment;
    }

    /**
     * Download a successful backup.
     */
    public function download(Backup $backup)
{
    abort_unless($backup->status === 'success', 404);

    $disk = Storage::disk($backup->disk);

    abort_unless($disk->exists($backup->file_path), 404);

    try {
        app(ActivityLogger::class)->log(
            'Backup Management',
            'backup_downloaded',
            'Backup downloaded: ' . $backup->backup_name,
            $backup
        );
    } catch (Throwable $logError) {
        Log::warning('Could not record backup download activity.', [
            'error' => $logError->getMessage(),
        ]);
    }

    return $disk->download(
        $backup->file_path,
        $backup->file_name
    );
}
    /**
     * Delete a backup and its file.
     */
   public function destroy(Backup $backup)
{
    $backupName = $backup->backup_name;

    if ($backup->file_path) {
        Storage::disk($backup->disk ?: 'local')
            ->delete($backup->file_path);
    }

    $backup->delete();

    try {
        app(ActivityLogger::class)->log(
            'Backup Management',
            'backup_deleted',
            'Backup deleted: ' . $backupName
        );
    } catch (Throwable $logError) {
        Log::warning('Could not record backup deletion activity.', [
            'error' => $logError->getMessage(),
        ]);
    }

    return redirect()
        ->route('backups.index')
        ->with('success', 'Backup deleted successfully.');
}
    /**
     * Delete multiple selected backups.
     */
    public function bulkDestroy(Request $request)
{
    $validated = $request->validate([
        'backup_ids' => ['required', 'array', 'min:1'],
        'backup_ids.*' => [
            'required',
            'integer',
            'distinct',
            'exists:backups,id',
        ],
    ]);

    $backups = Backup::whereIn('id', $validated['backup_ids'])->get();

    if ($backups->contains('status', 'in_progress')) {
        return redirect()
            ->route('backups.index')
            ->with(
                'error',
                'A backup is currently in progress. Please wait before deleting.'
            );
    }

    $deletedNames = $backups->pluck('backup_name')->all();
    $deletedCount = 0;

    foreach ($backups as $backup) {
        if ($backup->file_path) {
            Storage::disk($backup->disk ?: 'local')
                ->delete($backup->file_path);
        }

        $backup->delete();
        $deletedCount++;
    }

    try {
        app(ActivityLogger::class)->log(
            'Backup Management',
            'backup_bulk_deleted',
            'Bulk deleted backups: ' . implode(', ', $deletedNames)
        );
    } catch (Throwable $logError) {
        Log::warning('Could not record bulk backup deletion activity.', [
            'error' => $logError->getMessage(),
        ]);
    }

    return redirect()
        ->route('backups.index')
        ->with(
            'success',
            $deletedCount . ' backup(s) deleted successfully.'
        );
}

    /**
     * Update automatic backup settings.
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'automatic_backup_enabled' => ['required', 'boolean'],
            'backup_time' => ['required', 'date_format:H:i'],
            'retention_days' => ['required', 'integer', 'min:1', 'max:365'],
        ]);

        $data = [
            'automatic_backup_enabled' => $validated['automatic_backup_enabled'],
            'backup_frequency' => 'daily',
            'backup_time' => $validated['backup_time'],
            'retention_days' => $validated['retention_days'],
            'storage_disk' => 'local',
        ];

        $settings = BackupSetting::first();

        if ($settings) {
            $settings->update($data);
        } else {
            BackupSetting::create($data);
        }

        return redirect()
            ->route('backups.index')
            ->with('success', 'Backup settings updated successfully.');
    }

    /**
     * Restore a selected backup after password verification.
     */
    public function restore(Request $request, Backup $backup)
    {
        $validated = $request->validate([
            'password' => ['required', 'string'],
        ]);

        abort_unless(
            $backup->status === 'success'
            && $backup->disk === 'local'
            && $backup->file_path
            && str_ends_with(strtolower($backup->file_name ?? ''), '.zip'),
            404
        );

        $configuredPassword = config('app.backup_restore_password');

        if (
            !is_string($configuredPassword)
            || $configuredPassword === ''
            || !hash_equals($configuredPassword, $validated['password'])
        ) {
            return redirect()
                ->route('backups.index')
                ->withErrors([
                    'password' => 'Incorrect backup restore password.',
                ]);
        }

        $disk = Storage::disk('local');

        if (!$disk->exists($backup->file_path)) {
            return redirect()
                ->route('backups.index')
                ->with('error', 'The selected backup file could not be found.');
        }

        $zipPath = $disk->path($backup->file_path);
        $zip = new ZipArchive();

        if ($zip->open($zipPath) !== true) {
            return redirect()
                ->route('backups.index')
                ->with('error', 'The selected ZIP backup is invalid.');
        }

        try {
            $jsonContent = $zip->getFromName('database.json');
        } finally {
            $zip->close();
        }

        if (!is_string($jsonContent) || $jsonContent === '') {
            return redirect()
                ->route('backups.index')
                ->with('error', 'database.json is missing or empty.');
        }

        try {
            $data = json_decode(
                $jsonContent,
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (Throwable $e) {
            return redirect()
                ->route('backups.index')
                ->with('error', 'The backup JSON file is invalid.');
        }

        $connection = config('database.connections.mysql');
        $database = $connection['database'] ?? null;

        $sqlContent = $data['restore_payload']['content'] ?? null;

        if (
            ($data['backup_info']['application'] ?? null) !== 'ZAPCODEX'
            || ($data['backup_info']['format_version'] ?? null) !== '1.0'
            || ($data['backup_info']['database'] ?? null) !== $database
            || ($data['database_schema']['format'] ?? null) !== 'mysql_sql_dump'
            || ($data['restore_payload']['type'] ?? null) !== 'mysql_sql'
            || !is_string($sqlContent)
            || $sqlContent === ''
        ) {
            return redirect()
                ->route('backups.index')
                ->with('error', 'Backup validation failed. Restore was cancelled.');
        }

        // Confirm the dump targets only the configured database.
        $quotedDatabase = preg_quote($database, '/');

        $createPattern = '/^CREATE\s+DATABASE\b.*?`'
            . $quotedDatabase
            . '`.*?;/im';

        $usePattern = '/^USE\s+`'
            . $quotedDatabase
            . '`\\s*;/im';

        if (
            preg_match_all($createPattern, $sqlContent) !== 1
            || preg_match_all($usePattern, $sqlContent) !== 1
        ) {
            return redirect()
                ->route('backups.index')
                ->with('error', 'The SQL database target could not be verified.');
        }

        // Record the restore attempt before importing.
        try {
            app(ActivityLogger::class)->log(
                'Backup Management',
                'restore_started',
                'Database restore started from backup: ' . $backup->backup_name,
                $backup
            );
        } catch (Throwable $e) {
            Log::warning('Could not record restore start activity.', [
                'error' => $e->getMessage(),
            ]);
        }

        try {
            // Create a safety backup first. Stop if it fails.
            $safetyBackup = $this->createDatabaseBackup(
                'automatic',
                'ZAPCODEX_Safety_Backup_'
            );

            if (
                $safetyBackup->status !== 'success'
                || !$disk->exists($safetyBackup->file_path)
            ) {
                throw new RuntimeException(
                    'Safety backup could not be verified. Restore was cancelled.'
                );
            }

            // Prepare MySQL import command.
            $mysqlUtility = config(
                'backup.mysql_path',
                'C:\\xampp\\mysql\\bin\\mysql.exe'
            );

            if (!file_exists($mysqlUtility)) {
                throw new RuntimeException(
                    'mysql.exe was not found at: ' . $mysqlUtility
                );
            }

            $host = $connection['host'] ?? '127.0.0.1';
            $port = (string) ($connection['port'] ?? 3306);
            $username = $connection['username'] ?? 'root';
            $password = $connection['password'] ?? '';

            $commandParts = [
                $mysqlUtility,
                '--host=' . $host,
                '--port=' . $port,
                '--user=' . $username,
                '--default-character-set=utf8mb4',
                $database,
            ];

            $environment = $this->getWindowsProcessEnvironment();

            if ($password !== '') {
                $environment['MYSQL_PWD'] = $password;
            }

            $process = new Process(
                $commandParts,
                base_path(),
                $environment
            );

            $process->setTimeout(3600);
            $process->setInput($sqlContent);
            $process->run();

            if (!$process->isSuccessful()) {
                throw new RuntimeException(
                    $process->getErrorOutput()
                    ?: $process->getOutput()
                    ?: 'Database import process failed.'
                );
            }

            // Refresh Laravel's database connection after the import.
            DB::purge('mysql');
            DB::reconnect('mysql');

            // The restored dump may predate the safety backup record.
            // Recreate its history entry if the restore removed it.
           // Ensure the safety backup is recorded as successful
// even if the restored database contains its old in_progress record.
Backup::updateOrCreate(
    [
        'file_path' => $safetyBackup->file_path,
    ],
    [
        'backup_name' => $safetyBackup->backup_name,
        'file_name' => $safetyBackup->file_name,
        'disk' => $safetyBackup->disk,
        'backup_type' => 'automatic',
        'file_size' => $safetyBackup->file_size,
        'status' => 'success',
        'started_at' => $safetyBackup->started_at,
        'completed_at' => $safetyBackup->completed_at,
        'created_by' => $safetyBackup->created_by,
        'error_message' => null,
    ]
);
            try {
                app(ActivityLogger::class)->log(
                    'Backup Management',
                    'restore_completed',
                    'Database successfully restored from backup: '
                        . $backup->backup_name,
                    $backup
                );
            } catch (Throwable $e) {
                Log::warning('Could not record restore completion activity.', [
                    'error' => $e->getMessage(),
                ]);
            }

            Log::info('Database restore completed successfully.', [
                'backup_name' => $backup->backup_name,
                'safety_backup' => $safetyBackup->backup_name,
            ]);

            return redirect()
                ->route('backups.index')
                ->with(
                    'success',
                    'Database restored successfully. A safety backup was also created.'
                );

        } catch (Throwable $e) {
            Log::critical('Database restore failed.', [
                'backup_name' => $backup->backup_name,
                'error' => $e->getMessage(),
            ]);

            try {
                app(ActivityLogger::class)->log(
                    'Backup Management',
                    'restore_failed',
                    'Database restore failed for backup: ' . $backup->backup_name
                );
            } catch (Throwable $logError) {
                Log::warning('Could not record restore failure activity.', [
                    'error' => $logError->getMessage(),
                ]);
            }

            return redirect()
                ->route('backups.index')
                ->with(
                    'error',
                    'Database restore failed. Check the Laravel log and safety backup.'
                );
        }
    }
}
