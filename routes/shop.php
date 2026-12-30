<?php

use App\Http\Controllers\Shop\AccountController;
use App\Http\Controllers\Shop\AuthController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CatalogController;
use App\Http\Controllers\Shop\CheckoutController;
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

        Route::get('/panier', [CartController::class, 'show'])->name('cart');
        Route::post('/panier', [CartController::class, 'add'])->name('cart.add');
        // Limite : empêche d'essayer des codes au hasard.
        Route::post('/panier/code', [CartController::class, 'applyPromo'])->middleware('throttle:15,1')->name('cart.promo');
        Route::delete('/panier/code', [CartController::class, 'removePromo'])->name('cart.promo.remove');
        Route::patch('/panier/{item}', [CartController::class, 'update'])->whereNumber('item')->name('cart.update');
        Route::delete('/panier/{item}', [CartController::class, 'remove'])->whereNumber('item')->name('cart.remove');

        Route::get('/commande', [CheckoutController::class, 'show'])->name('checkout');
        Route::post('/commande', [CheckoutController::class, 'store'])->name('checkout.store');
        Route::get('/commande/{order}/paiement', [CheckoutController::class, 'pay'])->name('checkout.pay');
        Route::get('/commande/{order}/retour', [CheckoutController::class, 'back'])->name('checkout.return');
        Route::post('/commande/{order}/abandon', [CheckoutController::class, 'abandon'])->name('checkout.abandon');
        Route::get('/commande/{order}/merci', [CheckoutController::class, 'done'])->name('checkout.done');

        Route::get('/compte', [AccountController::class, 'orders'])->name('orders');
        Route::get('/compte/commandes/{order}', [AccountController::class, 'order'])->name('orders.show');
        Route::get('/compte/factures/{invoice}', [AccountController::class, 'invoice'])->name('invoice');
        Route::get('/compte/adresses', [AccountController::class, 'addresses'])->name('addresses');
        Route::post('/compte/adresses', [AccountController::class, 'saveAddress'])->name('addresses.store');
        Route::get('/compte/adresses/nouvelle', [AccountController::class, 'editAddress'])->name('addresses.create');
        Route::get('/compte/adresses/{address}', [AccountController::class, 'editAddress'])->whereNumber('address')->name('addresses.edit');
        Route::post('/compte/adresses/{address}', [AccountController::class, 'saveAddress'])->whereNumber('address')->name('addresses.update');
        Route::delete('/compte/adresses/{address}', [AccountController::class, 'deleteAddress'])->whereNumber('address')->name('addresses.delete');

        Route::get('/livraison', [AccountController::class, 'page'])->name('page.shipping');
        Route::get('/conditions', [AccountController::class, 'page'])->name('page.terms');
    });
};

Route::domain(config('shop.domain'))->name('shop.')->group($shop);
Route::prefix('shop')->name('shop.local.')->group($shop);
