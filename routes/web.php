
<?php

use Illuminate\Support\Facades\Route;

// ======================================================
// COMPANY ADMIN CONTROLLER IMPORTS
// ======================================================

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ApprovalRequestController;
use App\Http\Controllers\BarcodeController;
use App\Http\Controllers\CashFlowReportController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\SessionManagementController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\InventoryReportController;
use App\Http\Controllers\BranchInvoiceSequenceController;
use App\Http\Controllers\BranchReportController;
use App\Http\Controllers\WholesaleSalesController;
use App\Http\Controllers\TwoFactorController;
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
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ExpenseReportController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ProductAttributeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BackupController;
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

// ======================================================
// SUPER ADMIN CONTROLLER IMPORTS
// ======================================================

use App\Http\Controllers\SuperAdmin\AuthController as SuperAdminAuthController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\CompanyController as SuperAdminCompanyController;
use App\Http\Controllers\SuperAdmin\SubscriptionDashboardController;
use App\Http\Controllers\SubscriptionUpgradeRequestController;

use App\Http\Controllers\SuperAdmin\SubscriptionPlanController;
use App\Http\Controllers\SuperAdmin\PlanFeatureController;
use App\Http\Controllers\SuperAdmin\CompanySubscriptionController;
use App\Http\Controllers\SuperAdmin\SubscriptionPaymentController;
use App\Http\Controllers\SuperAdmin\SystemSettingController;
use App\Http\Controllers\SuperAdmin\SystemMonitoringController;
use App\Http\Controllers\SuperAdmin\BackupRecoveryController;


// ======================================================
// PUBLIC COMPANY ADMIN AUTHENTICATION
// ======================================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

});


// ======================================================
// TWO-FACTOR AUTHENTICATION
// ======================================================

Route::middleware(['tenant', 'auth'])->group(function () {


    // Secure 2FA re-enrollment
    Route::get('/security/re-enroll', [TwoFactorController::class, 'showReenrollment'])
        ->name('two-factor.reenroll');

    Route::post('/security/re-enroll', [TwoFactorController::class, 'startReenrollment'])
        ->middleware('throttle:5,1')
        ->name('two-factor.reenroll.start');

    Route::get('/security/re-enroll/qr', [TwoFactorController::class, 'showReenrollmentQr'])
        ->name('two-factor.reenroll.qr');

    Route::post('/security/re-enroll/confirm', [TwoFactorController::class, 'confirmReenrollment'])
        ->middleware('throttle:5,1')
        ->name('two-factor.reenroll.confirm');

    Route::get('/security/setup', [TwoFactorController::class, 'showSetup'])
        ->name('two-factor.setup');

    Route::post('/security/setup', [TwoFactorController::class, 'confirmSetup'])
        ->middleware('throttle:5,1')
        ->name('two-factor.confirm');

    Route::get('/security/recovery-codes', [TwoFactorController::class, 'showRecoveryCodes'])
        ->name('two-factor.recovery');

    Route::get('/security/verify', [TwoFactorController::class, 'showChallenge'])
        ->name('two-factor.challenge');

    Route::post('/security/verify', [TwoFactorController::class, 'verifyChallenge'])
        ->middleware('throttle:5,1')
        ->name('two-factor.verify');

});


// ======================================================
// SIGNED PUBLIC RETAIL INVOICE
// ======================================================

Route::get('/shared/retail-invoice/{sale}', [RetailPosController::class, 'shareA4Invoice'])
    ->middleware('signed')
    ->name('retail-pos.invoice.a4.share');


// ======================================================
// COMPANY ADMIN LOGOUT
// ======================================================

Route::middleware(['tenant', 'auth'])->post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// ======================================================
// PROTECTED COMPANY ADMIN APPLICATION
// ======================================================

Route::middleware(['tenant', 'auth', '2fa', 'subscription.modules'])->group(function () {

    // --------------------------------------------------
    // DASHBOARD
    // --------------------------------------------------

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('permission:DASHBOARD_VIEW')
        ->name('dashboard');


        // --------------------------------------------------
// COMPANY ADMIN NOTIFICATIONS
// --------------------------------------------------

Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])
    ->name('notifications.index');

Route::patch('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])
    ->name('notifications.read');

Route::patch('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])
    ->name('notifications.read-all');

    // --------------------------------------------------
    // BRANCH MANAGEMENT
    // --------------------------------------------------

    Route::get('/branches', [BranchController::class, 'index'])
        ->middleware('permission:BRANCHES_VIEW')
        ->name('branches.index');

    Route::get('/branches/create', [BranchController::class, 'create'])
        ->middleware('permission:BRANCHES_CREATE')
        ->name('branches.create');

    Route::post('/branches', [BranchController::class, 'store'])
        ->middleware('permission:BRANCHES_CREATE')
        ->name('branches.store');

    Route::get('/branches/{branch}', [BranchController::class, 'show'])
        ->middleware('permission:BRANCHES_VIEW')
        ->name('branches.show');

    Route::get('/branches/{branch}/edit', [BranchController::class, 'edit'])
        ->middleware('permission:BRANCHES_EDIT')
        ->name('branches.edit');

    Route::put('/branches/{branch}', [BranchController::class, 'update'])
        ->middleware('permission:BRANCHES_EDIT')
        ->name('branches.update');

    Route::patch('/branches/{branch}', [BranchController::class, 'update'])
        ->middleware('permission:BRANCHES_EDIT')
        ->name('branches.update.patch');

    Route::delete('/branches/{branch}', [BranchController::class, 'destroy'])
        ->middleware('permission:BRANCHES_DELETE')
        ->name('branches.destroy');

    Route::patch('/branches/{branch}/toggle-status', [BranchController::class, 'toggleStatus'])
        ->middleware('permission:BRANCHES_EDIT')
        ->name('branches.toggle-status');


    // --------------------------------------------------
    // BRANCH INVOICE SERIES
    // --------------------------------------------------

    Route::get('/branches/{branch}/invoice-sequences', [BranchInvoiceSequenceController::class, 'index'])
        ->middleware('permission:BRANCHES_VIEW')
        ->name('branches.invoice-sequences.index');

    Route::post('/branches/{branch}/invoice-sequences', [BranchInvoiceSequenceController::class, 'store'])
        ->middleware('permission:BRANCHES_EDIT')
        ->name('branches.invoice-sequences.store');

    Route::get('/branches/{branch}/invoice-sequences/{invoiceSequence}/edit', [BranchInvoiceSequenceController::class, 'edit'])
        ->middleware('permission:BRANCHES_EDIT')
        ->name('branches.invoice-sequences.edit');

    Route::put('/branches/{branch}/invoice-sequences/{invoiceSequence}', [BranchInvoiceSequenceController::class, 'update'])
        ->middleware('permission:BRANCHES_EDIT')
        ->name('branches.invoice-sequences.update');

    Route::delete('/branches/{branch}/invoice-sequences/{invoiceSequence}', [BranchInvoiceSequenceController::class, 'destroy'])
        ->middleware('permission:BRANCHES_EDIT')
        ->name('branches.invoice-sequences.destroy');


    // --------------------------------------------------
    // COMPANY SETTINGS
    // --------------------------------------------------

    Route::get('/settings/company', [CompanySettingsController::class, 'edit'])
        ->middleware('permission:COMPANY_SETTINGS_VIEW')
        ->name('settings.company.edit');

    Route::put('/settings/company', [CompanySettingsController::class, 'update'])
        ->middleware('permission:COMPANY_SETTINGS_EDIT')
        ->name('settings.company.update');


    // --------------------------------------------------
    // PERSONAL SECURITY SETTINGS
    // --------------------------------------------------

    Route::get('/settings/security', [TwoFactorController::class, 'showSecuritySettings'])
        ->name('settings.security');

    Route::post('/settings/security/enable', [TwoFactorController::class, 'startSetup'])
        ->middleware('throttle:5,1')
        ->name('settings.security.enable');

    Route::post('/settings/security/disable', [TwoFactorController::class, 'disable'])
        ->middleware('throttle:5,1')
        ->name('settings.security.disable');


    // --------------------------------------------------
    // BACKUP MANAGEMENT
    // --------------------------------------------------

    Route::get('/settings/backups', [BackupController::class, 'index'])
        ->middleware('permission:BACKUP_MANAGEMENT_VIEW')
        ->name('backups.index');

    Route::post('/settings/backups', [BackupController::class, 'store'])
        ->middleware('permission:BACKUP_MANAGEMENT_CREATE')
        ->name('backups.store');

    Route::delete('/settings/backups/bulk-delete', [BackupController::class, 'bulkDestroy'])
        ->middleware('permission:BACKUP_MANAGEMENT_DELETE')
        ->name('backups.bulk-destroy');

    Route::get('/settings/backups/{backup}/download', [BackupController::class, 'download'])
        ->middleware('permission:BACKUP_MANAGEMENT_VIEW')
        ->name('backups.download');

    Route::delete('/settings/backups/{backup}', [BackupController::class, 'destroy'])
        ->middleware('permission:BACKUP_MANAGEMENT_DELETE')
        ->name('backups.destroy');

    Route::post('/settings/backups/{backup}/restore', [BackupController::class, 'restore'])
        ->middleware('permission:BACKUP_MANAGEMENT_DELETE')
        ->name('backups.restore');

    Route::put('/settings/backups/settings', [BackupController::class, 'updateSettings'])
        ->middleware('permission:BACKUP_SETTINGS_EDIT')
        ->name('backups.settings.update');

// --------------------------------------------------
    // STAFF MANAGEMENT
    // --------------------------------------------------

    Route::get('/staff', [StaffController::class, 'index'])
        ->middleware('permission:USER_MANAGEMENT_VIEW')
        ->name('staff.index');

    Route::get('/staff/create', [StaffController::class, 'create'])
        ->middleware('permission:USER_MANAGEMENT_CREATE')
        ->name('staff.create');

    Route::post('/staff', [StaffController::class, 'store'])
        ->middleware('permission:USER_MANAGEMENT_CREATE')
        ->name('staff.store');

    Route::get('/staff/{staff}/edit', [StaffController::class, 'edit'])
        ->middleware('permission:USER_MANAGEMENT_EDIT')
        ->name('staff.edit');

    Route::put('/staff/{staff}', [StaffController::class, 'update'])
        ->middleware('permission:USER_MANAGEMENT_EDIT')
        ->name('staff.update');

    Route::delete('/staff/bulk-delete', [StaffController::class, 'bulkDestroy'])
        ->middleware('permission:USER_MANAGEMENT_DELETE')
        ->name('staff.bulkDestroy');

    Route::delete('/staff/{staff}', [StaffController::class, 'destroy'])
        ->middleware('permission:USER_MANAGEMENT_DELETE')
        ->name('staff.destroy');


    // --------------------------------------------------
    // PRODUCT MANAGEMENT
    // --------------------------------------------------

    Route::get('/products/export', [ProductController::class, 'export'])
        ->middleware('permission:PRODUCTS_VIEW')
        ->name('products.export');

    Route::get('/products/import-template', [ProductController::class, 'downloadTemplate'])
        ->middleware('permission:PRODUCTS_CREATE')
        ->name('products.import-template');

    Route::post('/products/import', [ProductController::class, 'import'])
        ->middleware('permission:PRODUCTS_CREATE')
        ->name('products.import');

    Route::get('/products', [ProductController::class, 'index'])
        ->middleware('permission:PRODUCTS_VIEW')
        ->name('products.index');

    Route::get('/products/create', [ProductController::class, 'create'])
        ->middleware('permission:PRODUCTS_CREATE')
        ->name('products.create');

    Route::post('/products', [ProductController::class, 'store'])
        ->middleware('permission:PRODUCTS_CREATE')
        ->name('products.store');

    Route::get('/products/{product}', [ProductController::class, 'show'])
        ->middleware('permission:PRODUCTS_VIEW')
        ->name('products.show');

    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
        ->middleware('permission:PRODUCTS_EDIT')
        ->name('products.edit');

    Route::put('/products/{product}', [ProductController::class, 'update'])
        ->middleware('permission:PRODUCTS_EDIT')
        ->name('products.update');

    Route::patch('/products/{product}', [ProductController::class, 'update'])
        ->middleware('permission:PRODUCTS_EDIT')
        ->name('products.update.patch');

    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->middleware('permission:PRODUCTS_DELETE')
        ->name('products.destroy');


    // --------------------------------------------------
    // CATEGORY & BRAND MANAGEMENT
    // --------------------------------------------------

    Route::resource('categories', CategoryController::class)
        ->middlewareFor(['index', 'show'], 'permission:PRODUCTS_VIEW')
        ->middlewareFor(['create', 'store'], 'permission:PRODUCTS_CREATE')
        ->middlewareFor(['edit', 'update'], 'permission:PRODUCTS_EDIT')
        ->middlewareFor('destroy', 'permission:PRODUCTS_DELETE');

    Route::resource('brands', BrandController::class)
        ->middlewareFor(['index', 'show'], 'permission:PRODUCTS_VIEW')
        ->middlewareFor(['create', 'store'], 'permission:PRODUCTS_CREATE')
        ->middlewareFor(['edit', 'update'], 'permission:PRODUCTS_EDIT')
        ->middlewareFor('destroy', 'permission:PRODUCTS_DELETE');


    // --------------------------------------------------
    // BRANCH-WISE STOCK
    // --------------------------------------------------

    Route::get('/inventory/stock', [BranchStockController::class, 'index'])
        ->middleware('permission:INVENTORY_VIEW')
        ->name('inventory.stock.index');

    Route::get('/inventory/stock-movements', [StockMovementController::class, 'index'])
        ->middleware('permission:INVENTORY_VIEW')
        ->name('inventory.stock-movements.index');

    Route::post('/inventory/stock/{stock}/update', [BranchStockController::class, 'updateStock'])
        ->middleware('permission:INVENTORY_VIEW')
        ->name('inventory.stock.update');

    Route::post('/inventory/stock/{stock}/minimum', [BranchStockController::class, 'updateMinimumStock'])
        ->middleware('permission:INVENTORY_MANAGE_MINIMUM_STOCK')
        ->name('inventory.stock.minimum');


    // --------------------------------------------------
    // STOCK ADJUSTMENTS
    // --------------------------------------------------

    Route::get('/inventory/adjustments', [StockAdjustmentController::class, 'index'])
        ->middleware('permission:STOCK_ADJUSTMENTS_VIEW')
        ->name('inventory.adjustments.index');

    Route::get('/inventory/adjustments/create', [StockAdjustmentController::class, 'create'])
        ->middleware('permission:STOCK_ADJUSTMENTS_CREATE')
        ->name('inventory.adjustments.create');

    Route::post('/inventory/adjustments', [StockAdjustmentController::class, 'store'])
        ->middleware('permission:STOCK_ADJUSTMENTS_CREATE')
        ->name('inventory.adjustments.store');

    Route::get('/inventory/adjustments/{adjustment}', [StockAdjustmentController::class, 'show'])
        ->middleware('permission:STOCK_ADJUSTMENTS_VIEW')
        ->name('inventory.adjustments.show');

    Route::post('/inventory/adjustments/{adjustment}/approve', [StockAdjustmentController::class, 'approve'])
        ->middleware('permission:STOCK_ADJUSTMENTS_APPROVE')
        ->name('inventory.adjustments.approve');


    // --------------------------------------------------
    // STOCK TRANSFERS
    // --------------------------------------------------

    Route::get('/inventory/transfers', [StockTransferController::class, 'index'])
        ->middleware('permission:INVENTORY_VIEW')
        ->name('inventory.transfers.index');

    Route::get('/inventory/transfers/create', [StockTransferController::class, 'create'])
        ->middleware('permission:INVENTORY_TRANSFER_STOCK')
        ->name('inventory.transfers.create');

    Route::post('/inventory/transfers', [StockTransferController::class, 'store'])
        ->middleware('permission:INVENTORY_TRANSFER_STOCK')
        ->name('inventory.transfers.store');

    Route::get('/inventory/transfers/{transfer}', [StockTransferController::class, 'show'])
        ->middleware('permission:INVENTORY_VIEW')
        ->name('inventory.transfers.show');

    Route::post('/inventory/transfers/{transfer}/approve', [StockTransferController::class, 'approve'])
        ->middleware('permission:INVENTORY_TRANSFER_STOCK')
        ->name('inventory.transfers.approve');

    Route::post('/inventory/transfers/{transfer}/dispatch', [StockTransferController::class, 'dispatch'])
        ->middleware('permission:INVENTORY_TRANSFER_STOCK')
        ->name('inventory.transfers.dispatch');

    Route::post('/inventory/transfers/{transfer}/receive', [StockTransferController::class, 'receive'])
        ->middleware('permission:INVENTORY_TRANSFER_STOCK')
        ->name('inventory.transfers.receive');


    // --------------------------------------------------
    // REPORTS
    // --------------------------------------------------

    Route::get('/reports/sales', [SalesReportController::class, 'index'])
        ->middleware('permission:REPORTS_VIEW')
        ->name('reports.sales.index');

    Route::get('/reports/expenses', [ExpenseReportController::class, 'index'])
        ->middleware('permission:REPORTS_VIEW')
        ->name('reports.expenses.index');

    Route::get('/reports/branches', [BranchReportController::class, 'index'])
        ->middleware('permission:REPORTS_VIEW')
        ->name('reports.branches.index');

    Route::get('/reports/purchases', [PurchaseReportController::class, 'index'])
        ->middleware('permission:REPORTS_VIEW')
        ->name('reports.purchases.index');

    Route::get('/reports/purchases/supplier-wise', [PurchaseReportController::class, 'supplierWise'])
        ->middleware('permission:REPORTS_VIEW')
        ->name('reports.purchases.supplier-wise');

    Route::get('/reports/purchases/returns', [PurchaseReportController::class, 'returns'])
        ->middleware('permission:REPORTS_VIEW')
        ->name('reports.purchases.returns');

    Route::get('/reports/purchases/pending-payments', [PurchaseReportController::class, 'pendingPayments'])
        ->middleware('permission:REPORTS_VIEW')
        ->name('reports.purchases.pending-payments');


    // --------------------------------------------------
    // PURCHASE RETURNS
    // --------------------------------------------------

    Route::get('/purchase-returns', [PurchaseReturnController::class, 'index'])
        ->middleware('permission:PURCHASE_RETURNS_VIEW')
        ->name('purchase-returns.index');

    Route::get('/purchase-returns/create', [PurchaseReturnController::class, 'create'])
        ->middleware('permission:PURCHASE_RETURNS_CREATE')
        ->name('purchase-returns.create');

    Route::post('/purchase-returns', [PurchaseReturnController::class, 'store'])
        ->middleware('permission:PURCHASE_RETURNS_CREATE')
        ->name('purchase-returns.store');

    Route::get('/purchase-returns/{purchaseReturn}', [PurchaseReturnController::class, 'show'])
        ->middleware('permission:PURCHASE_RETURNS_VIEW')
        ->name('purchase-returns.show');

    Route::post('/purchase-returns/{purchaseReturn}/complete', [PurchaseReturnController::class, 'complete'])
        ->middleware('permission:PURCHASE_RETURNS_APPROVE')
        ->name('purchase-returns.complete');


    // --------------------------------------------------
    // EXPENSE MANAGEMENT
    // --------------------------------------------------

    Route::get('/expenses', [ExpenseController::class, 'index'])
        ->middleware('permission:EXPENSES_VIEW')
        ->name('expenses.index');

    Route::get('/expenses/create', [ExpenseController::class, 'create'])
        ->middleware('permission:EXPENSES_CREATE')
        ->name('expenses.create');

    Route::post('/expenses', [ExpenseController::class, 'store'])
        ->middleware('permission:EXPENSES_CREATE')
        ->name('expenses.store');

    Route::get('/expenses/{expense}', [ExpenseController::class, 'show'])
        ->middleware('permission:EXPENSES_VIEW')
        ->name('expenses.show');

    Route::get('/expenses/{expense}/edit', [ExpenseController::class, 'edit'])
        ->middleware('permission:EXPENSES_EDIT')
        ->name('expenses.edit');

    Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])
        ->middleware('permission:EXPENSES_EDIT')
        ->name('expenses.update');

    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])
        ->middleware('permission:EXPENSES_DELETE')
        ->name('expenses.destroy');

    Route::post('/expenses/{expense}/approve', [ExpenseController::class, 'approve'])
        ->middleware('permission:EXPENSES_APPROVE')
        ->name('expenses.approve');

    Route::post('/expenses/{expense}/cancel', [ExpenseController::class, 'cancel'])
        ->middleware('permission:EXPENSES_APPROVE')
        ->name('expenses.cancel');


    // --------------------------------------------------
    // UNIT MANAGEMENT
    // --------------------------------------------------

    Route::resource('units', UnitController::class)
        ->except(['show'])
        ->middlewareFor('index', 'permission:PRODUCTS_VIEW')
        ->middlewareFor(['create', 'store'], 'permission:PRODUCTS_CREATE')
        ->middlewareFor(['edit', 'update'], 'permission:PRODUCTS_EDIT')
        ->middlewareFor('destroy', 'permission:PRODUCTS_DELETE');


    // --------------------------------------------------
    // BARCODE MANAGEMENT
    // --------------------------------------------------

 // BARCODE MANAGEMENT
// --------------------------------------------------

Route::get('/barcodes', [BarcodeController::class, 'index'])
    ->middleware('permission:BARCODE_MANAGEMENT_VIEW')
    ->name('barcodes.index');

Route::post('/barcodes/print', [BarcodeController::class, 'print'])
    ->middleware('permission:BARCODE_MANAGEMENT_PRINT')
    ->name('barcodes.print');


    // --------------------------------------------------
    // SIZE MANAGEMENT
    // --------------------------------------------------

    Route::resource('sizes', SizeController::class)
        ->except(['show'])
        ->middlewareFor('index', 'permission:PRODUCTS_VIEW')
        ->middlewareFor(['create', 'store'], 'permission:PRODUCTS_CREATE')
        ->middlewareFor(['edit', 'update'], 'permission:PRODUCTS_EDIT')
        ->middlewareFor('destroy', 'permission:PRODUCTS_DELETE');


    // --------------------------------------------------
    // COLOUR MANAGEMENT
    // --------------------------------------------------

    Route::resource('colours', ColourController::class)
        ->except(['show'])
        ->middlewareFor('index', 'permission:PRODUCTS_VIEW')
        ->middlewareFor(['create', 'store'], 'permission:PRODUCTS_CREATE')
        ->middlewareFor(['edit', 'update'], 'permission:PRODUCTS_EDIT')
        ->middlewareFor('destroy', 'permission:PRODUCTS_DELETE');


    // --------------------------------------------------
    // PRODUCT ATTRIBUTES
    // --------------------------------------------------

    Route::get('/product-attributes', [ProductAttributeController::class, 'index'])
        ->middleware('permission:PRODUCTS_VIEW')
        ->name('product-attributes.index');


    // --------------------------------------------------
    // PURCHASE MANAGEMENT
    // --------------------------------------------------

    Route::resource('purchases', PurchaseController::class)
        ->only(['index', 'create', 'store', 'show', 'edit', 'update'])
        ->middlewareFor(['index', 'show'], 'permission:PURCHASES_VIEW')
        ->middlewareFor(['create', 'store'], 'permission:PURCHASES_CREATE')
        ->middlewareFor(['edit', 'update'], 'permission:PURCHASES_EDIT');

    Route::post('/purchases/{purchase}/receive', [PurchaseController::class, 'receive'])
        ->middleware('permission:PURCHASES_RECEIVE_STOCK')
        ->name('purchases.receive');

    Route::post('/purchases/{purchase}/payment', [PurchaseController::class, 'payment'])
        ->middleware('permission:PURCHASES_EDIT')
        ->name('purchases.payment');


    // --------------------------------------------------
    // SUPPLIER MANAGEMENT
    // --------------------------------------------------

    Route::resource('suppliers', SupplierController::class)
        ->middlewareFor(['index', 'show'], 'permission:SUPPLIERS_VIEW')
        ->middlewareFor(['create', 'store'], 'permission:SUPPLIERS_CREATE')
        ->middlewareFor(['edit', 'update'], 'permission:SUPPLIERS_EDIT')
        ->middlewareFor('destroy', 'permission:SUPPLIERS_DELETE');


    // --------------------------------------------------
    // CUSTOMER MANAGEMENT
    // --------------------------------------------------

    Route::resource('customers', CustomerController::class)
        ->middlewareFor(['index', 'show'], 'permission:CUSTOMERS_VIEW')
        ->middlewareFor(['create', 'store'], 'permission:CUSTOMERS_CREATE')
        ->middlewareFor(['edit', 'update'], 'permission:CUSTOMERS_EDIT')
        ->middlewareFor('destroy', 'permission:CUSTOMERS_DELETE');


    // --------------------------------------------------
    // RETAIL POS
    // --------------------------------------------------

    Route::get('/retail-pos', [RetailPosController::class, 'index'])
        ->middleware('permission:RETAIL_POS_VIEW')
        ->name('retail-pos.index');

    Route::get('/retail-pos/product-lookup', [RetailPosController::class, 'productLookup'])
        ->middleware('permission:RETAIL_POS_VIEW')
        ->name('retail-pos.product-lookup');

    Route::post('/retail-pos/checkout', [RetailPosController::class, 'checkout'])
        ->middleware([
            'permission:RETAIL_POS_CREATE_SALE',
            'permission:RETAIL_POS_ACCEPT_PAYMENT',
        ])
        ->name('retail-pos.checkout');

    Route::get('/retail-pos/{sale}/invoice', [RetailPosController::class, 'invoice'])
        ->middleware('permission:RETAIL_POS_VIEW')
        ->name('retail-pos.invoice');

    Route::get('/retail-pos/{sale}/invoice/a4/download', [RetailPosController::class, 'downloadA4Invoice'])
        ->middleware('permission:RETAIL_POS_VIEW')
        ->name('retail-pos.invoice.a4.download');

    Route::get('/retail-pos/{sale}/invoice/receipt/download', [RetailPosController::class, 'downloadReceiptInvoice'])
        ->middleware('permission:RETAIL_POS_VIEW')
        ->name('retail-pos.invoice.receipt.download');


    // --------------------------------------------------
    // WHOLESALE SALES
    // --------------------------------------------------

    Route::get('/wholesale-sales', [WholesaleSalesController::class, 'index'])
        ->middleware('permission:WHOLESALE_SALES_VIEW')
        ->name('wholesale-sales.index');

    Route::get('/wholesale-sales/product-lookup', [WholesaleSalesController::class, 'productLookup'])
        ->middleware('permission:WHOLESALE_SALES_VIEW')
        ->name('wholesale-sales.product-lookup');

    Route::post('/wholesale-sales/checkout', [WholesaleSalesController::class, 'checkout'])
        ->middleware('permission:WHOLESALE_SALES_CREATE')
        ->name('wholesale-sales.checkout');

    Route::get('/wholesale-sales/{sale}/invoice', [WholesaleSalesController::class, 'invoice'])
        ->middleware('permission:WHOLESALE_SALES_VIEW')
        ->name('wholesale-sales.invoice');

    Route::get('/wholesale-sales/category-lookup', [WholesaleSalesController::class, 'categoryLookup'])
        ->middleware('permission:WHOLESALE_SALES_VIEW')
        ->name('wholesale-sales.category-lookup');


    // --------------------------------------------------
    // SALES HISTORY
    // --------------------------------------------------

    Route::get('/sales', [SalesController::class, 'index'])
        ->middleware('permission:RETAIL_POS_VIEW')
        ->name('sales.index');


    // --------------------------------------------------
    // INVENTORY REPORTS
    // --------------------------------------------------

    Route::get('/reports/inventory/stock-summary', [InventoryReportController::class, 'stockSummary'])
        ->middleware('permission:REPORTS_VIEW')
        ->name('reports.inventory.stock-summary');

    Route::get('/reports/inventory/stock-distribution', [InventoryReportController::class, 'stockDistribution'])
        ->middleware('permission:REPORTS_VIEW')
        ->name('reports.inventory.stock-distribution');

    Route::get('/reports/inventory/stock-exceptions', [InventoryReportController::class, 'stockExceptions'])
        ->middleware('permission:REPORTS_VIEW')
        ->name('reports.inventory.stock-exceptions');


    // --------------------------------------------------
    // FINANCIAL REPORTS
    // --------------------------------------------------

    Route::view('/reports/financial', 'reports.financial.index')
        ->middleware('permission:REPORTS_VIEW')
        ->name('reports.financial.index');

    Route::get('/reports/gst', [GstReportController::class, 'index'])
        ->middleware('permission:REPORTS_VIEW')
        ->name('reports.financial.gst');
    // --------------------------------------------------
    // GST MANAGEMENT - HSN MASTER
    // --------------------------------------------------
// --------------------------------------------------
// GST MANAGEMENT - HSN MASTER
// --------------------------------------------------

Route::prefix('gst/hsn')
    ->name('gst.hsn.')
    ->group(function () {

        Route::get('/', [\App\Http\Controllers\HsnTaxMasterController::class, 'index'])
            ->middleware('permission:GST_MANAGEMENT_VIEW')
            ->name('index');

        Route::post('/', [\App\Http\Controllers\HsnTaxMasterController::class, 'store'])
            ->middleware('permission:GST_MANAGEMENT_CREATE')
            ->name('store');

        Route::put('/{hsnCode}', [\App\Http\Controllers\HsnTaxMasterController::class, 'update'])
            ->middleware('permission:GST_MANAGEMENT_EDIT')
            ->name('update');

        Route::patch('/{hsnCode}/status', [\App\Http\Controllers\HsnTaxMasterController::class, 'toggleStatus'])
            ->middleware('permission:GST_MANAGEMENT_EDIT')
            ->name('toggle-status');
    });


// --------------------------------------------------
// GST MANAGEMENT - TAX CONFIGURATION
// --------------------------------------------------

Route::prefix('gst/tax-configuration')
    ->name('gst.tax-configuration.')
    ->group(function () {

        Route::get('/', [\App\Http\Controllers\TaxConfigurationController::class, 'index'])
            ->middleware('permission:GST_MANAGEMENT_VIEW')
            ->name('index');

        Route::post('/', [\App\Http\Controllers\TaxConfigurationController::class, 'store'])
            ->middleware('permission:GST_MANAGEMENT_CREATE')
            ->name('store');

        Route::put('/{taxRate}', [\App\Http\Controllers\TaxConfigurationController::class, 'update'])
            ->middleware('permission:GST_MANAGEMENT_EDIT')
            ->name('update');

        Route::patch('/{taxRate}/status', [\App\Http\Controllers\TaxConfigurationController::class, 'toggleStatus'])
            ->middleware('permission:GST_MANAGEMENT_EDIT')
            ->name('toggle-status');
    });


    // --------------------------------------------------
    // GST MANAGEMENT - TAX CONFIGURATION
    // --------------------------------------------------

    Route::prefix('gst/tax-configuration')
        ->name('gst.tax-configuration.')
        ->group(function () {

            Route::get('/', [\App\Http\Controllers\TaxConfigurationController::class, 'index'])
                ->middleware('permission:PRODUCTS_VIEW')
                ->name('index');

            Route::post('/', [\App\Http\Controllers\TaxConfigurationController::class, 'store'])
                ->middleware('permission:PRODUCTS_CREATE')
                ->name('store');

            Route::put('/{taxRate}', [\App\Http\Controllers\TaxConfigurationController::class, 'update'])
                ->middleware('permission:PRODUCTS_EDIT')
                ->name('update');

            Route::patch('/{taxRate}/status', [\App\Http\Controllers\TaxConfigurationController::class, 'toggleStatus'])
                ->middleware('permission:PRODUCTS_EDIT')
                ->name('toggle-status');
        });

    Route::get('/reports/cash-flow', [CashFlowReportController::class, 'index'])
        ->middleware('permission:REPORTS_VIEW')
        ->name('reports.financial.cash-flow');

    Route::get('/reports/profit-loss', [ProfitLossReportController::class, 'index'])
        ->middleware('permission:REPORTS_VIEW')
        ->name('reports.financial.profit-loss');

    Route::get('/reports/customer-outstanding', [CustomerOutstandingReportController::class, 'index'])
        ->middleware('permission:REPORTS_VIEW')
        ->name('reports.financial.customer-outstanding');

    Route::get('/reports/supplier-outstanding', [SupplierOutstandingReportController::class, 'index'])
        ->middleware('permission:REPORTS_VIEW')
        ->name('reports.financial.supplier-outstanding');


    // --------------------------------------------------
    // REPORTS DASHBOARD
    // --------------------------------------------------

    Route::get('/reports', function () {
        return view('reports.index');
    })
        ->middleware('permission:REPORTS_VIEW')
        ->name('reports.index');


    // --------------------------------------------------
    // ROLES & PERMISSIONS
    // --------------------------------------------------

    Route::resource('roles', RoleController::class)
        ->except(['show'])
        ->middlewareFor('index', 'permission:ROLES_PERMISSIONS_VIEW')
        ->middlewareFor('create', 'permission:ROLES_PERMISSIONS_CREATE')
        ->middlewareFor('store', [
            'permission:ROLES_PERMISSIONS_CREATE',
            'permission:ROLES_PERMISSIONS_MANAGE_PERMISSIONS',
        ])
        ->middlewareFor('edit', 'permission:ROLES_PERMISSIONS_EDIT')
        ->middlewareFor('update', [
            'permission:ROLES_PERMISSIONS_EDIT',
            'permission:ROLES_PERMISSIONS_MANAGE_PERMISSIONS',
        ])
        ->middlewareFor('destroy', 'permission:ROLES_PERMISSIONS_DELETE');


    // --------------------------------------------------
    // ACTIVITY LOGS
    // --------------------------------------------------

    Route::get('/activity-logs', [ActivityLogController::class, 'index'])
        ->middleware('permission:ACTIVITY_LOGS_VIEW')
        ->name('activity-logs.index');

});


// ======================================================
// ======================================================
// SUBSCRIPTION UPGRADE REQUEST
// Accessible when subscription modules are blocked
// ======================================================

Route::middleware(['tenant', 'auth', '2fa'])->group(function () {
    Route::post('/subscription-upgrade-requests', [
        \App\Http\Controllers\SubscriptionUpgradeRequestController::class,
        'store'
    ])->name('subscription-upgrade-requests.store');
});
// ADDITIONAL COMPANY ADMIN ROUTES
// ======================================================

Route::middleware(['auth', '2fa'])->group(function () {

    // Session Management

    Route::get('/session-management', [SessionManagementController::class, 'index'])
        ->middleware('permission:ACTIVITY_LOGS_VIEW')
        ->name('session-management.index');

    Route::delete('/session-management/{sessionId}', [SessionManagementController::class, 'destroy'])
        ->middleware('permission:ACTIVITY_LOGS_VIEW')
        ->name('session-management.destroy');

    Route::delete('/session-management/user/{userId}', [SessionManagementController::class, 'destroyUser'])
        ->middleware('permission:ACTIVITY_LOGS_VIEW')
        ->name('session-management.user.destroy');


    // Approval Requests
    Route::get('/approval-requests', [ApprovalRequestController::class, 'index'])
        ->middleware('permission:APPROVAL_REQUESTS_VIEW')
        ->name('approval-requests.index');

    Route::post('/approval-requests/{approvalRequest}/approve', [ApprovalRequestController::class, 'approve'])
        ->middleware('permission:APPROVAL_REQUESTS_APPROVE')
        ->name('approval-requests.approve');

    Route::post('/approval-requests/{approvalRequest}/reject', [ApprovalRequestController::class, 'reject'])
        ->middleware('permission:APPROVAL_REQUESTS_REJECT')
        ->name('approval-requests.reject');

});


// ======================================================
// PHP RUNTIME CHECK
// ======================================================

Route::get('/php-runtime-check', function () {
    return response()->json([
        'binary' => PHP_BINARY,
        'sapi' => PHP_SAPI,
        'ini' => php_ini_loaded_file(),
    ]);
});


// ======================================================
// SUPER ADMIN ROUTES
// ======================================================

Route::prefix('super-admin')->name('super-admin.')->group(function () {

    // --------------------------------------------------
    // SUPER ADMIN LOGIN
    // --------------------------------------------------

    Route::middleware('guest:super_admin')->group(function () {

        Route::get('/login', [SuperAdminAuthController::class, 'showLogin'])
            ->name('login');

        Route::post('/login', [SuperAdminAuthController::class, 'login'])
            ->name('login.submit');

    });


    // --------------------------------------------------
    // PROTECTED SUPER ADMIN PAGES
    // --------------------------------------------------

    Route::middleware('auth:super_admin')->group(function () {

        // Dashboard
        Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])
            ->name('dashboard');

        // Logout
        Route::post('/logout', [SuperAdminAuthController::class, 'logout'])
            ->name('logout');


        // --------------------------------------------------
        // COMPANY MANAGEMENT
        // --------------------------------------------------

        Route::get('/companies', [SuperAdminCompanyController::class, 'index'])
            ->name('companies.index');

                 Route::delete('/companies/{company}', [SuperAdminCompanyController::class, 'destroy'])
            ->name('companies.destroy');

        Route::get('/companies/create', [SuperAdminCompanyController::class, 'create'])
            ->name('companies.create');

        Route::post('/companies', [SuperAdminCompanyController::class, 'store'])
            ->name('companies.store');

Route::get('/companies/{company}', [SuperAdminCompanyController::class, 'show'])
    ->name('companies.show');

Route::get('/companies/{company}/edit', [SuperAdminCompanyController::class, 'edit'])
    ->name('companies.edit');

Route::put('/companies/{company}', [SuperAdminCompanyController::class, 'update'])
    ->name('companies.update');


        // --------------------------------------------------
        // SYSTEM SETTINGS
        // --------------------------------------------------

        Route::get('/settings', [SystemSettingController::class, 'index'])
            ->name('settings.index');

        Route::post('/settings', [SystemSettingController::class, 'update'])
            ->name('settings.update');


        // --------------------------------------------------
        // SUBSCRIPTION DASHBOARD
        // --------------------------------------------------

        Route::get('/subscriptions', [SubscriptionDashboardController::class, 'index'])
            ->name('subscriptions.dashboard');


        // --------------------------------------------------
        // SUBSCRIPTION RECORDS
        // --------------------------------------------------

        Route::resource('/subscriptions/records', CompanySubscriptionController::class)
            ->names('subscriptions.records');
            
            // --------------------------------------------------
// RENEWALS & EXPIRY
// --------------------------------------------------

Route::get('/subscriptions/renewals', [
    \App\Http\Controllers\SuperAdmin\SubscriptionRenewalController::class,
    'index'
])->name('subscriptions.renewals.index');

        // --------------------------------------------------
        // PLAN MANAGEMENT
        // --------------------------------------------------

        Route::resource('/subscriptions/plans', SubscriptionPlanController::class)
            ->names('subscriptions.plans');


        // --------------------------------------------------
        // PLAN FEATURES / MODULE ACCESS CONTROL
        // --------------------------------------------------

        Route::get('/subscriptions/features', [PlanFeatureController::class, 'index'])
            ->name('subscriptions.features.index');

        Route::get('/subscriptions/features/{plan}/edit', [PlanFeatureController::class, 'edit'])
            ->name('subscriptions.features.edit');

        Route::put('/subscriptions/features/{plan}', [PlanFeatureController::class, 'update'])
            ->name('subscriptions.features.update');


        // --------------------------------------------------
        // BILLING & PAYMENTS
        // --------------------------------------------------

       Route::get('/billing/payments', [SubscriptionPaymentController::class, 'index'])
    ->name('billing.payments.index');

Route::get('/billing/payments/create', [SubscriptionPaymentController::class, 'create'])
    ->name('billing.payments.create');

Route::post('/billing/payments', [SubscriptionPaymentController::class, 'store'])
    ->name('billing.payments.store');


Route::patch('/billing/payments/{id}/verify', [SubscriptionPaymentController::class, 'verify'])
    ->name('billing.payments.verify');

Route::patch('/billing/payments/{id}/reject', [SubscriptionPaymentController::class, 'reject'])
    ->name('billing.payments.reject');

    Route::get('/billing/payments/pending', [SubscriptionPaymentController::class, 'pending'])
    ->name('billing.payments.pending');

    Route::get('/billing/payments/history', [SubscriptionPaymentController::class, 'history'])
    ->name('billing.payments.history');

    // --------------------------------------------------
// SYSTEM MONITORING
// --------------------------------------------------

Route::get('/system-monitoring', [SystemMonitoringController::class, 'index'])
    ->name('system-monitoring.index');


    // --------------------------------------------------
// AUDIT LOGS
// --------------------------------------------------

Route::get('/audit-logs', [
    \App\Http\Controllers\SuperAdmin\AuditLogController::class,
    'index'
])->name('audit-logs.index');



// Backup & Recovery
Route::get('/backups', [
    \App\Http\Controllers\SuperAdmin\BackupRecoveryController::class,
    'index'
])->name('backups.index');

Route::post('/backups', [
    \App\Http\Controllers\SuperAdmin\BackupRecoveryController::class,
    'store'
])->name('backups.store');

Route::get('/backups/{backup}/download', [
    \App\Http\Controllers\SuperAdmin\BackupRecoveryController::class,
    'download'
])->name('backups.download');

Route::post('/backups/bulk-download', [
    \App\Http\Controllers\SuperAdmin\BackupRecoveryController::class,
    'bulkDownload'
])->name('backups.bulk-download');


Route::post(
    '/backups/verify-password',
    [BackupRecoveryController::class, 'verifyRestorePassword']
)->middleware('throttle:5,1')
 ->name('backups.verify-password');

Route::post('/backups/{backup}/verify', [BackupRecoveryController::class, 'verifyBackup'])
    ->name('backups.verify');

Route::post(
    '/backups/{backup}/restore',
    [BackupRecoveryController::class, 'restore']
)->middleware('throttle:3,1')
 ->name('backups.restore');

    
// --------------------------------------------------
// SUPER ADMIN NOTIFICATIONS
// --------------------------------------------------

    Route::get('/notifications', [
        \App\Http\Controllers\SuperAdmin\NotificationController::class,
        'index'
    ])->name('notifications.index');

    Route::patch('/notifications/{id}/read', [
        \App\Http\Controllers\SuperAdmin\NotificationController::class,
        'markAsRead'
    ])->name('notifications.read');

    Route::patch('/notifications/read-all', [
        \App\Http\Controllers\SuperAdmin\NotificationController::class,
        'markAllAsRead'
    ])->name('notifications.read-all');
});

});

