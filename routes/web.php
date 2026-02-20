<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomOrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\WhatsAppOrderController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\AdminReportController;

// =====================
// VERIFIKASI EMAIL
// =====================
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect()->route('dashboard');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Link verifikasi sudah dikirim ulang!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// =====================
// AUTH USER
// =====================
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

// =====================
// USER SITE
// =====================
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

Route::post('/cart/add', [CartController::class, 'add'])->middleware('auth')->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

Route::post('/buy-now', [CartController::class, 'buyNow'])
    ->middleware('auth')
    ->name('buy.now');

Route::middleware('auth')->group(function () {
    Route::get('/custom', [CustomOrderController::class, 'index'])->name('custom.index');
    Route::post('/custom', [CustomOrderController::class, 'store'])->name('custom.store');
    Route::get('/custom/whatsapp', [CustomOrderController::class, 'whatsapp'])->name('custom.whatsapp');
});

Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact/whatsapp', [PageController::class, 'contactWhatsapp'])->name('contact.whatsapp');

Route::get('/', function () {
    return view('welcome');
});

// ADMIN AUTH (khusus admin, guest admin)
Route::prefix('admin')->name('admin.')->middleware('guest:admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
});

// ADMIN PANEL (khusus admin, auth admin + middleware admin kamu)
Route::prefix('admin')->name('admin.')->middleware(['auth:admin', 'admin'])->group(function () {

    Route::get('/', function () {
        return redirect()->route('admin.products.index');
    })->name('home');

    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::resource('products', \App\Http\Controllers\Admin\AdminProductController::class);
    Route::resource('faqs', \App\Http\Controllers\Admin\AdminFaqController::class);
});

// WHATSAPP ORDER (USER)
Route::get('/wa/order', [WhatsAppOrderController::class, 'order'])->name('wa.order');

Route::get('/wa/custom', function () {
    $phone = '6282315577167'; 
    $text  = "Halo DesainLoe, saya mau request custom order.";
    return redirect()->away(
        "https://wa.me/{$phone}?text=" . urlencode($text)
    );
})->name('wa.custom');

Route::middleware('auth')->group(function () {
    Route::get('/orders', [\App\Http\Controllers\User\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [\App\Http\Controllers\User\OrderController::class, 'show'])->name('orders.show');
});

Route::prefix('admin')->middleware('auth:admin')->group(function () {
    Route::get('/orders', [\App\Http\Controllers\Admin\AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/create', [\App\Http\Controllers\Admin\AdminOrderController::class, 'create'])->name('admin.orders.create');
    Route::post('/orders', [\App\Http\Controllers\Admin\AdminOrderController::class, 'store'])->name('admin.orders.store');

    Route::get('/orders/{type}/{id}', [\App\Http\Controllers\Admin\AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::patch('/orders/{type}/{id}/status', [\App\Http\Controllers\Admin\AdminOrderController::class, 'updateStatus'])->name('admin.orders.status');
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth:admin')
    ->group(function () {

        Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/{user}', [AdminCustomerController::class, 'show'])->name('customers.show');

    });

Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {
    Route::get('/reports/sales', [\App\Http\Controllers\Admin\AdminReportController::class, 'sales'])->name('reports.sales');

    // EXPORT CSV (dibuka Excel)
    Route::get('/reports/sales/export', [\App\Http\Controllers\Admin\AdminReportController::class, 'salesExportCsv'])
        ->name('reports.sales.export');
});



