<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Catálogo público
Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('/productos/{product}', [ProductController::class, 'show'])->name('products.show');

// Autenticación invitados
Route::middleware('guest')->group(function () {
    Route::get('/registro', [UserController::class, 'showRegister'])->name('register');
    Route::post('/registro', [UserController::class, 'register']);
    Route::get('/login', [UserController::class, 'showLogin'])->name('login');
    Route::post('/login', [UserController::class, 'login']);
});

// Rutas de usuario autenticado
Route::middleware('auth')->group(function () {
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');

    // Perfil de usuario
    Route::get('/perfil', [UserController::class, 'edit'])->name('profile.edit');
    Route::put('/perfil', [UserController::class, 'update'])->name('profile.update');
    Route::delete('/perfil', [UserController::class, 'destroy'])->name('profile.destroy');

    // Carrito
    Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
    Route::post('/carrito/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/carrito/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/carrito/{cart}', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout y Pedidos
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('orders.checkout');
    Route::post('/pedidos', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/pedidos', [OrderController::class, 'index'])->name('orders.index');
});

// Ruta de prueba para verificar que Exception guarda errores en la BD
Route::get('/simular-error', function () {
    throw new \RuntimeException('Error de prueba capturado por el modelo Exception');
});