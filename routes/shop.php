<?php

use App\Http\Controllers\Shop\AuthController;
use App\Http\Controllers\Shop\CatalogController;
use App\Http\Controllers\Shop\HomeController;
use App\Http\Middleware\EnsureShopAccess;
use Illuminate\Support\Facades\Route;

/*
 * OrthoMaster Shop : à la racine du sous-domaine, sous /shop ailleurs (local, cms.).
 * Chargé par routes/web.php avant la route générique « / ».
 * Les liens passent par App\Support\Shop\ShopUrl, qui garde l'adresse en cours.
 */
$shop = function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(EnsureShopAccess::class)->group(function () {
        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/produits', [CatalogController::class, 'index'])->name('catalog');
        Route::get('/produits/{product:slug}', [CatalogController::class, 'show'])->name('product');
    });
};

Route::domain(config('shop.domain'))->name('shop.')->group($shop);
Route::prefix('shop')->name('shop.local.')->group($shop);
