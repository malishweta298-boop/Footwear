<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\CentralCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        // CENTRAL COMPANY DIRECTORY
        $companies = CentralCompany::orderBy('company_name')->get();

        $companyId = $request->query('company_id');

        $selectedCompany = null;
        $logs = null;
        $connectionError = null;

        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'module' => trim((string) $request->query('module', '')),
            'action' => trim((string) $request->query('action', '')),
            'from_date' => $request->query('from_date', ''),
            'to_date' => $request->query('to_date', ''),
        ];

        // LOAD SELECTED COMPANY
        if ($companyId !== null && $companyId !== '') {

            $selectedCompany = CentralCompany::find($companyId);

            if (!$selectedCompany) {
                abort(404, 'Company not found.');
            }

            $connectionName = 'audit_company';

            try {

                // TEMPORARY COMPANY DATABASE CONNECTION
                Config::set("database.connections.{$connectionName}", [
                    'driver' => 'mysql',
                    'host' => $selectedCompany->database_host,
                    'port' => $selectedCompany->database_port ?: 3306,
                    'database' => $selectedCompany->database_name,
                    'username' => $selectedCompany->database_username,
                    'password' => $selectedCompany->database_password,
                    'charset' => 'utf8mb4',
                    'collation' => 'utf8mb4_unicode_ci',
                    'prefix' => '',
                    'strict' => true,
                    'engine' => null,
                    'options' => extension_loaded('pdo_mysql') ? array_filter([
                        \PDO::ATTR_TIMEOUT => 5,
                    ]) : [],
                ]);

                DB::purge($connectionName);

                $db = DB::connection($connectionName);

                // VERIFY CONNECTION
                $db->getPdo();

                // VERIFY ACTIVITY LOG TABLE
                if (!$db->getSchemaBuilder()->hasTable('activity_logs')) {
                    throw new \RuntimeException(
                        'The activity_logs table does not exist in this company database.'
                    );
                }

                // BASE AUDIT QUERY
                $query = $db->table('activity_logs')
                    ->select('activity_logs.*');

                // USER NAME
                if ($db->getSchemaBuilder()->hasTable('users')) {
                    $query->leftJoin(
                        'users',
                        'activity_logs.user_id',
                        '=',
                        'users.id'
                    );

                    $query->addSelect('users.name as user_name');
                }

                // BRANCH NAME
                if ($db->getSchemaBuilder()->hasTable('branches')) {
                    $query->leftJoin(
                        'branches',
                        'activity_logs.branch_id',
                        '=',
                        'branches.id'
                    );

                    $query->addSelect('branches.branch_name as branch_name');
                }

                // SEARCH
                if ($filters['search'] !== '') {
                    $search = $filters['search'];

                    $query->where(function ($subQuery) use ($search) {
                        $subQuery
                            ->where('activity_logs.description', 'like', "%{$search}%")
                            ->orWhere('activity_logs.module', 'like', "%{$search}%")
                            ->orWhere('activity_logs.action', 'like', "%{$search}%")
                            ->orWhere('activity_logs.ip_address', 'like', "%{$search}%");

                        if (Schema::connection('audit_company')->hasTable('users')) {
                            $subQuery->orWhere('users.name', 'like', "%{$search}%");
                        }
                    });
                }

                // MODULE FILTER
                if ($filters['module'] !== '') {
                    $query->where(
                        'activity_logs.module',
                        $filters['module']
                    );
                }

                // ACTION FILTER
                if ($filters['action'] !== '') {
                    $query->where(
                        'activity_logs.action',
                        $filters['action']
                    );
                }

                // DATE FILTERS
                if ($filters['from_date'] !== '') {
                    $query->whereDate(
                        'activity_logs.created_at',
                        '>=',
                        $filters['from_date']
                    );
                }

                if ($filters['to_date'] !== '') {
                    $query->whereDate(
                        'activity_logs.created_at',
                        '<=',
                        $filters['to_date']
                    );
                }

                // FILTER DROPDOWN VALUES
                $modules = $db->table('activity_logs')
                    ->whereNotNull('module')
                    ->distinct()
                    ->orderBy('module')
                    ->pluck('module');

                $actions = $db->table('activity_logs')
                    ->whereNotNull('action')
                    ->distinct()
                    ->orderBy('action')
                    ->pluck('action');

                // PAGINATED AUDIT RECORDS
                $logs = $query
                    ->orderByDesc('activity_logs.created_at')
                    ->orderByDesc('activity_logs.id')
                    ->paginate(20)
                    ->withQueryString();

            } catch (Throwable $e) {

                report($e);

                $connectionError = $e->getMessage();

                $modules = collect();
                $actions = collect();

            } finally {

                // CLOSE TEMPORARY CONNECTION
                DB::purge($connectionName);

                Config::set(
                    "database.connections.{$connectionName}",
                    null
                );
            }

        } else {
            $modules = collect();
            $actions = collect();
        }

        return view('super-admin.audit-logs.index', compact(
            'companies',
            'selectedCompany',
            'companyId',
            'logs',
            'connectionError',
            'filters',
            'modules',
            'actions'
        ));
    }
}
