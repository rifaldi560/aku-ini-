<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\AdminMiddleware; // Pastikan ini ada

// ADMIN Controllers - Ubah rute Anda agar menggunakan nama class pendek ini
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;

// USER Controllers
use App\Http\Controllers\User\OrderController as UserOrderController;
use App\Http\Controllers\User\MessageController as UserMessageController;
use App\Http\Controllers\ProfileController;

// ...

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Rute Anda di sini
|
*/

// Root route - redirect to login if not authenticated, or dashboard if authenticated
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
})->name('home');

// Dashboard route that redirects based on role
Route::get('/dashboard', function () {
    if (Auth::check()) {
        if (Auth::user()->role == 1) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('order.history');
        }
    }
    return redirect()->route('login');
})->middleware(['auth'])->name('dashboard');

// Rute yang hanya bisa diakses oleh Admin
// Gunakan AdminMiddleware::class jika Anda tidak mendaftarkannya di Kernel
Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Layanan (Services)
    Route::resource('services', ServiceController::class);

    // Manajemen Pesanan (Orders)
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::put('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::get('orders/{order}/print', [OrderController::class, 'printInvoice'])->name('orders.printInvoice');

    // Manajemen User (Pelanggan)
    Route::get('users', [UserController::class, 'index'])->name('users.index');

    // Laporan & Statistik
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');

    // Pengaturan Sistem
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');

    // Manajemen Pesan dari User (Chat System)
    Route::get('messages', [AdminMessageController::class, 'index'])->name('messages.index');
    Route::post('messages/{message}/reply', [AdminMessageController::class, 'replyToMessage'])->name('messages.replyToMessage');
    Route::get('messages/{conversation}', [AdminMessageController::class, 'show'])->name('messages.show');
    Route::post('messages/{conversation}/reply', [AdminMessageController::class, 'reply'])->name('messages.reply');
    Route::post('messages/{conversation}/close', [AdminMessageController::class, 'close'])->name('messages.close');
});

// Rute untuk User (Pelanggan)
Route::middleware(['auth'])->group(function () {
    // Rute Pemesanan
    Route::get('/laundry/order/create', [UserOrderController::class, 'create'])->name('order.create');
    Route::post('/laundry/order', [UserOrderController::class, 'store'])->name('order.store');

    // Riwayat Pesanan (Order History)
    Route::get('/laundry/history', [UserOrderController::class, 'index'])->name('order.history');
    Route::get('/laundry/history/{order}', [UserOrderController::class, 'show'])->name('order.show');

    // Fitur Print Invoice User
    Route::get('/laundry/invoice/{order}', [UserOrderController::class, 'printInvoice'])->name('order.printInvoice');

    // Sistem Pesan User ke Admin (Chat Interface)
    Route::get('/messages', [UserMessageController::class, 'index'])->name('user.messages.index');
    Route::get('/messages/create', [UserMessageController::class, 'create'])->name('user.messages.create');
    Route::post('/messages', [UserMessageController::class, 'store'])->name('user.messages.store');
    Route::get('/messages/{conversation}', [UserMessageController::class, 'show'])->name('user.messages.show');
    Route::post('/messages/{conversation}/send', [UserMessageController::class, 'sendMessage'])->name('user.messages.send');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Include authentication routes
require __DIR__.'/auth.php';
