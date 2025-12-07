<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::get('/', \App\Livewire\Customer\Home\Index::class)->name('home');
Route::get('/products', \App\Livewire\Customer\Product\Index::class)->name('products');
Route::get('/products/{product}', \App\Livewire\Customer\Product\Show::class)->name('products.show');


Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {

    Route::get('/checkout', \App\Livewire\Customer\Checkout\Index::class)->name('checkout.index');
    Route::get('/checkout/{checkout}', \App\Livewire\Customer\Checkout\Show::class)->name('checkout.show');
    Route::get('/checkout/{checkout}/invoice', function (\App\Models\Checkout $checkout) {
        return view('checkout.invoice', compact('checkout'));
    })->name('checkout.invoice');
    Route::get('/orders', \App\Livewire\Customer\Order\Index::class)->name('orders.index');

    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('profile.edit');
    Route::get('settings/password', Password::class)->name('user-password.edit');
    Route::get('settings/appearance', Appearance::class)->name('appearance.edit');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('dashboard', \App\Livewire\Admin\Dashboard::class)->name('dashboard');
        Route::get('catalog', \App\Livewire\Admin\Catalog\Index::class)->name('catalog');
        Route::get('product', \App\Livewire\Admin\Product\Index::class)->name('product');
        Route::get('user', \App\Livewire\Admin\User\Index::class)->name('user');
        Route::get('orders', \App\Livewire\Admin\Order\Index::class)->name('orders');
    });

    // Route::get('settings/two-factor', TwoFactor::class)
    //     ->middleware(
    //         when(
    //             Features::canManageTwoFactorAuthentication()
    //                 && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
    //             ['password.confirm'],
    //             [],
    //         ),
    //     )
    //     ->name('two-factor.show');
});
