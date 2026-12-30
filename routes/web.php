<?php

use App\Http\Controllers\BahanController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\OrderDesignDownloadController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\PortofolioController;
use App\Http\Controllers\PublicOrderRequestController;
use App\Http\Controllers\PublicOrderRequestFormController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/home');
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/portofolio', [PortofolioController::class, 'index'])->name('portofolio');
Route::get('/bahan', [BahanController::class, 'index'])->name('bahan');
Route::get('/info', [InfoController::class, 'index'])->name('info');
Route::redirect('/pemesanan', '/permintaan-pesanan', 301);
Route::get('/permintaan-pesanan', PublicOrderRequestFormController::class)->name('order-requests.create');
Route::post('/order-requests', PublicOrderRequestController::class)
    ->middleware('throttle:5,1')
    ->name('order-requests.store');
Route::get('/lacak-pesanan/{order}', OrderTrackingController::class)
    ->middleware(['signed:relative', 'throttle:30,1'])
    ->name('orders.track');
Route::get('/admin/orders/{requestPesanan}/design', OrderDesignDownloadController::class)
    ->middleware('auth')
    ->name('orders.design.download');
Route::get('/admin/confirmed-orders/{order}/design', [OrderDesignDownloadController::class, 'viewOrderDesign'])
    ->middleware('auth')
    ->name('orders.design.view');
Route::get('/admin/confirmed-orders/{order}/design/download', [OrderDesignDownloadController::class, 'downloadOrderDesign'])
    ->middleware('auth')
    ->name('orders.design.download-order');
