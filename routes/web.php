
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\BranchInvoiceSequenceController;
use App\Http\Controllers\CompanySettingsController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BranchReportController;
use App\Http\Controllers\ExpenseReportController;
use App\Http\Controllers\StockTransferController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\BranchStockController;

// Public Authentication Routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

});

// Protected Admin Routes
Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Branch Management
    Route::resource('branches', BranchController::class);

    Route::patch('/branches/{branch}/toggle-status', [BranchController::class, 'toggleStatus'])
        ->name('branches.toggle-status');

    // Branch Invoice Series
    Route::get('/branches/{branch}/invoice-sequences',
        [BranchInvoiceSequenceController::class, 'index'])
        ->name('branches.invoice-sequences.index');

    Route::post('/branches/{branch}/invoice-sequences',
        [BranchInvoiceSequenceController::class, 'store'])
        ->name('branches.invoice-sequences.store');

    Route::get('/branches/{branch}/invoice-sequences/{invoiceSequence}/edit',
        [BranchInvoiceSequenceController::class, 'edit'])
        ->name('branches.invoice-sequences.edit');

    Route::put('/branches/{branch}/invoice-sequences/{invoiceSequence}',
        [BranchInvoiceSequenceController::class, 'update'])
        ->name('branches.invoice-sequences.update');

    Route::delete('/branches/{branch}/invoice-sequences/{invoiceSequence}',
        [BranchInvoiceSequenceController::class, 'destroy'])
        ->name('branches.invoice-sequences.destroy');

    // Company Settings
    Route::get('/settings/company', [CompanySettingsController::class, 'edit'])
        ->name('settings.company.edit');

    Route::put('/settings/company', [CompanySettingsController::class, 'update'])
        ->name('settings.company.update');

    // Staff Management
Route::resource('staff', StaffController::class)->except(['show']);

});

    // Product Management
    Route::resource('products', ProductController::class);

// Branch-wise Stock
Route::get('/inventory/stock', [BranchStockController::class, 'index'])
    ->name('inventory.stock.index');

    // Stock Movement History
Route::get('/inventory/stock-movements', [StockMovementController::class, 'index'])
    ->name('inventory.stock-movements.index');
    

  // Stock Adjustment Management
Route::resource('inventory/adjustments', StockAdjustmentController::class)
    ->only(['index', 'create', 'store', 'show'])
    ->names('inventory.adjustments');

Route::post(
    '/inventory/adjustments/{adjustment}/approve',
    [StockAdjustmentController::class, 'approve']
)->name('inventory.adjustments.approve');


// Stock Transfer Management
Route::resource('inventory/transfers', StockTransferController::class)
    ->only(['index', 'create', 'store', 'show'])
    ->names('inventory.transfers');

Route::post(
    '/inventory/transfers/{transfer}/approve',
    [StockTransferController::class, 'approve']
)->name('inventory.transfers.approve');

Route::post(
    '/inventory/transfers/{transfer}/dispatch',
    [StockTransferController::class, 'dispatch']
)->name('inventory.transfers.dispatch');

Route::post(
    '/inventory/transfers/{transfer}/receive',
    [StockTransferController::class, 'receive']
)->name('inventory.transfers.receive');

// Branch-wise Sales Report
Route::get('/reports/sales', [SalesReportController::class, 'index'])
    ->name('reports.sales.index');

    Route::get('/reports/expenses', [ExpenseReportController::class, 'index'])
    ->name('reports.expenses.index');

    Route::get('/reports/branches', [BranchReportController::class, 'index'])
    ->name('reports.branches.index');