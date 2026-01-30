<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dashboard\GoodsController;
use App\Http\Controllers\Dashboard\PropertyController;
use App\Http\Controllers\Dashboard\PropertyOrderFixationController;

use App\Http\Controllers\HomeController;

use App\Http\Controllers\Properties\PropertiesController;

Route::get('/services', function () {
    return view('services/services');
});

Route::get('/about', function () {
    return view('about/about');
});

Route::get('/contact', function () {
    return view('contact/contact');
});

Route::get('/profil', function () {
    return view('auth/profil');
});

Route::get('/profil-edit', function () {
    return view('auth/profil-edit');
});

Route::get('/', [HomeController::class, 'index']);

Route::get('/home', [HomeController::class, 'index']);

Route::get('/property_details/{id}', [PropertyController::class, 'show']);
Route::post('/property/{id}/order', [PropertyController::class, 'Orderstore'])->name('property.order');

// Route::get('/property_details/{id}', [PropertyController::class, 'show']);
// Route::post('/property/{id}/order', [PropertyController::class, 'Orderstore'])->name('property.order');
// Route::post('/property_orders/{id}/store', [PropertyController::class, 'storeOrder'])->name('property.orders.store');

Route::get('/property', [PropertiesController::class, 'index']);
// Route::get('/property', [PropertiesController::class, 'index']);

Route::prefix('auth')->group(function () {
    Route::get('', [AuthController::class, 'index'])->middleware('guest');
    Route::post('/register', [AuthController::class, 'register'])->middleware('guest');
    Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
    Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth');
});

Route::prefix('dashboard')->as('dashboard.')->group(function () {
    Route::get('', function () {
        return view('dashboard/dashboard');
    });

    Route::get('/kesepakatan', [PropertyOrderFixationController::class, 'index'])->name('kesepakatan');
    Route::resource('properties', PropertyController::class);

    // Barang routes
    Route::get('/barang', [GoodsController::class, 'index'])->name('barang');
    Route::get('/barang-form', [GoodsController::class, 'create'])->name('barang.create');
    Route::post('/barang', [GoodsController::class, 'store'])->name('barang.store');

    // Goods management routes
    Route::get('/goods', [GoodsController::class, 'goodsIndex'])->name('goods.index');
    Route::get('/goods/create', [GoodsController::class, 'goodsCreate'])->name('goods.create');
    Route::post('/goods', [GoodsController::class, 'goodsStore'])->name('goods.store');
    Route::get('/goods/{id}/edit', [GoodsController::class, 'goodsEdit'])->name('goods.edit');
    Route::put('/goods/{id}', [GoodsController::class, 'goodsUpdate'])->name('goods.update');
    Route::delete('/goods/{id}', [GoodsController::class, 'goodsDestroy'])->name('goods.destroy');

    // Mitra routes
})->middleware('auth');

Route::get('/dashboard-mitra', function () {
    return view('dashboard-mitra/dashboard-mitra');
});

Route::get('/dashboard-mitra/mitra', function () {
    return view('dashboard-mitra/table-mitra');
});

Route::get('/dashboard-mitra/form-transaksi-mitra', function () {
    return view('dashboard-mitra/table-mitra-form');
});

// Route::post('/property-orders', [PropertySale::class, 'store'])->name('property.orders.store');
