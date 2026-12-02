<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderManageController;

// Управление заказами (Менеджер и Админ)
Route::get('/manage/orders', [OrderManageController::class, 'index'])->name('manage.orders.index');
Route::get('/manage/orders/create', [OrderManageController::class, 'create'])->name('manage.orders.create');
Route::post('/manage/orders', [OrderManageController::class, 'store'])->name('manage.orders.store');
Route::get('/manage/orders/{order}', [OrderManageController::class, 'show'])->name('manage.orders.show');
Route::get('/manage/orders/{order}/edit', [OrderManageController::class, 'edit'])->name('manage.orders.edit');
Route::put('/manage/orders/{order}', [OrderManageController::class, 'update'])->name('manage.orders.update');
Route::delete('/manage/orders/{order}', [OrderManageController::class, 'destroy'])->name('manage.orders.destroy');

// Главная сразу ведет в каталог
Route::get('/', function () {
    return redirect('/catalog');
});

// Каталог (доступен всем)
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');

// Авторизация, регистрация и восстановление пароля
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/reset-password', [AuthController::class, 'showReset'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Только для авторизованных (профиль и корзина)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
});