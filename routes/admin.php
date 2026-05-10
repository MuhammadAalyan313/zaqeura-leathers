<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AuthController;

Route::prefix('admin')->name('admin.')->group(function () {

    /* =========================
        AUTH ROUTES
    ==========================*/
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    /* =========================
        PROTECTED ROUTES
    ==========================*/
    Route::middleware(['auth', 'verified', 'approved', 'role:super_admin,admin,manager'])
        ->group(function () {
            Route::delete('user-delete/{user}', [DashboardController::class, 'userDelete'])->name('user.delete');

            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');

            Route::post('/logout', [AuthController::class, 'logout'])
                ->name('logout');

            /* =========================
                PRODUCTS MODULE
            ==========================*/

            Route::prefix('products')->name('products.')->group(function () {

                // VIEW (ALL ROLES WITH PERMISSION)
                Route::get('/', [ProductController::class, 'index'])
                    ->middleware('permission:view_products')
                    ->name('index');

                // CREATE
                Route::get('/create', [ProductController::class, 'create'])
                    ->middleware('permission:create_products')
                    ->name('create');
                Route::get('/{product}', [ProductController::class, 'show'])
                    ->middleware('permission:view_products')
                    ->name('view');

                Route::post('/', [ProductController::class, 'store'])
                    ->middleware('permission:create_products')
                    ->name('store');

                // EDIT
                Route::get('/{product}/edit', [ProductController::class, 'edit'])
                    ->middleware('permission:update_products')
                    ->name('edit');

                Route::put('/{product}', [ProductController::class, 'update'])
                    ->middleware('permission:update_products')
                    ->name('update');

                // DELETE
                Route::delete('/{product}', [ProductController::class, 'destroy'])
                    ->middleware('permission:delete_products')
                    ->name('destroy');
            });

            Route::prefix('orders')->name('orders.')->group(function () {

                // 📦 LIST ORDERS
                Route::get('/', [OrderController::class, 'index'])
                    ->middleware('permission:view_orders')
                    ->name('index');

                // 🔍 VIEW SINGLE ORDER (NEW)
                Route::get('/{order}', [OrderController::class, 'show'])
                    ->middleware('permission:view_orders')
                    ->name('show');

                // ✏️ UPDATE ORDER STATUS
                Route::put('/{order}', [OrderController::class, 'update'])
                    ->middleware('permission:update_orders')
                    ->name('update');

                // 💳 OPTIONAL: PAYMENT STATUS MANUAL UPDATE (admin override)
                Route::patch('/{order}/payment', [OrderController::class, 'updatePayment'])
                    ->middleware('permission:update_orders')
                    ->name('payment.update');
            });

        });
});