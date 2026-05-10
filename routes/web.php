<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\StripeWebhookController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

// Route::get('/', fn () => view('welcome'));

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (USER)
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| WEBSITE ROUTES
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/email/verify', function () {
    return view('auth.email-verify');
})->middleware('auth')->name('verification.notice');


Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
 
    $request->fulfill();

    return redirect('/login');

})->middleware(['auth', 'signed'])->name('verification.verify');


Route::post('/email/verification-notification', function (Request $request) {

    $request->user()->sendEmailVerificationNotification();

    return back()->with('success', 'Verification link sent');

})->middleware(['auth', 'throttle:6,1'])->name('verification.send');
// Products
Route::prefix('products')->group(function () {
    Route::get('/', [HomeController::class, 'productIndex'])->name('products.index');
    Route::get('/sale', [HomeController::class, 'productSale'])->name('products.sale');
    Route::get('/{slug}', [HomeController::class, 'productShow'])->name('product.show');
});

// Categories
Route::prefix('categories')->group(function () {
    Route::get('/', [HomeController::class, 'categoriesIndex'])->name('categories.index');
    Route::get('/{slug}', [HomeController::class, 'categoryShow'])->name('categories.show');
});

/*
|--------------------------------------------------------------------------
| CART ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('cart')->group(function () {
    // HTML views
    Route::get('/', [CartController::class, 'index'])->name('cart.index');

    // JSON endpoints (for Alpine store)
    Route::get('/json', [CartController::class, 'json'])->name('cart.json');

    // POST/DELETE operations (JSON responses)
    Route::post('/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/clear', [CartController::class, 'clear'])->name('cart.clear');
});

/*
|--------------------------------------------------------------------------
| CHECKOUT & PAYMENT
|--------------------------------------------------------------------------
*/
Route::post('/stripe/webhook', StripeWebhookController::class);

Route::middleware(['auth'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/profile-update', [DashboardController::class, 'profileUpdate'])->name('dashboard.profile.update');
    Route::get('/dashboard/password-update', [DashboardController::class, 'passwordUpdate'])->name('dashboard.password.update');
    Route::post('/dashboard/address', [DashboardController::class, 'addressUpdate'])->name('dashboard.address.store');
    Route::post('/dashboard/address-edit', [DashboardController::class, 'addressEdit'])->name('dashboard.address.edit');
    Route::post('/dashboard/address-delete', [DashboardController::class, 'addressDelete'])->name('dashboard.address.delete');
});