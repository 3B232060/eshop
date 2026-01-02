<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartItemController;
use App\Http\Controllers\OrderController;

Route::resource('products', ProductController::class)->only([
    'index',
    'show',
    'store',
    'update',
    'destroy'
]);
/*
// 1. 顯示商品列表
Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

// 2. 顯示新增商品表單
Route::get('/products/create', [ProductController::class, 'create'])
    ->name('products.create');

// 3. 儲存新增商品
Route::post('/products', [ProductController::class, 'store'])
    ->name('products.store');

// 4. 顯示單一商品
Route::get('/products/{product}', [ProductController::class, 'show'])
    ->name('products.show');

// 5. 顯示編輯商品表單
Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
    ->name('products.edit');

// 6. 更新商品資料
Route::put('/products/{product}', [ProductController::class, 'update'])
    ->name('products.update');

// （或 PATCH 也可）
// Route::patch('/products/{product}', [ProductController::class, 'update']);

// 7. 刪除商品
Route::delete('/products/{product}', [ProductController::class, 'destroy'])
    ->name('products.destroy');
*/

Route::resource('cart_items', CartItemController::class)->only(['index','store']);

Route::middleware(['auth'])->group(function () {
    Route::get('/cart_items', [CartItemController::class, 'index']);
});

Route::middleware(['auth'])->group(function () {
    Route::resource('orders', OrderController::class)->only(['index']);
});

Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
