<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\FavoriteController;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
|
| Routes for public-facing pages that customers will access
|
*/

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Menu pages
Route::get('/menu', [MenuController::class, 'index'])->name('menu');
Route::get('/menu/filter', [MenuController::class, 'filter'])->name('menu.filter');
Route::get('/menu/search', [MenuController::class, 'search'])->name('menu.search');

// About page
Route::get('/about', [AboutController::class, 'index'])->name('about');

// Contact pages
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/api/contact-info', [ContactController::class, 'getContactInfo'])->name('api.contact-info');

/*
|--------------------------------------------------------------------------
| User Authentication Routes
|--------------------------------------------------------------------------
|
| Routes for user login with Google OAuth
|
*/
// Authentication routes
Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Profile routes (protected)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/orders', [\App\Http\Controllers\ProfileController::class, 'orders'])->name('profile.orders');
    Route::get('/profile/favorites', [\App\Http\Controllers\ProfileController::class, 'favorites'])->name('profile.favorites');
    
    // Favorite routes
    Route::post('/favorites/toggle', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    
    // Avatar routes
    Route::delete('/profile/avatar', [\App\Http\Controllers\ProfileController::class, 'removeAvatar'])->name('profile.avatar.remove');
});

// Public favorite routes (no auth middleware to prevent redirect)
Route::get('/api/favorites', [FavoriteController::class, 'getUserFavorites'])->name('api.favorites');

/*
|--------------------------------------------------------------------------
| Order Routes
|--------------------------------------------------------------------------
|
| Routes for handling customer orders and checkout process
|
*/
Route::prefix('order')->name('order.')->middleware('auth.redirect')->group(function () {
    Route::get('/', [OrderController::class, 'create'])->name('create');
    Route::post('/', [OrderController::class, 'store'])->name('store');
    Route::get('/{order}/payment', [OrderController::class, 'payment'])->name('payment');
    Route::get('/{order}/success', [OrderController::class, 'success'])->name('success');
});

// Payment routes for OrderController
Route::middleware('auth.redirect')->group(function () {
    Route::post('/payment/{order}/upload-proof', [OrderController::class, 'uploadProof'])->name('payment.upload-proof');
    Route::delete('/payment/{order}/delete-proof', [OrderController::class, 'deleteProof'])->name('payment.delete-proof');
    Route::get('/payment/{order}/status', [OrderController::class, 'checkStatus'])->name('payment.status');
});

/*
|--------------------------------------------------------------------------
| Additional Payment Routes (if PaymentController exists)
|--------------------------------------------------------------------------
|
| Additional payment routes for extended functionality
|
*/
// Route::get('/api/payment-info', [\App\Http\Controllers\PaymentController::class, 'getPaymentInfo'])->name('api.payment-info');

// Development routes
// if (app()->environment('local')) {
//     Route::post('/payment/{order}/simulate', [\App\Http\Controllers\PaymentController::class, 'simulatePayment'])->name('payment.simulate');
// }

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes
|--------------------------------------------------------------------------
|
| Routes for admin login and logout
|
*/


/*
|--------------------------------------------------------------------------
| Protected Admin Routes
|--------------------------------------------------------------------------
|
| Routes for admin panel - managing products, orders, and dashboard
| Protected by admin.auth middleware
|
*/
Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Product Management
    Route::resource('products', AdminProductController::class);
    
    // Ingredient Management
    Route::resource('ingredients', \App\Http\Controllers\Admin\IngredientController::class);
    
    // Order Management
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [AdminOrderController::class, 'index'])->name('index');
        Route::get('/{order}', [AdminOrderController::class, 'show'])->name('show');
        Route::patch('/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('updateStatus');
        Route::patch('/{order}/payment-status', [AdminOrderController::class, 'updatePaymentStatus'])->name('updatePaymentStatus');
        Route::patch('/{order}/cancel', [AdminOrderController::class, 'cancel'])->name('cancel');
    });
    
    // Payment Management
    Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\PaymentController::class, 'index'])->name('index');
        Route::get('/{order}', [\App\Http\Controllers\Admin\PaymentController::class, 'show'])->name('show');
        Route::patch('/{order}/approve', [\App\Http\Controllers\Admin\PaymentController::class, 'approve'])->name('approve');
        Route::patch('/{order}/reject', [\App\Http\Controllers\Admin\PaymentController::class, 'reject'])->name('reject');
    });
    
    // Customer Management
    Route::prefix('customers')->name('customers.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\CustomerController::class, 'index'])->name('index');
        Route::get('/{customer}', [\App\Http\Controllers\Admin\CustomerController::class, 'show'])->name('show');
    });
    
    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('index');
    });
    
    // Messages
    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\MessageController::class, 'index'])->name('index');
        Route::get('/{message}', [\App\Http\Controllers\Admin\MessageController::class, 'show'])->name('show');
        Route::delete('/{message}', [\App\Http\Controllers\Admin\MessageController::class, 'destroy'])->name('destroy');
    });
    
    // Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('index');
        Route::patch('/', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('update');
    });
});

/*
|--------------------------------------------------------------------------
| Development Routes
|--------------------------------------------------------------------------
|
| Routes for development and testing purposes
|
*/
Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');

// Debug route - remove in production
Route::get('/debug-orders', function() {
    $user = auth()->user();
    if (!$user) return 'Not logged in';
    
    $orders = $user->orders()->with('orderItems')->orderBy('created_at', 'desc')->get();
    
    return [
        'user_id' => $user->id,
        'user_name' => $user->name,
        'orders_count' => $orders->count(),
        'latest_orders' => $orders->take(3)->map(function($order) {
            return [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'total_amount' => $order->total_amount,
                'status' => $order->status,
                'created_at' => $order->created_at->format('Y-m-d H:i:s'),
                'items_count' => $order->orderItems->count()
            ];
        })
    ];
})->middleware('auth');

// Debug profile route
Route::get('/debug-profile', function() {
    $user = auth()->user();
    if (!$user) return 'Not logged in';
    
    return [
        'user_id' => $user->id,
        'user_name' => $user->name,
        'user_email' => $user->email,
        'user_phone' => $user->phone,
        'user_address' => $user->address,
        'user_avatar' => $user->avatar,
        'avatar_url' => $user->avatar_url,
        'fillable_fields' => $user->getFillable()
    ];
})->middleware('auth');
