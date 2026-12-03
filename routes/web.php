<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;

// 1. Главная страница (сразу каталог обуви)
Route::get('/', function () {
    return redirect('/catalog');
});

// 2. Авторизация и регистрация
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Каталог обуви
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');

// 4. Корзина
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// 5. Оформление заказа
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');
});

// 6. Мои заказы (история заказов пользователя)
Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('my.orders')->middleware('auth');

// 7. Личный профиль пользователя
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// 8. Админка (только для администратора)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index']);
    Route::delete('/admin/text/{id}', [AdminController::class, 'deleteText']);
    Route::post('/admin/user/{id}/role', [AdminController::class, 'changeRole']);
    Route::post('/admin/order/{id}/status', [AdminController::class, 'updateOrderStatus']);
    Route::post('/admin/booking/cancel/{id}', [AdminController::class, 'cancelBooking']);
});

// 9. Панель менеджера (для менеджера и админа)
Route::middleware(['auth', 'role:manager'])->group(function () {
    Route::get('/manager', [AdminController::class, 'index'])->name('manager.index');
});