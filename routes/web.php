<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Models\Product;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('login');
});

// ========== AUTH ==========

// LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login')
    ->middleware('guest');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.post')
    ->middleware('guest');

// REGISTER
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register')
    ->middleware('guest');

Route::post('/register', [AuthController::class, 'registerPost'])
    ->name('register.post')
    ->middleware('guest');

// LOGOUT
Route::get('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ========== PROTECTED (HANYA LOGIN) ==========
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        $totalProducts = Product::count();
        $todayOrders = 0; // tambahkan logic order jika model/orders tersedia
        $recentProducts = Product::orderBy('created_at', 'desc')->take(6)->get();
        return view('dashboard', compact('totalProducts', 'todayOrders', 'recentProducts'));
    })->name('dashboard');

    // Stores (Kelola Toko)
    Route::resource('stores', App\Http\Controllers\StoreController::class);

    // Stocks (Kelola Stok)
    Route::get('stocks', [App\Http\Controllers\StockController::class, 'index'])->name('stocks.index');
    Route::get('stocks/create', [App\Http\Controllers\StockController::class, 'create'])->name('stocks.create');
    Route::post('stocks', [App\Http\Controllers\StockController::class, 'store'])->name('stocks.store');
    Route::delete('stocks/{movement}', [App\Http\Controllers\StockController::class, 'destroy'])->name('stocks.destroy');

    Route::resource('products', ProductController::class);
});
