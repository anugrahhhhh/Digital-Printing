<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CriteriaWeightController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TopsisController;
use App\Http\Controllers\PaymentCallbackController;
use App\Models\Criteria;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

// Public dashboard / landing page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Midtrans Callback (Post-Only)
Route::post('/midtrans/callback', [PaymentCallbackController::class, 'callback'])->name('midtrans.callback');

// Guest tidak bisa checkout, middleware 'auth' akan paksa login
Route::middleware(['auth'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::put('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
    
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::post('/payment/success', [PaymentCallbackController::class, 'success'])->name('payment.success');

    // Orders for all authenticated users
    Route::resource('orders', OrderController::class);
});

Route::get('/produk', [ProductController::class, 'index'])
    ->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])
    ->name('products.show');

// Profil CV (guest)
Route::view('/profil', 'pages.public.profile')->name('profil');

// Rekomendasi TOPSIS
Route::get('/rekomendasi', [TopsisController::class, 'index'])->name('rekomendasi');
Route::post('/topsis/calculate/{productId}', [TopsisController::class, 'calculate'])->name('topsis.calculate');
Route::get('/topsis/subcategories/{parentId}', [TopsisController::class, 'getSubCategories'])->name('topsis.subcategories');
Route::get('/topsis/products/{categoryId}', [TopsisController::class, 'getProducts'])->name('topsis.products');
Route::get('/topsis/criteria-ranges/{categoryId}', [TopsisController::class, 'getCriteriaRanges'])->name('topsis.criteria-ranges');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | USER ROUTES
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:user'])->group(function () {

        // Dashboard user khusus
        Route::get('/user/dashboard', [DashboardController::class, 'index'])->name('user.dashboard');

        // Bisa juga pakai controller jika ada logic khusus
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Resource CRUD
        Route::resource('users', UserController::class);
        Route::resource('categories', CategoryController::class);

        // Reports / Laporan
        Route::get('/reports', [ReportController::class, 'index'])->name('reports');

        // Criteria weights
        Route::get('/criteria-weights', function () {
            return view('criteria_weights.create', [
                'criterias' => Criteria::all()
            ]);
        })->name('criteria-weights.create');

        Route::post('/criteria-weights', [CriteriaWeightController::class, 'store'])
            ->name('criteria-weights.store');
    });

    /*
    |--------------------------------------------------------------------------
    | ADMIN ROUTES
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'adminIndex'])->name('admin.dashboard');
        
        // Resource CRUD Admin
        Route::resource('admin/users', UserController::class)->names('admin.users');
        Route::resource('admin/categories', CategoryController::class)->names('admin.categories');
        Route::resource('admin/products', ProductController::class)->names('admin.products');
    });

    /*
    |--------------------------------------------------------------------------
    | OWNER ROUTES
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:owner'])->group(function () {

        Route::get('/owner/dashboard', [DashboardController::class, 'ownerIndex'])->name('owner.dashboard');

        // TODO: laporan & hasil TOPSIS
    });

    /*
    |--------------------------------------------------------------------------
    | LOGOUT ROUTE
    |--------------------------------------------------------------------------
    */
    Route::post('/logout', function () {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
});

require __DIR__.'/auth.php';

