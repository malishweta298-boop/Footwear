<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\CentralCompany;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use PDO;
use PDOException;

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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'company_code' => [
                'required',
                'string',
                'max:50',
                'unique:super_footwear.central_companies,company_code',
            ],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],

            'database_host' => ['required', 'string', 'max:255'],
            'database_port' => ['required', 'integer', 'min:1', 'max:65535'],
            'database_name' => [
                'required',
                'string',
                'max:64',
                'regex:/^[a-zA-Z_][a-zA-Z0-9_]*$/',
                'unique:super_footwear.central_companies,database_name',
            ],
            'database_username' => ['required', 'string', 'max:255'],
            'database_password' => ['nullable', 'string', 'max:255'],

            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        CentralCompany::create($validated);

        return redirect()
            ->route('super-admin.companies.index')
            ->with('success', 'Company registered successfully.');
    }

    /**
     * Create a separate operational database for a company.
     */
    public function createDatabase(Request $request)
    {
        $validated = $request->validate([
            'database_host' => ['required', 'string', 'max:255'],
            'database_port' => ['required', 'integer', 'min:1', 'max:65535'],
            'database_name' => [
                'required',
                'string',
                'max:64',
                'regex:/^[a-zA-Z_][a-zA-Z0-9_]*$/',
            ],
            'database_username' => ['required', 'string', 'max:255'],
            'database_password' => ['nullable', 'string', 'max:255'],
        ]);

        $databaseName = $validated['database_name'];

        // Prevent duplicate database registrations.
        if (CentralCompany::where('database_name', $databaseName)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'This database is already registered.',
            ], 422);
        }

        try {
            // Connect to MySQL server without selecting a database.
            $pdo = new PDO(
                'mysql:host=' . $validated['database_host'] .
                ';port=' . $validated['database_port'] .
                ';charset=utf8mb4',
                $validated['database_username'],
                $validated['database_password'] ?? '',
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_TIMEOUT => 5,
                ]
            );

            // Prevent accidentally using an existing database.
            $check = $pdo->prepare(
                'SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA
                 WHERE SCHEMA_NAME = ?'
            );

            $check->execute([$databaseName]);

            if ($check->fetchColumn()) {
                return response()->json([
                    'success' => false,
                    'message' => 'A database with this name already exists. Choose another name.',
                ], 422);
            }

            // Database name is safe to insert because of the strict validation above.
            $pdo->exec(
                'CREATE DATABASE `' . $databaseName .
                '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
            );

            return response()->json([
                'success' => true,
                'message' => 'Database created successfully!',
            ]);

        } catch (PDOException $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Database creation failed. Check the server credentials and database privileges.',
            ], 422);
        }
    }
}
