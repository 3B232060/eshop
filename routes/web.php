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
