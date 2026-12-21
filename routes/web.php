<?php

use App\Http\Controllers\dashboard\CustomerController;
use App\Http\Controllers\dashboard\PesananController;
use App\Http\Controllers\dashboard\ServiceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// ROUTE FOR PAGES
Route::controller(PageController::class)->name('pages.')->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/tentang-kami', 'aboutUs')->name('about');
});


// ROUTE FOR GUEST
Route::middleware('guest')->group(function (){
    Route::controller(LoginController::class)->group(function (){
        Route::get('/login', 'create')->name('login');
        Route::post('/login', 'login');
    });

    Route::controller(RegisterController::class)->group(function (){
        Route::get('/register', 'create')->name('auth.register');
        Route::post('/register', 'register');
    });
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ROUTE FOR Order
Route::controller(OrderController::class)->name('orders.')->group(function (){
    Route::get('/order', 'create')->name('create');
    Route::post('/order/receipt-generate', 'showReceipt')->name('receipt');
    Route::post('/order/token-generate', 'showToken')->name('token');
    Route::get('/order/lacak-cucian', 'lacak')->name('lacak');
});

Route::prefix('/admin')->middleware(['auth', 'admin'])->group(function (){
    Route::controller(DashboardController::class)->name('admin.')->group(function () {
        Route::get('/dashboard', 'index')->name('dashboard');
    });

    // ROUTE CUCIAN DASHBOARD
    Route::controller(PesananController::class)->name('pesanan.')->group(function () {
        Route::get('/pesanan/masuk', 'baru')->name('baru');
        Route::get('/pesanan/selesai', 'selesai')->name('selesai');
        Route::get('/pesanan/menunggu', 'menunggu')->name('menunggu');

        // Membuat Orderan baru
        Route::get('/pesanan/buat-pesanan', 'create')->name('create');
        Route::post('/pesanan/buat-pesanan', 'store')->name('store');
        // update status
        Route::patch('/pesanan/{pesanan:id}/status', 'updateStatus')->name('updateStatus');
        Route::patch('/pesanan/{order}/update-berat', 'updateBerat')->name('updateBerat');
    });

    Route::controller(ServiceController::class)->name('layanan.')->group(function () {
        Route::get('/layanan', 'index')->name('index');
        Route::get('/layanan/tambah-layanan', 'create')->name('create');
        Route::post('/layanan/tambah-layanan', 'store')->name('store');
        Route::delete('/layanan/{service}/hapus-layanan', 'destroy')->name('destroy');
        Route::get('/layanan/{service:slug}/edit', 'edit')->name('edit');
        Route::put('/layanan/{service:slug}', 'update')->name('update');
    });

    Route::controller(CustomerController::class)->name('customer.')->group(function () {
        Route::get('/customer', 'index')->name('index');
        Route::post('/customer', 'store')->name('store');
        Route::get('/customer/tambah-customer', 'create')->name('create');
        Route::delete('/customer/{customer:username}/hapus-customer', 'destroy')->name('destroy');
        Route::get('/customer/{customer:username}/edit', 'edit')->name('edit');
        Route::put('/customer/{customer:username}', 'update')->name('update');
    });
});
