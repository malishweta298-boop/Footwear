
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarcodeController;
use App\Http\Controllers\CashFlowReportController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\InventoryReportController;
use App\Http\Controllers\BranchInvoiceSequenceController;
use App\Http\Controllers\BranchReportController;
use App\Http\Controllers\GstReportController;
use App\Http\Controllers\BranchStockController;
use App\Http\Controllers\CustomerOutstandingReportController;
use App\Http\Controllers\SupplierOutstandingReportController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfitLossReportController;
use App\Http\Controllers\ColourController;
use App\Http\Controllers\CompanySettingsController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\ExpenseReportController;
use App\Http\Controllers\ProductAttributeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\PurchaseReportController;
use App\Http\Controllers\PurchaseReturnController;
use App\Http\Controllers\RetailPosController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\SizeController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\StockTransferController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UnitController;
use Illuminate\Support\Facades\Route;

// Public Authentication Routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

});

// Protected Admin Routes
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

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

    // Product Management
    Route::get('/products/export', [ProductController::class, 'export'])
        ->name('products.export');

    Route::get('/products/import-template', [ProductController::class, 'downloadTemplate'])
        ->name('products.import-template');

    Route::post('/products/import', [ProductController::class, 'import'])
        ->name('products.import');

    Route::resource('products', ProductController::class);

    // Category Management
    Route::resource('categories', CategoryController::class);

    // Brand Management
    Route::resource('brands', BrandController::class);

    // Branch-wise Stock
    Route::get('/inventory/stock', [BranchStockController::class, 'index'])
        ->name('inventory.stock.index');

    // Stock Movement History
    Route::get('/inventory/stock-movements', [StockMovementController::class, 'index'])
        ->name('inventory.stock-movements.index');


        Route::post('/inventory/stock/{stock}/update', [BranchStockController::class, 'updateStock'])
    ->name('inventory.stock.update');

Route::post('/inventory/stock/{stock}/minimum', [BranchStockController::class, 'updateMinimumStock'])
    ->name('inventory.stock.minimum');

    // Stock Adjustment Management
    Route::resource('inventory/adjustments', StockAdjustmentController::class)
        ->only(['index', 'create', 'store', 'show'])
        ->names('inventory.adjustments');

    Route::post('/inventory/adjustments/{adjustment}/approve',
        [StockAdjustmentController::class, 'approve'])
        ->name('inventory.adjustments.approve');

    // Stock Transfer Management
    Route::resource('inventory/transfers', StockTransferController::class)
        ->only(['index', 'create', 'store', 'show'])
        ->names('inventory.transfers');

    Route::post('/inventory/transfers/{transfer}/approve',
        [StockTransferController::class, 'approve'])
        ->name('inventory.transfers.approve');

    Route::post('/inventory/transfers/{transfer}/dispatch',
        [StockTransferController::class, 'dispatch'])
        ->name('inventory.transfers.dispatch');

    Route::post('/inventory/transfers/{transfer}/receive',
        [StockTransferController::class, 'receive'])
        ->name('inventory.transfers.receive');

    // Branch-wise Sales Report
    Route::get('/reports/sales', [SalesReportController::class, 'index'])
        ->name('reports.sales.index');

    // Branch-wise Expense Report
    Route::get('/reports/expenses', [ExpenseReportController::class, 'index'])
        ->name('reports.expenses.index');

    // Branch Reports
    Route::get('/reports/branches', [BranchReportController::class, 'index'])
        ->name('reports.branches.index');

    // Purchase Reports
    Route::get('/reports/purchases', [PurchaseReportController::class, 'index'])
        ->name('reports.purchases.index');

    Route::get('/reports/purchases/supplier-wise', [PurchaseReportController::class, 'supplierWise'])
        ->name('reports.purchases.supplier-wise');

    Route::get('/reports/purchases/returns', [PurchaseReportController::class, 'returns'])
        ->name('reports.purchases.returns');

    Route::get('/reports/purchases/pending-payments', [PurchaseReportController::class, 'pendingPayments'])
        ->name('reports.purchases.pending-payments');
    // Purchase Return Management
    Route::get('/purchase-returns', [PurchaseReturnController::class, 'index'])
        ->name('purchase-returns.index');

    Route::get('/purchase-returns/create', [PurchaseReturnController::class, 'create'])
        ->name('purchase-returns.create');

    Route::post('/purchase-returns', [PurchaseReturnController::class, 'store'])
        ->name('purchase-returns.store');

    Route::get('/purchase-returns/{purchaseReturn}', [PurchaseReturnController::class, 'show'])
        ->name('purchase-returns.show');

    Route::post('/purchase-returns/{purchaseReturn}/complete', [PurchaseReturnController::class, 'complete'])
        ->name('purchase-returns.complete');

});

// Unit Management
Route::resource('units', UnitController::class)->except(['show']);

// Barcode Management
Route::get('/barcodes', [BarcodeController::class, 'index'])
    ->name('barcodes.index');

Route::post('/barcodes/print', [BarcodeController::class, 'print'])
    ->name('barcodes.print');

// Size Management
Route::resource('sizes', SizeController::class)->except(['show']);

// Colour Management
Route::resource('colours', ColourController::class)->except(['show']);

Route::get('/product-attributes', [ProductAttributeController::class, 'index'])
    ->name('product-attributes.index');

// Purchase Management
Route::resource('purchases', PurchaseController::class)
    ->only(['index', 'create', 'store', 'show', 'edit', 'update']);

Route::post('/purchases/{purchase}/receive', [PurchaseController::class, 'receive'])
    ->name('purchases.receive');

Route::post('/purchases/{purchase}/payment', [PurchaseController::class, 'payment'])
    ->name('purchases.payment');

// Supplier Management
Route::resource('suppliers', SupplierController::class);

// Customer Management
Route::resource('customers', CustomerController::class);

// Retail POS Billing
Route::get('/retail-pos', [RetailPosController::class, 'index'])
    ->name('retail-pos.index');

Route::get('/retail-pos/product-lookup', [RetailPosController::class, 'productLookup'])
    ->name('retail-pos.product-lookup');

Route::post('/retail-pos/checkout', [RetailPosController::class, 'checkout'])
    ->name('retail-pos.checkout');

Route::get('/retail-pos/{sale}/invoice', [RetailPosController::class, 'invoice'])
    ->name('retail-pos.invoice');

Route::get('/retail-pos/{sale}/invoice/a4/download', [RetailPosController::class, 'downloadA4Invoice'])
    ->name('retail-pos.invoice.a4.download');

Route::get('/retail-pos/{sale}/invoice/receipt/download', [RetailPosController::class, 'downloadReceiptInvoice'])
    ->name('retail-pos.invoice.receipt.download');

    Route::get(
    '/shared/retail-invoice/{sale}',
    [RetailPosController::class, 'shareA4Invoice']
)
    ->middleware('signed')
    ->name('retail-pos.invoice.a4.share');

// Sales History
Route::get('/sales', [SalesController::class, 'index'])
    ->name('sales.index');


// Inventory Reports
Route::get('/reports/inventory/stock-summary', [InventoryReportController::class, 'stockSummary'])
    ->name('reports.inventory.stock-summary');

    // Inventory Stock Distribution
    Route::get('/reports/inventory/stock-distribution',
        [InventoryReportController::class, 'stockDistribution'])
        ->name('reports.inventory.stock-distribution');

// Inventory Stock Exceptions
Route::get('/reports/inventory/stock-exceptions',
    [InventoryReportController::class, 'stockExceptions'])
    ->name('reports.inventory.stock-exceptions');

    // Financial Reports Dashboard
Route::view('/reports/financial', 'reports.financial.index')
    ->name('reports.financial.index');

    // GST Report
Route::get('/reports/gst', [GstReportController::class, 'index'])
    ->name('reports.financial.gst');

    Route::get('/reports/cash-flow', [CashFlowReportController::class, 'index'])
    ->name('reports.financial.cash-flow');

    Route::get('/reports/profit-loss', [ProfitLossReportController::class, 'index'])
    ->name('reports.financial.profit-loss');

    Route::get('/reports/profit-loss', [ProfitLossReportController::class, 'index'])
    ->name('reports.financial.profit-loss');

    // Customer Outstanding Report
Route::get('/reports/customer-outstanding', [CustomerOutstandingReportController::class, 'index'])
    ->name('reports.financial.customer-outstanding');

    Route::get('/reports/supplier-outstanding', [SupplierOutstandingReportController::class, 'index'])
    ->name('reports.financial.supplier-outstanding');