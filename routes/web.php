<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MyPageController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return redirect()->route('products.index');
});

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products/create', [ProductController::class, 'store'])->name('products.store');

    Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
    Route::post('/products/{id}/like', [ProductController::class, 'like'])->name('products.like');

    Route::get('/products/{id}/buy', [ProductController::class, 'buy'])->name('products.buy');
    Route::post('/products/{id}/buy', [ProductController::class, 'purchase'])->name('products.purchase');

    Route::get('/mypage', [MyPageController::class, 'index'])->name('mypage');

    Route::get('/my-products/{id}', [ProductController::class, 'myShow'])->name('products.my_show');
    Route::get('/my-products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::post('/my-products/{id}/edit', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/my-products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/account/edit', [AccountController::class, 'edit'])->name('account.edit');
    Route::post('/account/edit', [AccountController::class, 'update'])->name('account.update');

    Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
    Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
});
