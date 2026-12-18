<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\CentralCompany;
use App\Models\SystemMonitoringHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class SystemMonitoringController extends Controller
{
    public function index(Request $request)
    {
        // 1. PLATFORM OVERVIEW

        $totalCompanies = CentralCompany::count();

        $activeCompanies = CentralCompany::where('status', 'active')->count();

        $inactiveCompanies = $totalCompanies - $activeCompanies;

        $companies = CentralCompany::select(
            'id',
            'company_name',
            'company_code',
            'status',
            'created_at'
        )->orderBy('company_name')->get();

        $selectedCompany = null;
        $companyData = null;
        $companyError = null;

        // 2. HOST INFORMATION

        $diskTotal = @disk_total_space(base_path());
        $diskFree = @disk_free_space(base_path());

        $diskUsed = ($diskTotal !== false && $diskFree !== false)
            ? $diskTotal - $diskFree
            : null;

        $server = [
            'php_version' => PHP_VERSION,
            'memory_limit' => ini_get('memory_limit'),

            'disk_total' => $diskTotal !== false
                ? round($diskTotal / 1073741824, 2)
                : null,

            'disk_free' => $diskFree !== false
                ? round($diskFree / 1073741824, 2)
                : null,

            'disk_usage' => ($diskTotal && $diskUsed !== null)
                ? round(($diskUsed / $diskTotal) * 100, 1)
                : null,
        ];

        $application = [
            'environment' => app()->environment(),
            'debug_mode' => config('app.debug'),
            'queue_driver' => config('queue.default'),
            'cache_driver' => config('cache.default'),
        ];

        // 3. ALERT COLLECTION

        $alerts = [];

        $addAlert = function (
            string $severity,
            string $title,
            string $message,
            string $action
        ) use (&$alerts) {
            $alerts[] = [
                'severity' => $severity,
                'title' => $title,
                'message' => $message,
                'action' => $action,
            ];
        };

        if (
            $application['environment'] === 'production' &&
            $application['debug_mode']
        ) {
            $addAlert(
                'critical',
                'Production Debug Mode Enabled',
                'Debug mode is enabled in the production environment.',
                'Disable debug mode in the application configuration.'
            );
        }

        if (
            $server['disk_usage'] !== null &&
            $server['disk_usage'] >= 85
        ) {
            $addAlert(
                'critical',
                'Host Disk Usage High',
                'Host disk usage has reached ' . $server['disk_usage'] . '%.',
                'Review storage usage and available disk space.'
            );
        }

        // 4. SELECTED COMPANY MONITORING

        $companyId = $request->query('company');

        if ($companyId !== null && $companyId !== '') {

            $selectedCompany = CentralCompany::findOrFail($companyId);

            $connectionName = 'monitoring_company';

            try {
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
                    'options' => [
                        \PDO::ATTR_TIMEOUT => 5,
                    ],
                ]);

                DB::purge($connectionName);

                $db = DB::connection($connectionName);

                $db->getPdo();

                // DATABASE HEALTH

                $databaseInfo = $db->selectOne("
                    SELECT
                        DATABASE() AS database_name,
                        VERSION() AS server_version
                ");

                $databaseSize = $db->selectOne("
                    SELECT
                        COALESCE(SUM(data_length + index_length), 0) AS size_bytes
                    FROM information_schema.tables
                    WHERE table_schema = DATABASE()
                ");

                $databaseDetails = [
                    'database_name' => $databaseInfo->database_name ?? null,
                    'server_version' => $databaseInfo->server_version ?? null,

                    'size_mb' => round(
                        ($databaseSize->size_bytes ?? 0) / 1048576,
                        2
                    ),

                    'size_gb' => round(
                        ($databaseSize->size_bytes ?? 0) / 1073741824,
                        3
                    ),
                ];

                $schema = Schema::connection($connectionName);

                $hasTable = fn ($table) => $schema->hasTable($table);

                $hasColumn = fn ($table, $column) =>
                    $hasTable($table) && $schema->hasColumn($table, $column);

                // USERS

                $totalUsers = $hasTable('users')
                    ? $db->table('users')->count()
                    : null;

                $activeUsers = $hasColumn('users', 'is_active')
                    ? $db->table('users')->where('is_active', 1)->count()
                    : null;

                $inactiveUsers = ($totalUsers !== null && $activeUsers !== null)
                    ? $totalUsers - $activeUsers
                    : null;

                // BRANCHES

                $totalBranches = $hasTable('branches')
                    ? $db->table('branches')->count()
                    : null;

                $activeBranches = $hasColumn('branches', 'is_active')
                    ? $db->table('branches')->where('is_active', 1)->count()
                    : null;

                // PRODUCTS

                $totalProducts = $hasTable('products')
                    ? $db->table('products')->count()
                    : null;

                $activeProducts = $hasColumn('products', 'is_active')
                    ? $db->table('products')->where('is_active', 1)->count()
                    : null;

                // SALES

                $salesQuery = $hasTable('sales')
                    ? $db->table('sales')
                    : null;

                $retailSales = $salesQuery && $hasColumn('sales', 'sale_type')
                    ? (clone $salesQuery)->where('sale_type', 'retail')->count()
                    : null;

                $wholesaleSales = $salesQuery && $hasColumn('sales', 'sale_type')
                    ? (clone $salesQuery)->where('sale_type', 'wholesale')->count()
                    : null;

                // OTHER BUSINESS MODULES

                $purchases = $hasTable('purchases')
                    ? $db->table('purchases')->count()
                    : null;

                $salesReturns = $hasTable('sales_returns')
                    ? $db->table('sales_returns')->count()
                    : null;

                $expenses = $hasTable('expenses')
                    ? $db->table('expenses')->count()
                    : null;

                $suppliers = $hasTable('suppliers')
                    ? $db->table('suppliers')->count()
                    : null;

                $customers = $hasTable('customers')
                    ? $db->table('customers')->count()
                    : null;

                // STOCK TRANSFERS

                $stockTransfers = null;

                if (
                    $hasTable('stock_transfers') &&
                    $hasTable('branches') &&
                    $hasColumn('stock_transfers', 'from_branch_id') &&
                    $hasColumn('stock_transfers', 'to_branch_id')
                ) {
                    $branchQuery = $db->table('branches');

                    $localCompanyId = $hasTable('companies')
                        ? $db->table('companies')->value('id')
                        : null;

                    if (
                        $localCompanyId !== null &&
                        $hasColumn('branches', 'company_id')
                    ) {
                        $branchQuery->where('company_id', $localCompanyId);
                    }

                    $branchIds = $branchQuery->pluck('id');

                    $stockTransfers = $branchIds->isEmpty()
                        ? 0
                        : $db->table('stock_transfers')
                            ->where(function ($query) use ($branchIds) {
                                $query->whereIn('from_branch_id', $branchIds)
                                    ->orWhereIn('to_branch_id', $branchIds);
                            })
                            ->count();
                }

                // RECENT COMPANY ACTIVITY

                $activities = collect();

                if ($hasTable('activity_logs')) {
                    $activities = $db->table('activity_logs')
                        ->orderByDesc('created_at')
                        ->limit(10)
                        ->get();
                }

                // CENTRAL SUBSCRIPTION INFORMATION

                $subscription = DB::connection('super_footwear')
                    ->table('company_subscriptions')
                    ->leftJoin(
                        'subscription_plans',
                        'company_subscriptions.subscription_plan_id',
                        '=',
                        'subscription_plans.id'
                    )
                    ->where(
                        'company_subscriptions.central_company_id',
                        $selectedCompany->id
                    )
                    ->select(
                        'company_subscriptions.*',
                        'subscription_plans.plan_name'
                    )
                    ->latest('company_subscriptions.id')
                    ->first();

                // SAVE COMPANY DATA

                $companyData = [
                    'connected' => true,
                    'database' => $databaseDetails,

                    'total_users' => $totalUsers,
                    'active_users' => $activeUsers,
                    'inactive_users' => $inactiveUsers,

                    'total_branches' => $totalBranches,
                    'active_branches' => $activeBranches,

                    'total_products' => $totalProducts,
                    'active_products' => $activeProducts,

                    'retail_sales' => $retailSales,
                    'wholesale_sales' => $wholesaleSales,

                    'purchases' => $purchases,
                    'stock_transfers' => $stockTransfers,
                    'sales_returns' => $salesReturns,
                    'expenses' => $expenses,
                    'suppliers' => $suppliers,
                    'customers' => $customers,

                    'activities' => $activities,
                    'subscription' => $subscription,
                ];

                // COMPANY HEALTH ALERTS

                if ($activeUsers !== null && $activeUsers === 0) {
                    $addAlert(
                        'warning',
                        'No Active Users',
                        'This company currently has no active user accounts.',
                        'Review the company user accounts.'
                    );
                }

                if ($inactiveUsers !== null && $inactiveUsers > 0) {
                    $addAlert(
                        'reminder',
                        'Inactive User Accounts',
                        $inactiveUsers . ' user account(s) are currently inactive.',
                        'Review inactive user accounts.'
                    );
                }

                if ($activeBranches !== null && $activeBranches === 0) {
                    $addAlert(
                        'warning',
                        'No Active Branches',
                        'This company currently has no active branches.',
                        'Review the company branch configuration.'
                    );
                }

                // SUBSCRIPTION ALERTS

                if (!$subscription) {
                    $addAlert(
                        'warning',
                        'Subscription Not Assigned',
                        'No subscription record was found for this company.',
                        'Review and assign an appropriate subscription plan.'
                    );
                } else {
                    $expiryDate = $subscription->expiry_date
                        ? Carbon::parse($subscription->expiry_date)->startOfDay()
                        : null;

                    $today = Carbon::today();

                    if (
                        $subscription->status === 'expired' ||
                        ($expiryDate && $expiryDate->lt($today))
                    ) {
                        $addAlert(
                            'critical',
                            'Subscription Expired',
                            'The company subscription has expired.',
                            'Review the subscription and renewal status.'
                        );
                    } elseif (
                        $expiryDate &&
                        $expiryDate->betweenIncluded(
                            $today,
                            $today->copy()->addDays(7)
                        )
                    ) {
                        $daysRemaining = $today->diffInDays($expiryDate);

                        $addAlert(
                            'warning',
                            'Subscription Expiring Soon',
                            'The company subscription expires in ' .
                                $daysRemaining . ' day(s).',
                            'Contact the company and review subscription renewal.'
                        );
                    }

                    if ($subscription->payment_status === 'overdue') {
                        $addAlert(
                            'critical',
                            'Subscription Payment Overdue',
                            'The subscription payment is marked overdue.',
                            'Review the billing record and outstanding payment.'
                        );
                    } elseif ($subscription->payment_status === 'pending') {
                        $addAlert(
                            'warning',
                            'Subscription Payment Pending',
                            'The subscription payment is awaiting confirmation.',
                            'Review the pending payment record.'
                        );
                    }
                }

            } catch (\Throwable $e) {
                report($e);

                $companyError = 'Company monitoring data is unavailable. Check the company database connection and configuration.';

                Log::error('COMPANY MONITORING FAILED', [
                    'company_id' => $selectedCompany->id,
                    'error' => $e->getMessage(),
                ]);

                $companyData = [
                    'connected' => false,

                    'database' => [
                        'database_name' => null,
                        'server_version' => null,
                        'size_mb' => null,
                        'size_gb' => null,
                    ],

                    'total_users' => null,
                    'active_users' => null,
                    'inactive_users' => null,

                    'total_branches' => null,
                    'active_branches' => null,

                    'total_products' => null,
                    'active_products' => null,

                    'retail_sales' => null,
                    'wholesale_sales' => null,

                    'purchases' => null,
                    'stock_transfers' => null,
                    'sales_returns' => null,
                    'expenses' => null,
                    'suppliers' => null,
                    'customers' => null,

                    'activities' => collect(),
                    'subscription' => null,
                ];

                $addAlert(
                    'critical',
                    'Company Database Unavailable',
                    'The selected company database could not be accessed.',
                    'Check the company database connection and configuration.'
                );
            } finally {
                DB::purge($connectionName);

                config()->offsetUnset(
                    "database.connections.{$connectionName}"
                );
            }
        }

        // 5. SAVE MONITORING HISTORY

        if ($selectedCompany && is_array($companyData)) {
            try {
                $criticalAlerts = collect($alerts)
                    ->where('severity', 'critical')
                    ->count();

                $warningAlerts = collect($alerts)
                    ->whereIn('severity', ['warning', 'reminder'])
                    ->count();

                $overallStatus = $criticalAlerts > 0
                    ? 'critical'
                    : ($warningAlerts > 0 ? 'warning' : 'healthy');

                SystemMonitoringHistory::create([
                    'central_company_id' => $selectedCompany->id,
                    'overall_status' => $overallStatus,
                    'database_status' => !empty($companyData['connected'])
                        ? 'connected'
                        : 'disconnected',
                    'database_name' => data_get(
                        $companyData,
                        'database.database_name'
                    ),
                    'database_version' => data_get(
                        $companyData,
                        'database.server_version'
                    ),
                    'database_size_mb' => data_get(
                        $companyData,
                        'database.size_mb',
                        0
                    ) ?? 0,
                    'monitoring_details' => [
                        'server' => $server,
                        'application' => $application,
                        'company' => [
                            'total_users' => $companyData['total_users'],
                            'active_users' => $companyData['active_users'],
                            'inactive_users' => $companyData['inactive_users'],
                            'total_branches' => $companyData['total_branches'],
                            'active_branches' => $companyData['active_branches'],
                            'total_products' => $companyData['total_products'],
                            'active_products' => $companyData['active_products'],
                            'retail_sales' => $companyData['retail_sales'],
                            'wholesale_sales' => $companyData['wholesale_sales'],
                            'purchases' => $companyData['purchases'],
                            'stock_transfers' => $companyData['stock_transfers'],
                            'sales_returns' => $companyData['sales_returns'],
                            'expenses' => $companyData['expenses'],
                            'suppliers' => $companyData['suppliers'],
                            'customers' => $companyData['customers'],
                        ],
                        'subscription' => $companyData['subscription']
                            ? (array) $companyData['subscription']
                            : null,
                    ],
                    'alerts' => $alerts,
                    'checked_at' => now(),
                ]);

            } catch (\Throwable $e) {
                Log::error('MONITORING HISTORY SAVE FAILED', [
                    'company_id' => $selectedCompany->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // 6. PLATFORM SUBSCRIPTION ACTIVITY

        $recentActivities = DB::connection('super_footwear')
            ->table('subscription_history')
            ->leftJoin(
                'central_companies',
                'subscription_history.central_company_id',
                '=',
                'central_companies.id'
            )
            ->select(
                'subscription_history.action',
                'subscription_history.remarks',
                'subscription_history.created_at',
                'central_companies.company_name'
            )
            ->latest('subscription_history.created_at')
            ->limit(10)
            ->get();

        // 7. ALERT SUMMARY

        $alertCounts = [
            'critical' => collect($alerts)->where('severity', 'critical')->count(),
            'warning' => collect($alerts)->where('severity', 'warning')->count(),
            'reminder' => collect($alerts)->where('severity', 'reminder')->count(),
            'total' => count($alerts),
        ];

        // 8. MONITORING HISTORY DISPLAY

        $monitoringHistory = collect();

        if ($selectedCompany) {
            $monitoringHistory = SystemMonitoringHistory::where(
                'central_company_id',
                $selectedCompany->id
            )
                ->latest('checked_at')
                ->limit(10)
                ->get();
        }

        // 9. RETURN VIEW

        return view('super-admin.system-monitoring.index', compact(
            'totalCompanies',
            'activeCompanies',
            'inactiveCompanies',
            'companies',
            'selectedCompany',
            'companyData',
            'companyError',
            'recentActivities',
            'server',
            'application',
            'alerts',
            'alertCounts',
            'monitoringHistory'
        ));
    }
}
