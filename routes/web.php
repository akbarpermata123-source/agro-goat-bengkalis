<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// PERBAIKAN: Deteksi status login untuk mencegah ERR_TOO_MANY_REDIRECTS
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('login');
});

// Rute Autentikasi (Guest / Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Rute Dashboard Admin (Harus Login Terlebih Dahulu / Auth)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    
    // Beranda / Dashboard Utama
    Route::get('/dashboard', function () {
        $totalProduk = \App\Models\Product::count();
        $totalStok = \App\Models\Product::sum('stock');
        return view('admin.dashboard', compact('totalProduk', 'totalStok'));
    })->name('dashboard');

    // CRUD Ternak Kambing (Data Produk)
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products/store', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}/update', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}/delete', [ProductController::class, 'destroy'])->name('products.destroy');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});