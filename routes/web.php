<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PublicMenuController;

/*
|--------------------------------------------------------------------------
| Public Routes — Accessible via QR Code or Direct Link
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/menu', [PublicMenuController::class, 'index'])->name('public.menu');
Route::post('/menu/order', [PublicMenuController::class, 'storeOrder'])->name('public.order.store');
Route::get('/menu/order', function() { return redirect()->route('public.menu'); });

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Shared Admin & Cashier Routes
|--------------------------------------------------------------------------
*/
// Dashboard & Sales — Accessible by Owner, Manager, and Admin
Route::middleware(['auth', 'role:owner,manager,admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard',           [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/sales',               [App\Http\Controllers\SalesController::class, 'index'])->name('sales');
    Route::get('/sales/export',        [App\Http\Controllers\SalesController::class, 'export'])->name('sales.export');
});

/*
|--------------------------------------------------------------------------
| Strict Admin Routes — Owner & Manager Only
|--------------------------------------------------------------------------
*/
// Strict Admin Routes — Owner & Admin Only (Manager removed from here)
Route::middleware(['auth', 'role:owner,admin'])->prefix('admin')->group(function () {
    // Menu Management (CRUD)
    Route::get('/menu',                [ProductController::class, 'index'])->name('admin.menu');
    Route::post('/menu',               [ProductController::class, 'store'])->name('admin.menu.store');
    Route::put('/menu/{product}',      [ProductController::class, 'update'])->name('admin.menu.update');
    Route::patch('/menu/{product}/toggle',[ProductController::class, 'toggleAvailability'])->name('admin.menu.toggle');
    Route::delete('/menu/{product}',   [ProductController::class, 'destroy'])->name('admin.menu.destroy');


    // User Management
    Route::get('/users',               [App\Http\Controllers\UserController::class, 'index'])->name('users.index');
    Route::post('/users',              [App\Http\Controllers\UserController::class, 'store'])->name('users.store');
    Route::patch('/users/{user}/toggle', [App\Http\Controllers\UserController::class, 'toggleStatus'])->name('users.toggle');
    Route::delete('/users/{user}',     [App\Http\Controllers\UserController::class, 'destroy'])->name('users.destroy');


    // Physical Table Design (Floor Plan)
    Route::get('/tables',              [App\Http\Controllers\TableController::class, 'index'])->name('admin.tables');

    Route::patch('/tables/{table}/status', [App\Http\Controllers\TableController::class, 'updateStatus'])->name('admin.tables.status');
    Route::patch('/tables/{table}/position', [App\Http\Controllers\TableController::class, 'updatePosition'])->name('admin.tables.position');
});

/*
|--------------------------------------------------------------------------
| Staff/Terminal Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:owner,manager,admin,staff,cashier'])->group(function () {
    // POS Terminal
    Route::get('/cashier',             [App\Http\Controllers\CashierController::class, 'index'])->name('cashier');
    Route::post('/cashier/order',      [App\Http\Controllers\CashierController::class, 'store'])->name('cashier.order');
    Route::get('/cashier/receipt/{order}', [App\Http\Controllers\CashierController::class, 'receipt'])->name('cashier.receipt');
    Route::patch('/cashier/order/{order}/pay', [App\Http\Controllers\CashierController::class, 'markAsPaid'])->name('cashier.order.pay');

    // Order Queue/Staff Dashboard
    Route::get('/staff/orders',        [App\Http\Controllers\StaffController::class, 'dashboard'])->name('staff.dashboard');
    Route::patch('/staff/orders/{order}/status', [App\Http\Controllers\StaffController::class, 'updateStatus'])->name('staff.order.status');
});

// Alias for dashboard to prevent errors
Route::get('/admin/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');

// EMERGENCY MIGRATION ROUTE — Visit http://localhost:8000/fix-db to setup the database
Route::get('/fix-db', function() {
    try {
        // 1. Drop old tables/triggers/views that might be broken
        \Illuminate\Support\Facades\DB::statement('DROP VIEW IF EXISTS available_menu');
        \Illuminate\Support\Facades\DB::statement('DROP TRIGGER IF EXISTS Update_Inventory_After_Stock_In');
        \Illuminate\Support\Facades\DB::statement('DROP TRIGGER IF EXISTS Update_Order_Total_After_Insert');
        \Illuminate\Support\Facades\DB::statement('DROP TRIGGER IF EXISTS Log_Order_Status_Change');

        // 2. Run migrations and seeders cleanly (this automatically registers the triggers!)
        \Illuminate\Support\Facades\Artisan::call('migrate:fresh', ['--force' => true, '--seed' => true]);

        // 3. Re-create the correct available_menu view pointing to products
        \Illuminate\Support\Facades\DB::statement("
            CREATE VIEW available_menu AS
            SELECT product_id, name, description, type, price, image, is_available, created_at, updated_at
            FROM products
            WHERE is_available = 1
        ");

        return "Database, Triggers, and phpMyAdmin Designer FIXED successfully! <a href='/'>Go to Home</a>";
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage();
    }
});

// Fallback route for storage files when symlink is broken
Route::get('/storage/{path}', function ($path) {
    $fullPath = storage_path('app/public/' . $path);
    if (!\Illuminate\Support\Facades\File::exists($fullPath)) {
        abort(404);
    }
    return response()->file($fullPath);
})->where('path', '.*');

// Dedicated route for serving images reliably (bypasses public/storage folder)
Route::get('/image-serve/{path}', function ($path) {
    $fullPath = storage_path('app/public/' . $path);
    if (!\Illuminate\Support\Facades\File::exists($fullPath)) {
        abort(404);
    }
    return response()->file($fullPath);
})->where('path', '.*')->name('image.serve');