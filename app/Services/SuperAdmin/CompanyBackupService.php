<?php

namespace App\Services\SuperAdmin;

use App\Models\CentralBackup;
use App\Models\CentralCompany;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\Process;
use Throwable;
use ZipArchive;

class CompanyBackupService
{
    private string $dumpExecutable = 'C:\\xampp\\mysql\\bin\\mysqldump.exe';

    private string $mysqlExecutable = 'C:\\xampp\\mysql\\bin\\mysql.exe';

    private string $storageDirectory = 'super-admin-backups';

    private int $maximumSqlSize = 2147483648; // 2 GB

    /*
    |--------------------------------------------------------------------------
    | CREATE BACKUP
    |--------------------------------------------------------------------------
    */

    public function create(
        CentralCompany $company,
        ?string $type = 'manual'
    ): CentralBackup {
        if (!in_array($type, ['manual', 'safety', 'pre_restore'], true)) {
            throw new RuntimeException('Invalid backup type.');
        }

        $this->validateDatabaseName($company->database_name);

        $this->validateCompanyCredentials($company);

        $reference = 'CB-' . now()->format('Ymd-His')
            . '-' . Str::upper(Str::random(6));

        $relativePath = $this->storageDirectory . '/' . $reference . '.zip';

        $zipPath = storage_path('app/private/' . $relativePath);

        $backup = CentralBackup::create([
            'central_company_id' => $company->id,
            'backup_reference' => $reference,
            'backup_name' => $company->company_name . ' Database Backup',
            'file_name' => $reference . '.zip',
            'file_path' => $relativePath,
            'disk' => 'local',
            'database_name' => $company->database_name,
            'backup_type' => $type,
            'file_size' => 0,
            'status' => 'in_progress',
            'started_at' => now(),
            'created_by' => auth('super_admin')->id(),
        ]);

        $temporaryDirectory = storage_path(
            'app/private/super-admin-backups/temp'
        );

        $sqlPath = $temporaryDirectory
            . DIRECTORY_SEPARATOR
            . $reference . '.sql';

        $optionsFile = null;

        try {
            if (!is_file($this->dumpExecutable)) {
                throw new RuntimeException('mysqldump.exe was not found.');
            }

            $this->ensureDirectory($temporaryDirectory);
            $this->ensureDirectory(dirname($zipPath));

            $optionsFile = $this->createDatabaseOptionsFile($company);

            $arguments = [
                $this->dumpExecutable,
                '--defaults-extra-file=' . $optionsFile,
                '--host=' . $company->database_host,
                '--port=' . ($company->database_port ?: 3306),
                '--user=' . $company->database_username,
                '--single-transaction',
                '--quick',
                '--routines',
                '--triggers',
                '--events',
                '--default-character-set=utf8mb4',
                '--result-file=' . $sqlPath,
                $company->database_name,
            ];

            $process = new Process(
                $arguments,
                base_path(),
                $this->processEnvironment(),
                null,
                3600
            );

            $process->run();

            if (!$process->isSuccessful()) {
                throw new RuntimeException(
                    'Database export failed. Check the company database connection and credentials.'
                );
            }

            if (!is_file($sqlPath) || filesize($sqlPath) === 0) {
                throw new RuntimeException(
                    'The SQL backup file is empty or missing.'
                );
            }

            $this->validateSqlDump($sqlPath);

            $zip = new ZipArchive();

            if ($zip->open(
                $zipPath,
                ZipArchive::CREATE | ZipArchive::OVERWRITE
            ) !== true) {
                throw new RuntimeException(
                    'Unable to create the backup archive.'
                );
            }

            try {
                if (!$zip->addFile($sqlPath, 'database.sql')) {
                    throw new RuntimeException(
                        'Unable to add SQL file to backup archive.'
                    );
                }

                $metadata = [
                    'application' => 'ZAPCODEX Footwear',
                    'format_version' => '1.0',
                    'backup_reference' => $reference,
                    'company_id' => $company->id,
                    'company_name' => $company->company_name,
                    'database_name' => $company->database_name,
                    'backup_type' => $type,
                    'created_at' => now()->toIso8601String(),
                    'schema_format' => 'mysql_sql_dump',
                ];

                if (!$zip->addFromString(
                    'metadata.json',
                    json_encode(
                        $metadata,
                        JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR
                    )
                )) {
                    throw new RuntimeException(
                        'Unable to add backup metadata.'
                    );
                }

            } finally {
                $zip->close();
            }

            $this->inspectArchive($zipPath, $backup, $company);

            $size = filesize($zipPath);
            $checksum = hash_file('sha256', $zipPath);

            if ($size === false || $checksum === false) {
                throw new RuntimeException(
                    'Unable to verify backup file integrity.'
                );
            }

            $backup->update([
                'file_size' => $size,
                'checksum' => $checksum,
                'status' => 'success',
                'completed_at' => now(),
            ]);

            return $backup->fresh();

        } catch (Throwable $exception) {

            if (is_file($zipPath)) {
                @unlink($zipPath);
            }

            $backup->update([
                'status' => 'failed',
                'error_message' => Str::limit(
                    $exception->getMessage(),
                    5000
                ),
                'completed_at' => now(),
            ]);

            throw $exception;

        } finally {

            if (is_file($sqlPath)) {
                @unlink($sqlPath);
            }

            if ($optionsFile && is_file($optionsFile)) {
                @unlink($optionsFile);
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFY STORED BACKUP
    |--------------------------------------------------------------------------
    */

    public function verify(CentralBackup $backup): array
    {
        if ($backup->status !== 'success') {
            throw new RuntimeException(
                'Only successful backups can be verified.'
            );
        }

        if (empty($backup->checksum)) {
            throw new RuntimeException('Backup checksum is missing.');
        }

        $company = CentralCompany::find($backup->central_company_id);

        if (!$company) {
            throw new RuntimeException(
                'The registered company was not found.'
            );
        }

        if ($backup->database_name !== $company->database_name) {
            throw new RuntimeException(
                'Backup database does not match the registered company database.'
            );
        }

        $backupPath = $this->getSafeBackupPath($backup);

        $actualChecksum = hash_file('sha256', $backupPath);

        if (
            !$actualChecksum ||
            !hash_equals($backup->checksum, $actualChecksum)
        ) {
            throw new RuntimeException(
                'Backup checksum verification failed.'
            );
        }

        $this->inspectArchive($backupPath, $backup, $company);

        return [
            'valid' => true,
            'message' => 'Backup integrity verification passed.',
            'backup_reference' => $backup->backup_reference,
            'company_name' => $company->company_name,
            'database_name' => $company->database_name,
            'checksum_verified' => true,
            'archive_verified' => true,
            'metadata_verified' => true,
            'sql_structure_verified' => true,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RESTORE BACKUP
    |--------------------------------------------------------------------------
    |
    | The uploaded ZIP must be byte-for-byte identical to the selected
    | successful backup. A safety backup is created before importing SQL.
    |
    */

    public function restore(
        CentralBackup $backup,
        UploadedFile $uploadedFile
    ): array {
        $this->verify($backup);

        $company = CentralCompany::findOrFail(
            $backup->central_company_id
        );

        if ($backup->database_name !== $company->database_name) {
            throw new RuntimeException(
                'The selected backup does not match the registered company database.'
            );
        }

        $this->validateDatabaseName($company->database_name);
        $this->validateCompanyCredentials($company);

        $uploadedPath = $uploadedFile->getRealPath();

        if (!$uploadedPath || !is_file($uploadedPath)) {
            throw new RuntimeException(
                'The uploaded backup file could not be accessed.'
            );
        }

        $uploadedChecksum = hash_file('sha256', $uploadedPath);

        if (
            !$uploadedChecksum ||
            !hash_equals($backup->checksum, $uploadedChecksum)
        ) {
            throw new RuntimeException(
                'The uploaded ZIP does not match the selected backup record.'
            );
        }

        $temporaryDirectory = storage_path(
            'app/private/super-admin-backups/temp'
        );

        $this->ensureDirectory($temporaryDirectory);

        $restoreSqlPath = $temporaryDirectory
            . DIRECTORY_SEPARATOR
            . 'restore_' . Str::random(32) . '.sql';

        $optionsFile = null;
        $safetyBackup = null;

        try {
            // Validate uploaded archive and extract only database.sql.
            $this->extractVerifiedSql(
                $uploadedPath,
                $backup,
                $company,
                $restoreSqlPath
            );

            // Always create a safety backup before modifying the database.
            $safetyBackup = $this->create($company, 'safety');

            if (!$safetyBackup || $safetyBackup->status !== 'success') {
                throw new RuntimeException(
                    'Safety backup failed. Database restoration was cancelled.'
                );
            }

            $optionsFile = $this->createDatabaseOptionsFile($company);

            try {
                $this->importSqlFile(
                    $company,
                    $restoreSqlPath,
                    $optionsFile
                );

            } catch (Throwable $restoreException) {

                // Attempt recovery using the safety backup.
                $rollbackSqlPath = $temporaryDirectory
                    . DIRECTORY_SEPARATOR
                    . 'rollback_' . Str::random(32) . '.sql';

                try {
                    $this->extractVerifiedSql(
                        $this->getSafeBackupPath($safetyBackup),
                        $safetyBackup,
                        $company,
                        $rollbackSqlPath
                    );

                    $this->importSqlFile(
                        $company,
                        $rollbackSqlPath,
                        $optionsFile
                    );

                    throw new RuntimeException(
                        'Restore failed. The database was recovered using safety backup '
                        . $safetyBackup->backup_reference
                        . '. Original error: '
                        . $restoreException->getMessage(),
                        0,
                        $restoreException
                    );

                } catch (Throwable $rollbackException) {

                    if (
                        $rollbackException->getPrevious() === $restoreException
                    ) {
                        throw $rollbackException;
                    }

                    throw new RuntimeException(
                        'Restore failed and automatic recovery could not be confirmed. '
                        . 'Safety backup: '
                        . $safetyBackup->backup_reference
                        . '. Do not make further database changes until the database is checked.',
                        0,
                        $rollbackException
                    );

                } finally {
                    if (is_file($rollbackSqlPath)) {
                        @unlink($rollbackSqlPath);
                    }
                }
            }

            return [
                'success' => true,
                'message' => 'Database restored successfully.',
                'backup_reference' => $backup->backup_reference,
                'company_name' => $company->company_name,
                'database_name' => $company->database_name,
                'safety_backup_reference' => $safetyBackup->backup_reference,
            ];

        } finally {

            if (is_file($restoreSqlPath)) {
                @unlink($restoreSqlPath);
            }

            if ($optionsFile && is_file($optionsFile)) {
                @unlink($optionsFile);
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | IMPORT SQL INTO THE REGISTERED COMPANY DATABASE
    |--------------------------------------------------------------------------
    */

    private function importSqlFile(
        CentralCompany $company,
        string $sqlPath,
        string $optionsFile
    ): void {
        if (!is_file($this->mysqlExecutable)) {
            throw new RuntimeException('mysql.exe was not found.');
        }

        if (!is_file($sqlPath) || filesize($sqlPath) === 0) {
            throw new RuntimeException(
                'The SQL file is empty or missing.'
            );
        }

        $this->validateDatabaseName($company->database_name);

        $input = fopen($sqlPath, 'rb');

        if ($input === false) {
            throw new RuntimeException(
                'Unable to open SQL file for database restoration.'
            );
        }

        try {
            $process = new Process(
                [
                    $this->mysqlExecutable,
                    '--defaults-extra-file=' . $optionsFile,
                    '--host=' . $company->database_host,
                    '--port=' . ($company->database_port ?: 3306),
                    '--user=' . $company->database_username,
                    '--default-character-set=utf8mb4',
                    $company->database_name,
                ],
                base_path(),
                $this->processEnvironment(),
                $input,
                3600
            );

            $process->run();

            if (!$process->isSuccessful()) {
                throw new RuntimeException(
                    'Database import failed. The safety backup has been retained.'
                );
            }

        } finally {
            fclose($input);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ARCHIVE INSPECTION
    |--------------------------------------------------------------------------
    */

    private function inspectArchive(
        string $archivePath,
        CentralBackup $backup,
        CentralCompany $company
    ): array {
        $zip = new ZipArchive();

        if ($zip->open(
            $archivePath,
            ZipArchive::CHECKCONS
        ) !== true) {
            throw new RuntimeException(
                'Backup ZIP archive is invalid or corrupted.'
            );
        }

        try {
            if ($zip->numFiles !== 2) {
                throw new RuntimeException(
                    'Backup archive contains unexpected files.'
                );
            }

            $sqlIndex = $zip->locateName('database.sql');
            $metadataIndex = $zip->locateName('metadata.json');

            if ($sqlIndex === false || $metadataIndex === false) {
                throw new RuntimeException(
                    'Required database.sql or metadata.json file is missing.'
                );
            }

            $sqlInfo = $zip->statIndex($sqlIndex);

            if (
                !$sqlInfo ||
                $sqlInfo['size'] <= 0 ||
                $sqlInfo['size'] > $this->maximumSqlSize
            ) {
                throw new RuntimeException(
                    'SQL backup size is invalid or exceeds the allowed limit.'
                );
            }

            $metadataContent = $zip->getFromIndex($metadataIndex);

            if ($metadataContent === false) {
                throw new RuntimeException(
                    'Unable to read backup metadata.'
                );
            }

            try {
                $metadata = json_decode(
                    $metadataContent,
                    true,
                    512,
                    JSON_THROW_ON_ERROR
                );
            } catch (\JsonException $exception) {
                throw new RuntimeException(
                    'Backup metadata JSON is invalid.'
                );
            }

            if (!is_array($metadata)) {
                throw new RuntimeException(
                    'Backup metadata format is invalid.'
                );
            }

            $metadataMatches =
                (string) ($metadata['backup_reference'] ?? '') ===
                    (string) $backup->backup_reference
                &&
                (string) ($metadata['company_id'] ?? '') ===
                    (string) $company->id
                &&
                (string) ($metadata['database_name'] ?? '') ===
                    (string) $company->database_name
                &&
                (string) ($metadata['backup_type'] ?? '') ===
                    (string) $backup->backup_type
                &&
                (string) ($metadata['format_version'] ?? '') === '1.0';

            if (!$metadataMatches) {
                throw new RuntimeException(
                    'Backup metadata does not match the selected company or backup record.'
                );
            }

            $sqlStream = $zip->getStream('database.sql');

            if ($sqlStream === false) {
                throw new RuntimeException(
                    'Unable to read SQL backup.'
                );
            }

            $foundTable = false;

            try {
                while (($line = fgets($sqlStream)) !== false) {
                    if (preg_match('/^\s*CREATE\s+TABLE\b/i', $line)) {
                        $foundTable = true;
                        break;
                    }
                }
            } finally {
                fclose($sqlStream);
            }

            if (!$foundTable) {
                throw new RuntimeException(
                    'SQL backup does not contain a valid table definition.'
                );
            }

            return $metadata;

        } finally {
            $zip->close();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | EXTRACT VERIFIED SQL WITHOUT EXTRACTING THE ZIP
    |--------------------------------------------------------------------------
    */

    private function extractVerifiedSql(
        string $archivePath,
        CentralBackup $backup,
        CentralCompany $company,
        string $destination
    ): void {
        $this->inspectArchive($archivePath, $backup, $company);

        $zip = new ZipArchive();

        if ($zip->open(
            $archivePath,
            ZipArchive::CHECKCONS
        ) !== true) {
            throw new RuntimeException(
                'Unable to open verified backup archive.'
            );
        }

        try {
            $stream = $zip->getStream('database.sql');

            if ($stream === false) {
                throw new RuntimeException(
                    'Unable to read SQL backup.'
                );
            }

            $output = fopen($destination, 'wb');

            if ($output === false) {
                fclose($stream);

                throw new RuntimeException(
                    'Unable to prepare temporary SQL file.'
                );
            }

            try {
                $copied = stream_copy_to_stream(
                    $stream,
                    $output,
                    $this->maximumSqlSize + 1
                );

                if (
                    $copied === false ||
                    $copied <= 0 ||
                    $copied > $this->maximumSqlSize
                ) {
                    throw new RuntimeException(
                        'Extracted SQL file size is invalid.'
                    );
                }

            } finally {
                fclose($stream);
                fclose($output);
            }

        } finally {
            $zip->close();
        }

        $this->validateSqlDump($destination);
    }

    /*
    |--------------------------------------------------------------------------
    | DATABASE CREDENTIALS
    |--------------------------------------------------------------------------
    |
    | Passwords are written to a temporary MySQL option file.
    | They are never included in process command-line arguments.
    |
    */

    private function createDatabaseOptionsFile(
        CentralCompany $company
    ): string {
        $directory = storage_path(
            'app/private/super-admin-backups/temp'
        );

        $this->ensureDirectory($directory);

        $path = $directory
            . DIRECTORY_SEPARATOR
            . Str::random(40)
            . '.cnf';

        $escape = static function (string $value): string {
            return '"' . str_replace(
                ["\\", '"', "\n", "\r"],
                ["\\\\", '\\"', '\\n', '\\r'],
                $value
            ) . '"';
        };

        $contents = "[client]\n"
            . 'user=' . $escape(
                (string) $company->database_username
            ) . "\n"
            . 'password=' . $escape(
                (string) ($company->database_password ?? '')
            ) . "\n";

        if (file_put_contents(
            $path,
            $contents,
            LOCK_EX
        ) === false) {
            throw new RuntimeException(
                'Unable to create database credentials file.'
            );
        }

        @chmod($path, 0600);

        return $path;
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATION HELPERS
    |--------------------------------------------------------------------------
    */

    private function validateDatabaseName(string $database): void
    {
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $database)) {
            throw new RuntimeException(
                'Invalid company database name.'
            );
        }
    }

    private function validateCompanyCredentials(
        CentralCompany $company
    ): void {
        if (
            empty($company->database_host) ||
            empty($company->database_username)
        ) {
            throw new RuntimeException(
                'Company database connection details are incomplete.'
            );
        }
    }

    private function validateSqlDump(string $path): void
    {
        if (!is_file($path) || filesize($path) <= 0) {
            throw new RuntimeException(
                'SQL backup is empty or missing.'
            );
        }

        $handle = fopen($path, 'rb');

        if ($handle === false) {
            throw new RuntimeException(
                'Unable to inspect SQL backup.'
            );
        }

        $foundTable = false;

        try {
            while (($line = fgets($handle)) !== false) {
                if (preg_match('/^\s*CREATE\s+TABLE\b/i', $line)) {
                    $foundTable = true;
                    break;
                }
            }
        } finally {
            fclose($handle);
        }

        if (!$foundTable) {
            throw new RuntimeException(
                'The SQL export does not contain any table definitions.'
            );
        }
    }

    private function getSafeBackupPath(
        CentralBackup $backup
    ): string {
        if ($backup->disk !== 'local') {
            throw new RuntimeException(
                'Unsupported backup storage disk.'
            );
        }

        $relativePath = str_replace(
            '\\',
            '/',
            $backup->file_path
        );

        if (
            !str_starts_with(
                $relativePath,
                'super-admin-backups/'
            ) ||
            str_contains($relativePath, '..')
        ) {
            throw new RuntimeException(
                'Invalid backup file location.'
            );
        }

        $privateRoot = realpath(
            storage_path('app/private')
        );

        $backupPath = realpath(
            storage_path('app/private/' . $relativePath)
        );

        if (
            !$privateRoot ||
            !$backupPath ||
            !is_file($backupPath)
        ) {
            throw new RuntimeException(
                'Backup archive was not found.'
            );
        }

        $expectedRoot = $privateRoot
            . DIRECTORY_SEPARATOR
            . 'super-admin-backups';

        $normalizedPath = strtolower(
            str_replace('/', DIRECTORY_SEPARATOR, $backupPath)
        );

        $normalizedRoot = strtolower(
            $expectedRoot . DIRECTORY_SEPARATOR
        );

        if (!str_starts_with(
            $normalizedPath,
            $normalizedRoot
        )) {
            throw new RuntimeException(
                'Backup file is outside the permitted directory.'
            );
        }

        return $backupPath;
    }

    private function ensureDirectory(string $directory): void
    {
        if (
            !is_dir($directory) &&
            !mkdir($directory, 0700, true) &&
            !is_dir($directory)
        ) {
            throw new RuntimeException(
                'Unable to prepare backup directory.'
            );
        }
    }

    private function processEnvironment(): array
    {
        $environment = [];

        foreach (
            ['SystemRoot', 'WINDIR', 'TEMP', 'TMP'] as $key
        ) {
            $value = getenv($key);

            if ($value !== false) {
                $environment[$key] = $value;
            }
        }

        $path = getenv('PATH') ?: '';

        $environment['PATH'] = $path
            . PATH_SEPARATOR
            . 'C:\\xampp\\mysql\\bin';

        return $environment;
    }
}
