<?php
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OldBatteryController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\WarrantyController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\CashBookController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\FaviconController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
Route::get('/', HomeController::class)->name('home');
Route::get('/favicon-circle', FaviconController::class)->name('favicon.circle');
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:6,1');
    Route::get('/forgot-password', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'store'])->middleware('throttle:6,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->middleware('permission:dashboard.view')->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
    Route::get('/users', [UserController::class, 'index'])->middleware('permission:users.view')->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->middleware('permission:users.create')->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->middleware('permission:users.create')->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->middleware('permission:users.edit')->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->middleware('permission:users.edit')->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->middleware('permission:users.delete')->name('users.destroy');
    Route::get('/roles', [RoleController::class, 'index'])->middleware('permission:roles.view')->name('roles.index');
    Route::get('/settings', [SettingController::class, 'index'])->middleware('permission:settings.view')->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->middleware('permission:settings.edit')->name('settings.update');
    // Backup: sirf Super Admin / backup.manage (controller mein check hai, taake
    // purana Super Admin bina seeder dobara chalaye bhi backup le sakay).
    Route::get('/backup', [BackupController::class, 'index'])->name('backup.index');
    Route::post('/backup', [BackupController::class, 'store'])->name('backup.store');
    Route::put('/backup/settings', [BackupController::class, 'updateSettings'])->name('backup.settings');
    Route::get('/backup/{file}/download', [BackupController::class, 'download'])->name('backup.download');
    Route::delete('/backup/{file}', [BackupController::class, 'destroy'])->name('backup.destroy');

    // Phase 3: Brands, Categories, Products, Inventory
    foreach ([['brands', BrandController::class, 'brand'], ['categories', CategoryController::class, 'category']] as [$prefix, $ctrl, $param]) {
        Route::get("/$prefix", [$ctrl, 'index'])->middleware("permission:$prefix.view")->name("$prefix.index");
        Route::get("/$prefix/create", [$ctrl, 'create'])->middleware("permission:$prefix.create")->name("$prefix.create");
        Route::post("/$prefix", [$ctrl, 'store'])->middleware("permission:$prefix.create")->name("$prefix.store");
        Route::get("/$prefix/{item}/edit", [$ctrl, 'edit'])->middleware("permission:$prefix.edit")->name("$prefix.edit");
        Route::put("/$prefix/{item}", [$ctrl, 'update'])->middleware("permission:$prefix.edit")->name("$prefix.update");
        Route::delete("/$prefix/{item}", [$ctrl, 'destroy'])->middleware("permission:$prefix.delete")->name("$prefix.destroy");
    }
    Route::get('/products', [ProductController::class, 'index'])->middleware('permission:products.view')->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->middleware('permission:products.create')->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->middleware('permission:products.create')->name('products.store');
    Route::get('/products/{product}', [ProductController::class, 'show'])->middleware('permission:products.view')->name('products.show');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->middleware('permission:products.edit')->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->middleware('permission:products.edit')->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->middleware('permission:products.delete')->name('products.destroy');
    Route::get('/inventory', [InventoryController::class, 'index'])->middleware('permission:inventory.view')->name('inventory.index');
    Route::post('/inventory/move', [InventoryController::class, 'move'])->middleware('permission:inventory.adjust')->name('inventory.move');

    // Phase 4: Suppliers, Purchases (simple one-shop)
    Route::get('/suppliers', [SupplierController::class, 'index'])->middleware('permission:suppliers.view')->name('suppliers.index');
    Route::get('/suppliers/create', [SupplierController::class, 'create'])->middleware('permission:suppliers.create')->name('suppliers.create');
    Route::post('/suppliers', [SupplierController::class, 'store'])->middleware('permission:suppliers.create')->name('suppliers.store');
    Route::get('/suppliers/{supplier}', [SupplierController::class, 'show'])->middleware('permission:suppliers.view')->name('suppliers.show');
    Route::get('/suppliers/{supplier}/edit', [SupplierController::class, 'edit'])->middleware('permission:suppliers.edit')->name('suppliers.edit');
    Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])->middleware('permission:suppliers.edit')->name('suppliers.update');
    Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])->middleware('permission:suppliers.delete')->name('suppliers.destroy');
    Route::post('/suppliers/{supplier}/pay', [SupplierController::class, 'pay'])->middleware('permission:suppliers.payment')->name('suppliers.pay');
    Route::delete('/suppliers/{supplier}/payments/{payment}', [SupplierController::class, 'destroyPayment'])->middleware('permission:suppliers.payment')->name('suppliers.payments.destroy');
    Route::get('/purchases', [PurchaseController::class, 'index'])->middleware('permission:purchases.view')->name('purchases.index');
    Route::get('/purchases/create', [PurchaseController::class, 'create'])->middleware('permission:purchases.create')->name('purchases.create');
    Route::post('/purchases', [PurchaseController::class, 'store'])->middleware('permission:purchases.create')->name('purchases.store');
    Route::get('/purchases/{purchase}', [PurchaseController::class, 'show'])->middleware('permission:purchases.view')->name('purchases.show');
    Route::delete('/purchases/{purchase}', [PurchaseController::class, 'destroy'])->middleware('permission:purchases.delete')->name('purchases.destroy');

    // Phase 5: Customers, POS, Sales (simple one-shop)
    Route::get('/customer-ledger', [CustomerController::class, 'ledger'])->middleware('permission:customers.view')->name('customer-ledger.index');
    Route::get('/customers', [CustomerController::class, 'index'])->middleware('permission:customers.view')->name('customers.index');
    Route::get('/customers/create', [CustomerController::class, 'create'])->middleware('permission:customers.create')->name('customers.create');
    Route::post('/customers', [CustomerController::class, 'store'])->middleware('permission:customers.create')->name('customers.store');
    Route::get('/customers/{customer}/ledger/pdf', [CustomerController::class, 'ledgerPdf'])->middleware('permission:customers.view')->name('customers.ledger.pdf');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->middleware('permission:customers.view')->name('customers.show');
    Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->middleware('permission:customers.edit')->name('customers.edit');
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])->middleware('permission:customers.edit')->name('customers.update');
    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->middleware('permission:customers.delete')->name('customers.destroy');
    Route::post('/customers/{customer}/pay', [CustomerController::class, 'pay'])->middleware('permission:customers.payment')->name('customers.pay');
    Route::delete('/customers/{customer}/payments/{payment}', [CustomerController::class, 'destroyPayment'])->middleware('permission:customers.payment')->name('customers.payments.destroy');
    Route::get('/sales', [SaleController::class, 'index'])->middleware('permission:sales.view')->name('sales.index');
    Route::get('/sales/create', [SaleController::class, 'create'])->middleware('permission:sales.create')->name('sales.create');
    Route::post('/sales', [SaleController::class, 'store'])->middleware('permission:sales.create')->name('sales.store');
    Route::get('/sales/{sale}', [SaleController::class, 'show'])->middleware('permission:sales.view')->name('sales.show');
    Route::delete('/sales/{sale}', [SaleController::class, 'destroy'])->middleware('permission:sales.delete')->name('sales.destroy');

    // Phase 6: Old Battery Exchange (simple one-shop)
    Route::get('/old-batteries', [OldBatteryController::class, 'index'])->middleware('permission:exchanges.view')->name('old-batteries.index');
    Route::get('/old-batteries/create', [OldBatteryController::class, 'create'])->middleware('permission:exchanges.create')->name('old-batteries.create');
    Route::post('/old-batteries', [OldBatteryController::class, 'store'])->middleware('permission:exchanges.create')->name('old-batteries.store');
    Route::get('/old-batteries/{oldBattery}/edit', [OldBatteryController::class, 'edit'])->middleware('permission:exchanges.edit')->name('old-batteries.edit');
    Route::put('/old-batteries/{oldBattery}', [OldBatteryController::class, 'update'])->middleware('permission:exchanges.edit')->name('old-batteries.update');
    Route::delete('/old-batteries/{oldBattery}', [OldBatteryController::class, 'destroy'])->middleware('permission:exchanges.delete')->name('old-batteries.destroy');
    Route::get('/old-batteries/{oldBattery}/sell', [OldBatteryController::class, 'sellForm'])->middleware('permission:exchanges.edit')->name('old-batteries.sell');
    Route::post('/old-batteries/{oldBattery}/sell', [OldBatteryController::class, 'sell'])->middleware('permission:exchanges.edit')->name('old-batteries.sell.store');

    // Phase 7: Warranty (simple one-shop)
    Route::get('/warranties', [WarrantyController::class, 'index'])->middleware('permission:warranty.view')->name('warranties.index');
    Route::get('/warranties/create', [WarrantyController::class, 'create'])->middleware('permission:warranty.create')->name('warranties.create');
    Route::post('/warranties', [WarrantyController::class, 'store'])->middleware('permission:warranty.create')->name('warranties.store');
    Route::get('/warranties/{warranty}', [WarrantyController::class, 'show'])->middleware('permission:warranty.view')->name('warranties.show');
    Route::get('/warranties/{warranty}/edit', [WarrantyController::class, 'edit'])->middleware('permission:warranty.create')->name('warranties.edit');
    Route::put('/warranties/{warranty}', [WarrantyController::class, 'update'])->middleware('permission:warranty.create')->name('warranties.update');
    Route::delete('/warranties/{warranty}', [WarrantyController::class, 'destroy'])->middleware('permission:warranty.approve')->name('warranties.destroy');
    Route::post('/warranties/{warranty}/claims', [WarrantyController::class, 'storeClaim'])->middleware('permission:warranty.claim')->name('warranties.claims.store');
    Route::put('/warranties/{warranty}/claims/{claim}', [WarrantyController::class, 'updateClaim'])->middleware('permission:warranty.approve')->name('warranties.claims.update');
    Route::delete('/warranties/{warranty}/claims/{claim}', [WarrantyController::class, 'destroyClaim'])->middleware('permission:warranty.approve')->name('warranties.claims.destroy');

    // Phase 8: Expenses + simple Cash Book (one main shop)
    Route::get('/expenses', [ExpenseController::class, 'index'])->middleware('permission:expenses.view')->name('expenses.index');
    Route::get('/expenses/create', [ExpenseController::class, 'create'])->middleware('permission:expenses.create')->name('expenses.create');
    Route::post('/expenses', [ExpenseController::class, 'store'])->middleware('permission:expenses.create')->name('expenses.store');
    Route::get('/expenses/{expense}/edit', [ExpenseController::class, 'edit'])->middleware('permission:expenses.edit')->name('expenses.edit');
    Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])->middleware('permission:expenses.edit')->name('expenses.update');
    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->middleware('permission:expenses.delete')->name('expenses.destroy');
    Route::get('/cash-book', [CashBookController::class, 'index'])->middleware('permission:accounting.view')->name('cash-book.index');

    // Phase 9: Reports (simple one-shop)
    Route::get('/reports', [ReportController::class, 'index'])->middleware('permission:reports.view')->name('reports.index');
    Route::get('/reports/download', [ReportController::class, 'download'])->middleware('permission:reports.view')->name('reports.download');
});
