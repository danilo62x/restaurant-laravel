<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MarketingController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

// ─── Public site (navbar + footer + cart drawer) ─────────────────────────────
Route::get('/', [MarketingController::class, 'home'])->name('home');
Route::get('/sobre', [MarketingController::class, 'about'])->name('about');
Route::get('/contato', [MarketingController::class, 'contact'])->name('contact');

// ─── Shop (menu + cart + checkout + order tracking) ──────────────────────────
Route::get('/cardapio', [ShopController::class, 'menu'])->name('menu');
Route::get('/item/{slug}', [ShopController::class, 'item'])->name('item');
Route::get('/carrinho', [ShopController::class, 'cart'])->name('cart');
Route::get('/checkout', [ShopController::class, 'checkout'])->name('checkout');
Route::get('/pedido/{code}', [ShopController::class, 'track'])->name('track');

// ─── Auth (guest only) ───────────────────────────────────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── App (admin / kitchen — auth-gated, mock) ────────────────────────────────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/pedidos', [AppController::class, 'kitchen'])->name('app.kitchen');
    Route::get('/app/cardapio', [AppController::class, 'manageMenu'])->name('app.menu');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
