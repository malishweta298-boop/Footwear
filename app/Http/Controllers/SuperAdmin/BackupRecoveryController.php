<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\CentralBackup;
use App\Models\CentralCompany;
use App\Services\SuperAdmin\CompanyBackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;
use ZipArchive;

class BackupRecoveryController extends Controller
{
    /**
     * Display the central backup repository.
     */
    public function index(Request $request)
    {
        $companies = CentralCompany::orderBy('company_name')->get();

        $selectedCompany = null;

        if ($request->filled('company')) {
            $selectedCompany = CentralCompany::findOrFail(
                $request->integer('company')
            );
        }

        $query = CentralBackup::with('company')->latest();

        if ($selectedCompany) {
            $query->where('central_company_id', $selectedCompany->id);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('backup_reference', 'like', "%{$search}%")
                    ->orWhere('backup_name', 'like', "%{$search}%")
                    ->orWhere('database_name', 'like', "%{$search}%")
                    ->orWhereHas('company', function ($companyQuery) use ($search) {
                        $companyQuery->where('company_name', 'like', "%{$search}%")
                            ->orWhere('company_code', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('backup_type')) {
            $query->where('backup_type', $request->backup_type);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('started_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('started_at', '<=', $request->to_date);
        }

        $backups = $query->paginate(15)->withQueryString();

        $summaryQuery = CentralBackup::query();

        if ($selectedCompany) {
            $summaryQuery->where(
                'central_company_id',
                $selectedCompany->id
            );
        }

        $summary = [
            'total' => (clone $summaryQuery)->count(),
            'successful' => (clone $summaryQuery)
                ->where('status', 'success')
                ->count(),
            'failed' => (clone $summaryQuery)
                ->where('status', 'failed')
                ->count(),
            'storage' => (clone $summaryQuery)
                ->where('status', 'success')
                ->sum('file_size'),
        ];

        return view('super-admin.backups.index', compact(
            'companies',
            'selectedCompany',
            'backups',
            'summary'
        ));
    }

    /**
     * Create a manual backup for one company.
     */
    public function store(
        Request $request,
        CompanyBackupService $backupService
    ) {
        $validated = $request->validate([
            'company_id' => [
                'required',
                'integer',
                'exists:super_footwear.central_companies,id',
            ],
        ]);

        $company = CentralCompany::findOrFail(
            $validated['company_id']
        );

        if ($company->status !== 'active') {
            return back()->with(
                'error',
                'Backups can only be created for active companies.'
            );
        }

        try {
            $backup = $backupService->create($company, 'manual');

            return redirect()
                ->route('super-admin.backups.index', [
                    'company' => $company->id,
                ])
                ->with(
                    'success',
                    'Backup created successfully: ' .
                    $backup->backup_reference
                );
        } catch (Throwable $exception) {
            report($exception);

            return back()->with(
                'error',
                'Backup creation failed. Please check the company database connection and try again.'
            );
        }
    }

    /**
     * Verify and download an individual backup.
     */
    public function download(CentralBackup $backup)
    {
        abort_unless($backup->status === 'success', 404);

        try {
            $path = $this->getVerifiedBackupPath($backup);

            return response()->streamDownload(
                function () use ($path) {
                    // Remove buffered output that could corrupt the ZIP.
                    while (ob_get_level() > 0) {
                        ob_end_clean();
                    }

                    $handle = fopen($path, 'rb');

                    if ($handle === false) {
                        throw new RuntimeException(
                            'Unable to open the backup file.'
                        );
                    }

                    try {
                        while (!feof($handle)) {
                            $chunk = fread($handle, 1024 * 1024);

                            if ($chunk === false) {
                                throw new RuntimeException(
                                    'Unable to read the backup file.'
                                );
                            }

                            echo $chunk;

                            flush();
                        }
                    } finally {
                        fclose($handle);
                    }
                },
                $backup->file_name,
                [
                    'Content-Type' => 'application/zip',
                    'Content-Length' => (string) filesize($path),
                    'Cache-Control' => 'private, no-store, no-cache, must-revalidate',
                    'Pragma' => 'no-cache',
                    'X-Content-Type-Options' => 'nosniff',
                ]
            );
        } catch (Throwable $exception) {
            report($exception);

            abort(
                404,
                'The backup file is missing or failed integrity verification.'
            );
        }
    }

    /**
     * Download selected backup files in one ZIP archive.
     */
    public function bulkDownload(Request $request)
    {
        $validated = $request->validate([
            'backup_ids' => ['required', 'array', 'min:1', 'max:50'],
            'backup_ids.*' => ['required', 'integer', 'distinct'],
        ]);

        $backups = CentralBackup::with('company')
            ->whereIn('id', $validated['backup_ids'])
            ->where('status', 'success')
            ->get();

        if ($backups->count() !== count($validated['backup_ids'])) {
            return back()->with(
                'error',
                'One or more selected backups are unavailable or unsuccessful.'
            );
        }

        $exportDirectory = storage_path(
            'app/private/super-admin-backups/exports'
        );

        if (
            !is_dir($exportDirectory) &&
            !mkdir($exportDirectory, 0700, true) &&
            !is_dir($exportDirectory)
        ) {
            throw new RuntimeException(
                'Unable to prepare the ZIP export directory.'
            );
        }

        $zipName = 'ZAPCODEX_Backups_' .
            now()->format('Ymd_His') . '_' .
            Str::random(6) . '.zip';

        $zipPath = $exportDirectory .
            DIRECTORY_SEPARATOR .
            $zipName;

        $zip = new ZipArchive();

        if (
            $zip->open(
                $zipPath,
                ZipArchive::CREATE | ZipArchive::OVERWRITE
            ) !== true
        ) {
            throw new RuntimeException(
                'Unable to create the ZIP archive.'
            );
        }

        try {
            foreach ($backups as $backup) {
                $sourcePath = $this->getVerifiedBackupPath($backup);

                $companyName = Str::slug(
                    $backup->company->company_name ?? 'company'
                );

                $archivePath = $companyName . '/' . $backup->file_name;

                if (!$zip->addFile($sourcePath, $archivePath)) {
                    throw new RuntimeException(
                        'Unable to add a backup to the ZIP archive.'
                    );
                }
            }

            if (!$zip->close()) {
                throw new RuntimeException(
                    'Unable to finalize the ZIP archive.'
                );
            }
        } catch (Throwable $exception) {
            $zip->close();

            if (is_file($zipPath)) {
                @unlink($zipPath);
            }

            throw $exception;
        }

        return response()
            ->download($zipPath, $zipName)
            ->deleteFileAfterSend(true);
    }

    /**
     * Verify the selected backup before password authorization.
     */
    public function verifyBackup(
        CentralBackup $backup,
        CompanyBackupService $backupService
    ) {
        session()->forget([
            'verified_restore_backup',
            'restore_authorization',
        ]);

        try {
            abort_unless($backup->status === 'success', 422);

            $this->validateStoredChecksum($backup);

            $result = $backupService->verify($backup);

            session([
                'verified_restore_backup' => [
                    'id' => $backup->id,
                    'checksum' => $backup->checksum,
                    'verified_at' => now()->timestamp,
                ],
            ]);

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'verification' => $result,
                'backup_checksum' => strtolower($backup->checksum),
            ]);
        } catch (Throwable $exception) {
            report($exception);

            session()->forget([
                'verified_restore_backup',
                'restore_authorization',
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Backup verification failed. Do not restore this backup.',
            ], 422);
        }
    }

    /**
     * Verify the Super Admin password and issue a short-lived token.
     */
    public function verifyRestorePassword(Request $request)
    {
        $validated = $request->validate([
            'backup_id' => [
                'required',
                'integer',
                'exists:super_footwear.central_backups,id',
            ],
            'password' => ['required', 'string'],
        ]);

        $admin = auth('super_admin')->user();

        if (
            !$admin ||
            !Hash::check($validated['password'], $admin->password)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Incorrect Super Admin password. Please try again.',
            ], 422);
        }

        $backup = CentralBackup::with('company')
            ->where('id', $validated['backup_id'])
            ->where('status', 'success')
            ->first();

        if (!$backup) {
            return response()->json([
                'success' => false,
                'message' => 'Selected backup is unavailable.',
            ], 404);
        }

        $verified = session('verified_restore_backup');
        $verifiedAt = (int) ($verified['verified_at'] ?? 0);

        $isVerified =
            is_array($verified) &&
            (int) ($verified['id'] ?? 0) === $backup->id &&
            $this->sameChecksum(
                $verified['checksum'] ?? '',
                $backup->checksum ?? ''
            ) &&
            $verifiedAt > 0 &&
            now()->timestamp >= $verifiedAt &&
            now()->timestamp - $verifiedAt <= 300;

        if (!$isVerified) {
            session()->forget('restore_authorization');

            return response()->json([
                'success' => false,
                'message' => 'Please verify this backup again before restoring.',
            ], 422);
        }

        try {
            $this->getVerifiedBackupPath($backup);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'success' => false,
                'message' => 'The stored backup file is missing or has changed. Restore is blocked.',
            ], 422);
        }

        $token = Str::random(64);

        session([
            'restore_authorization' => [
                'token' => $token,
                'backup_id' => $backup->id,
                'checksum' => $backup->checksum,
                'authorized_at' => now()->timestamp,
            ],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password verified. You can now upload the backup ZIP.',
            'restore_token' => $token,
        ]);
    }

    /**
     * Restore only the database belonging to the selected company.
     */
    public function restore(
        Request $request,
        CentralBackup $backup,
        CompanyBackupService $backupService
    ) {
        $validated = $request->validate([
            'restore_token' => [
                'required',
                'string',
                'size:64',
            ],
            'backup_file' => [
                'required',
                'file',
                'extensions:zip',
                'max:512000',
            ],
        ]);

        $authorization = session('restore_authorization');

        $authorizedAt = (int) (
            $authorization['authorized_at'] ?? 0
        );

        $authorized =
            is_array($authorization) &&
            (int) ($authorization['backup_id'] ?? 0) === $backup->id &&
            $this->sameChecksum(
                $authorization['checksum'] ?? '',
                $backup->checksum ?? ''
            ) &&
            hash_equals(
                (string) ($authorization['token'] ?? ''),
                $validated['restore_token']
            ) &&
            $authorizedAt > 0 &&
            now()->timestamp >= $authorizedAt &&
            now()->timestamp - $authorizedAt <= 300;

        if (!$authorized) {
            return response()->json([
                'success' => false,
                'message' => 'Restore authorization is invalid or expired. Verify the backup and password again.',
            ], 403);
        }

        // Authorization is single-use.
        session()->forget([
            'restore_authorization',
            'verified_restore_backup',
        ]);

        if ($backup->status !== 'success') {
            return response()->json([
                'success' => false,
                'message' => 'Only successful backups can be restored.',
            ], 422);
        }

        try {
            $this->getVerifiedBackupPath($backup);

            $uploadedFile = $request->file('backup_file');
            $uploadedPath = $uploadedFile->getRealPath();

            if (!$uploadedPath || !is_file($uploadedPath)) {
                throw new RuntimeException(
                    'The uploaded ZIP file could not be read. Please select the downloaded backup again.'
                );
            }

            $uploadedChecksum = hash_file('sha256', $uploadedPath);

            if (
                !$uploadedChecksum ||
                !$this->sameChecksum(
                    $uploadedChecksum,
                    $backup->checksum ?? ''
                )
            ) {
                throw new RuntimeException(
                    'The uploaded ZIP does not match the selected backup record. Download the ZIP again using the Download button on this exact backup row, then restart Restore.'
                );
            }

            $result = $backupService->restore(
                $backup,
                $uploadedFile
            );

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'restore' => $result,
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 422);
        }
    }

    /**
     * Get the stored backup file after verifying its checksum.
     */
    private function getVerifiedBackupPath(CentralBackup $backup): string
    {
        $this->validateStoredChecksum($backup);

        $disk = Storage::disk($backup->disk);

        if (!$disk->exists($backup->file_path)) {
            throw new RuntimeException(
                'The stored backup file does not exist.'
            );
        }

        $path = $disk->path($backup->file_path);

        if (!is_file($path) || !is_readable($path)) {
            throw new RuntimeException(
                'The stored backup file cannot be read.'
            );
        }

        $actualChecksum = hash_file('sha256', $path);

        if (
            !$actualChecksum ||
            !$this->sameChecksum(
                $actualChecksum,
                $backup->checksum
            )
        ) {
            throw new RuntimeException(
                'The stored backup failed checksum verification.'
            );
        }

        return $path;
    }

    /**
     * Validate the format of the saved SHA-256 checksum.
     */
    private function validateStoredChecksum(CentralBackup $backup): void
    {
        $checksum = (string) $backup->checksum;

        if (!preg_match('/\A[a-f0-9]{64}\z/i', $checksum)) {
            throw new RuntimeException(
                'The backup does not have a valid SHA-256 checksum.'
            );
        }
    }

    /**
     * Compare two SHA-256 checksum strings safely.
     */
    private function sameChecksum($first, $second): bool
    {
        $first = strtolower((string) $first);
        $second = strtolower((string) $second);

        if (
            !preg_match('/\A[a-f0-9]{64}\z/', $first) ||
            !preg_match('/\A[a-f0-9]{64}\z/', $second)
        ) {
            return false;
        }

        return hash_equals($first, $second);
    }
}
