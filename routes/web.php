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
CRUD 7 個路由說明（由 Route::resource 自動產生）

1. products.index
   URI: GET /products
   動詞: GET
   控制器: ProductController@index

2. products.create
   URI: GET /products/create
   動詞: GET
   控制器: ProductController@create

3. products.store
   URI: POST /products
   動詞: POST
   控制器: ProductController@store

4. products.show
   URI: GET /products/{product}
   動詞: GET
   控制器: ProductController@show

5. products.edit
   URI: GET /products/{product}/edit
   動詞: GET
   控制器: ProductController@edit

6. products.update
   URI: PUT/PATCH /products/{product}
   動詞: PUT / PATCH
   控制器: ProductController@update

7. products.destroy
   URI: DELETE /products/{product}
   動詞: DELETE
   控制器: ProductController@destroy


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
