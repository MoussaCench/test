<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\ProducerController;
use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\ProducerProductController;
use App\Http\Controllers\Api\V1\AdminController;

/*
|--------------------------------------------------------------------------
| API Routes - Version 1
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->name('api.v1.')->group(function () {
    
    // Health check
    Route::get('/health', function () {
        return response()->json([
            'status' => 'success',
            'message' => 'API is running',
            'timestamp' => now()->toIso8601String(),
        ]);
    });

    // Auth routes (public)
    Route::prefix('auth')->name('auth.')->group(function () {
        Route::post('/register', [AuthController::class, 'register'])->name('register');
        Route::post('/login', [AuthController::class, 'login'])->name('login');
        
        // Protected auth routes
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
            Route::get('/user', [AuthController::class, 'user'])->name('user');
        });
    });

    // Public routes
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('categories.show');
    
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
    
    Route::get('/producers', [ProducerController::class, 'index'])->name('producers.index');
    Route::get('/producers/{id}', [ProducerController::class, 'show'])->name('producers.show');

    // Cart routes (stateless)
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::post('/', [CartController::class, 'store'])->name('store');
        Route::get('/{cart_id}', [CartController::class, 'show'])->name('show');
        Route::put('/{cart_id}', [CartController::class, 'update'])->name('update');
        Route::delete('/{cart_id}', [CartController::class, 'destroy'])->name('destroy');
    });

    // Protected routes (require authentication)
    Route::middleware('auth:sanctum')->group(function () {
        
        // Orders
        Route::prefix('orders')->name('orders.')->group(function () {
            Route::post('/', [OrderController::class, 'store'])->name('store');
            Route::get('/{id}', [OrderController::class, 'show'])->name('show');
            Route::get('/user/{user_id}', [OrderController::class, 'userOrders'])->name('user');
        });

        // Producer routes
        Route::prefix('producer')->middleware('role:producer')->name('producer.')->group(function () {
            Route::prefix('products')->group(function () {
                Route::get('/', [ProducerProductController::class, 'index'])->name('products.index');
                Route::post('/', [ProducerProductController::class, 'store'])->name('products.store');
                Route::put('/{id}', [ProducerProductController::class, 'update'])->name('products.update');
                Route::delete('/{id}', [ProducerProductController::class, 'destroy'])->name('products.destroy');
            });
            Route::get('/orders', [ProducerProductController::class, 'orders'])->name('orders');
        });

        // Admin routes
        Route::prefix('admin')->middleware('role:admin')->name('admin.')->group(function () {
            Route::get('/pending-products', [AdminController::class, 'pendingProducts'])->name('pending-products');
            Route::post('/products/{id}/approve', [AdminController::class, 'approveProduct'])->name('products.approve');
            Route::post('/products/{id}/reject', [AdminController::class, 'rejectProduct'])->name('products.reject');
            Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
            Route::post('/actions/log', [AdminController::class, 'logAction'])->name('actions.log');
        });
    });

    // Payment routes (placeholders)
    Route::prefix('payments')->name('payments.')->group(function () {
        Route::post('/mobile-money/initiate', function () {
            return response()->json([
                'status' => 'success',
                'message' => 'Endpoint placeholder - À implémenter',
            ]);
        })->name('mobile-money.initiate');
        
        Route::post('/callback', function () {
            return response()->json([
                'status' => 'success',
                'message' => 'Webhook placeholder - À implémenter',
            ]);
        })->name('callback');
    });
});
