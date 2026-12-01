<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GasTypeController;
use App\Http\Controllers\CylinderSizeController;
use App\Http\Controllers\DealerController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\SupplyController;
use App\Http\Controllers\FillingOrderController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\CustomerReturnController;
use App\Http\Controllers\LedgerController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DynamicRegisterController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\InvoicePrintController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\QuickOnboardingController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Dynamic Excel / Register Table
    Route::get('/dynamic-register', [DynamicRegisterController::class, 'index'])->name('dynamic-register.index');

    // Master Config
    Route::resource('gas-types', GasTypeController::class);
    Route::resource('cylinder-sizes', CylinderSizeController::class);

    // Parties
    Route::resource('dealers', DealerController::class);
    Route::post('/dealers/{dealer}/portal-access', [DealerController::class, 'createOrResetPortalAccess'])->name('dealers.portal-access');
    Route::resource('customers', CustomerController::class);

    // Inventory
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/movements', [InventoryController::class, 'movements'])->name('inventory.movements');
    Route::post('/inventory/adjust', [InventoryController::class, 'adjustStock'])->name('inventory.adjust');

    // B2B Supplies (Company -> Dealer)
    Route::resource('supplies', SupplyController::class);

    // Filling Orders (Sending/Receiving empty & filled cylinders)
    Route::resource('filling-orders', FillingOrderController::class);
    Route::post('/filling-orders/{fillingOrder}/receive', [FillingOrderController::class, 'receive'])->name('filling-orders.receive');

    // B2C Sales (Dealer -> Customer)
    Route::resource('sales', SaleController::class);

    // Standalone Customer Cylinder Returns
    Route::resource('customer-returns', CustomerReturnController::class);

    // Ledgers
    Route::get('/ledgers/company', [LedgerController::class, 'companyLedger'])->name('ledgers.company');
    Route::get('/ledgers/customer', [LedgerController::class, 'customerLedger'])->name('ledgers.customer');

    // Centralized Payments
    Route::resource('payments', PaymentController::class);
    Route::patch('/payments/{payment}/cheque-status', [PaymentController::class, 'updateChequeStatus'])->name('payments.cheque-status');

    // Reports
    Route::get('/reports/inventory', [ReportController::class, 'inventoryReport'])->name('reports.inventory');
    Route::get('/reports/movements', [ReportController::class, 'cylinderMovementReport'])->name('reports.movements');
    Route::get('/reports/sales', [ReportController::class, 'salesReport'])->name('reports.sales');
    Route::get('/reports/outstanding', [ReportController::class, 'outstandingReport'])->name('reports.outstanding');

    // Printable & PDF Invoices / DCs
    Route::get('/invoices/supply/{supply}/print', [InvoicePrintController::class, 'printSupply'])->name('invoices.supply.print');
    Route::get('/invoices/supply/{supply}/pdf', [InvoicePrintController::class, 'downloadSupplyPdf'])->name('invoices.supply.pdf');
    Route::get('/invoices/sale/{sale}/print', [InvoicePrintController::class, 'printSale'])->name('invoices.sale.print');
    Route::get('/invoices/sale/{sale}/pdf', [InvoicePrintController::class, 'downloadSalePdf'])->name('invoices.sale.pdf');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ==========================================
    // Super Admin Routes (Companies & Users)
    // ==========================================
    Route::middleware(['super_admin'])->prefix('admin')->name('admin.')->group(function () {
        // Quick 1-Step Onboarding
        Route::get('/quick-onboarding', [QuickOnboardingController::class, 'index'])->name('quick-onboarding.index');
        Route::post('/quick-onboarding', [QuickOnboardingController::class, 'store'])->name('quick-onboarding.store');

        // Companies Management
        Route::resource('companies', CompanyController::class)->except(['show', 'create', 'edit']);
        Route::patch('/companies/{company}/toggle', [CompanyController::class, 'toggleStatus'])->name('companies.toggle');

        // Users Management & Credentials
        Route::resource('users', UserController::class);
        Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
        Route::patch('/users/{user}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');
    });
});

require __DIR__.'/auth.php';