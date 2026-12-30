<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Shop\Category;
use App\Models\Shop\Product;

/**
 * Accueil de la boutique.
 */
class HomeController extends Controller
{
    private const FEATURED = 8;

    /** GET / */
    public function index()
    {
        $products = Product::online()
            ->whereHas('category', fn ($q) => $q->where('active_flg', true))
            ->with(['activeVariants', 'images'])
            // Produits mis en avant d'abord, complétés par les autres.
            ->orderByDesc('featured_flg')->orderBy('position')->orderByDesc('id')
            ->limit(self::FEATURED)->get();

        return view('shop.home', ['categories' => Category::forShop(), 'products' => $products]);
    }
}
