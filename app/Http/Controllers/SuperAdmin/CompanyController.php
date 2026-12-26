<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\CentralCompany;
use App\Services\SuperAdmin\TenantProvisioningService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use PDO;
use Throwable;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = CentralCompany::latest()->get();

        return view('super-admin.companies.index', compact('companies'));
    }

    public function create()
    {
        return view('super-admin.companies.create');
    }

    /**
     * Register a company and automatically provision its tenant database.
     */
    public function store(
        Request $request,
        TenantProvisioningService $provisioningService
    ) {
        $validated = $request->validate([

            // Company details
            'company_name' => ['required', 'string', 'min:2', 'max:120'],

            'company_code' => [
                'required',
                'string',
                'min:2',
                'max:20',
                'regex:/^[A-Za-z0-9_-]+$/',
                'unique:super_footwear.central_companies,company_code',
            ],

            'contact_person' => ['nullable', 'string', 'max:80'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:14'],

            // Company Admin account
            'admin_name' => ['required', 'string', 'min:2', 'max:100'],
            'admin_email' => ['required', 'email', 'max:150'],
            'admin_password' => ['required', 'string', 'min:8', 'max:128'],

            // Main branch
            'branch_name' => ['required', 'string', 'min:2', 'max:120'],
            'branch_code' => [
                'required',
                'string',
                'min:2',
                'max:20',
                'regex:/^[A-Za-z0-9_-]+$/',
            ],
            'branch_address' => ['nullable', 'string', 'max:255'],
            'branch_phone' => ['nullable', 'string', 'max:20'],

            // Status
            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],
        ]);

        try {
            $centralCompany = null;

            $provisioningService->provision(
                $validated,

                function (array $provisioned) use (
                    $validated,
                    &$centralCompany
                ) {
                    // Save the central registry record only after
                    // successful tenant database provisioning.

                    $centralCompany = CentralCompany::create([
                        'company_name' => $validated['company_name'],
                        'company_code' => $validated['company_code'],
                        'contact_person' => $validated['contact_person'] ?? null,
                        'email' => $validated['email'] ?? null,
                        'phone' => $validated['phone'] ?? null,

                        // Automatically generated connection details
                        'database_host' => $provisioned['database_host'],
                        'database_port' => $provisioned['database_port'],
                        'database_name' => $provisioned['database_name'],
                        'database_username' => $provisioned['database_username'],
                        'database_password' => $provisioned['database_password'] ?? '',

                        'status' => $validated['status'],
                    ]);

                    return $centralCompany;
                }
            );

            return redirect()
                ->route('super-admin.companies.show', $centralCompany->id)
                ->with(
                    'success',
                    'Company registered successfully. Tenant database, main branch and Company Admin account have been created.'
                );

        } catch (Throwable $exception) {

            report($exception);

            return redirect()
                ->back()
                ->withInput($request->except([
                    'admin_password',
                    'database_password',
                ]))
                ->withErrors([
                    'registration' => 'Company registration failed. Please verify the company details and platform database configuration.',
                ]);
        }
    }

    /**
     * Display company details and read-only branch information.
     */
    public function show(CentralCompany $company)
    {
        $branches = collect();
        $branchCount = 0;
        $branchError = null;

        $connectionName = 'company_details';

        try {
            config([
                "database.connections.{$connectionName}" => [
                    'driver' => 'mysql',
                    'host' => $company->database_host,
                    'port' => $company->database_port,
                    'database' => $company->database_name,
                    'username' => $company->database_username,
                    'password' => $company->database_password,
                    'charset' => 'utf8mb4',
                    'collation' => 'utf8mb4_unicode_ci',
                    'prefix' => '',
                    'strict' => true,
                    'engine' => null,
                    'options' => [
                        PDO::ATTR_TIMEOUT => 5,
                    ],
                ],
            ]);

            DB::purge($connectionName);

            if (Schema::connection($connectionName)->hasTable('branches')) {

                $availableColumns = Schema::connection($connectionName)
                    ->getColumnListing('branches');

                $columns = array_values(array_intersect(
                    [
                        'id',
                        'branch_name',
                        'branch_code',
                        'is_active',
                        'created_at',
                    ],
                    $availableColumns
                ));

                if (
                    in_array('id', $columns) &&
                    in_array('branch_name', $columns)
                ) {
                    $branchQuery = DB::connection($connectionName)
                        ->table('branches');

                if (in_array('deleted_at', $availableColumns, true)) {
                    $branchQuery->whereNull('deleted_at');
                }

                    $branchCount = $branchQuery->count();

                    $branches = $branchQuery
                        ->select($columns)
                        ->orderBy('id')
                        ->get();
                }
            }

        } catch (Throwable $exception) {

            report($exception);

            $branchError = 'Branch information is temporarily unavailable. Check the company database connection.';

        } finally {
            DB::purge($connectionName);
        }

        return view('super-admin.companies.show', compact(
            'company',
            'branches',
            'branchCount',
            'branchError'
        ));
    }

    public function edit(CentralCompany $company)
    {
        return view('super-admin.companies.edit', compact('company'));
    }

    /**
     * Update company profile and status.
     * Existing tenant database credentials are not editable here.
     */
    public function update(Request $request, CentralCompany $company)
    {
        $validated = $request->validate([

            'company_name' => ['required', 'string', 'min:2', 'max:120'],

            'company_code' => [
                'required',
                'string',
                'min:2',
                'max:20',
                'regex:/^[A-Za-z0-9_-]+$/',
                Rule::unique('super_footwear.central_companies', 'company_code')
                    ->ignore($company->id),
            ],

            'contact_person' => ['nullable', 'string', 'max:80'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:14'],

            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],
        ]);

        $company->update($validated);

        return redirect()
            ->route('super-admin.companies.show', $company->id)
            ->with(
                'success',
                'Company profile and status updated successfully.'
            );
    }


/**
 * Soft delete a registered company.
 * The tenant database and its data remain untouched.
 */
public function destroy(CentralCompany $company)
{
    $company->delete();

    return redirect()
        ->route('super-admin.companies.index')
        ->with('success', 'Company has been deleted successfully. Its tenant database and historical records have been preserved.');
}

    /**
     * Legacy database creation endpoint.
     * New registrations use TenantProvisioningService.
     */
    public function createDatabase(Request $request)
    {
        $validated = $request->validate([
            'database_host' => ['required', 'string', 'max:150'],
            'database_port' => ['required', 'integer', 'min:1', 'max:65535'],
            'database_name' => [
                'required',
                'string',
                'max:64',
                'regex:/^[A-Za-z0-9_]+$/',
            ],
            'database_username' => ['required', 'string', 'max:64'],
            'database_password' => ['nullable', 'string', 'max:128'],
        ]);

        $databaseName = $validated['database_name'];

        if (CentralCompany::where('database_name', $databaseName)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'This database is already registered.',
            ], 422);
        }

        try {
            $pdo = new PDO(
                'mysql:host=' . $validated['database_host']
                . ';port=' . $validated['database_port']
                . ';charset=utf8mb4',
                $validated['database_username'],
                $validated['database_password'] ?? '',
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_TIMEOUT => 5,
                ]
            );

            $check = $pdo->prepare(
                'SELECT SCHEMA_NAME
                 FROM INFORMATION_SCHEMA.SCHEMATA
                 WHERE SCHEMA_NAME = ?'
            );

            $check->execute([$databaseName]);

            if ($check->fetchColumn()) {
                return response()->json([
                    'success' => false,
                    'message' => 'A database with this name already exists.',
                ], 422);
            }

            $pdo->exec(
                'CREATE DATABASE `' . $databaseName . '`
                 CHARACTER SET utf8mb4
                 COLLATE utf8mb4_unicode_ci'
            );

            return response()->json([
                'success' => true,
                'message' => 'Database created successfully.',
            ]);

        } catch (Throwable $exception) {

            report($exception);

            return response()->json([
                'success' => false,
                'message' => 'Database creation failed. Check the server credentials and database privileges.',
            ], 422);
        }
    }
}

