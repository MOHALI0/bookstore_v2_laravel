<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ManagerController;
use Illuminate\Support\Facades\Route;

/**
 * ====================================================================
 * 315 COMP - Web Programming | Mini Project 2: Online Bookstore
 * College of Engineering & Computer Science - Jazan University
 * ====================================================================
 * Web Routes (Role-Based Laravel Edition)
 * ====================================================================
 */

// 1. Public Catalog Routes (Accessible to Guests, Customers & Managers)
Route::get('/', [BookController::class, 'index'])->name('books.index');
Route::get('/books', [BookController::class, 'index']);

// 2. Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

// 3. Authenticated User Routes (Customer Checkout, Receipt & Personal Orders)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'placeOrder'])->name('checkout.store');
    Route::get('/orders/{order}/success', [CheckoutController::class, 'success'])->name('orders.success');
    Route::get('/my-orders', [CheckoutController::class, 'myOrders'])->name('orders.mine');
});

// 4. Manager-Only Administrative Routes (Books CRUD, View Users, View Orders)
Route::middleware('manager')->group(function () {
    Route::get('/books/manage', [BookController::class, 'manage'])->name('books.manage');
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/books/{id}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{id}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{id}', [BookController::class, 'destroy'])->name('books.destroy');

    Route::get('/manager/users', [ManagerController::class, 'users'])->name('manager.users');
    Route::get('/manager/orders', [ManagerController::class, 'orders'])->name('manager.orders');
});
