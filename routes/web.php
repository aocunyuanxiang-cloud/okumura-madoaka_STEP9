
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/index', [ProductController::class, 'index'])->name('index');

Route::get('/search', [ProductController::class, 'search'])->name('search');

Route::get('/products/create', [ProductController::class, 'create'])->middleware('auth')->name('create');

Route::post('/products', [ProductController::class, 'store'])->middleware('auth')->name('store');

Route::get('/products/{id}',[ProductController::class, 'show'])->name('detail');

Route::post('/products/{product}/like', [LikeController::class, 'likeProduct'])->middleware('auth');

Route::delete('/products/{product}/like', [LikeController::class, 'unlikeProduct'])->middleware('auth');

Route::post('/cart/{id}', [CartController::class, 'add'])->name('cart.add');

Route::get('/sales', [CartController::class, 'index'])->name('sales');

Route::post('/sales/{id}', [CartController::class, 'sales'])->middleware('auth')->name('sales.execute');

Route::get('/mypage', [ProductController::class, 'mypage'])->middleware('auth')->name('mypage');

Route::get('/mypage/products/{id}', [ProductController::class, 'mypageDetail'])->middleware('auth')->name('mypage.detail');

Route::get('/mypage/products/{id}/edit', [ProductController::class, 'edit'])->middleware('auth')->name('mypage.edit');

Route::put('/mypage/products/{id}', [ProductController::class, 'update'])->middleware('auth')->name('mypage.update');

Route::delete('/mypage/products/{id}', [ProductController::class, 'destroy'])->middleware('auth')->name('mypage.destroy');

Route::get('/account/edit', [UserController::class, 'edit'])->middleware('auth')->name('account.edit');

Route::put('/account/update', [UserController::class, 'update'])->middleware('auth')->name('account.update');

Route::get('/contact', [ContactController::class, 'showForm'])->name('contact.form');

Route::post('/contact', [ContactController::class, 'submitForm'])->name('contact.submit');