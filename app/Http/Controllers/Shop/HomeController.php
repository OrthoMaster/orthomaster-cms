<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;

/**
 * Accueil de la boutique.
 */
class HomeController extends Controller
{
    /** GET / */
    public function index()
    {
        return view('shop.home');
    }
}
