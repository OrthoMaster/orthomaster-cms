<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Support\Features;
use Illuminate\Http\JsonResponse;

/**
 * Modules activés (Voyager › Paramètres › System) : l'application affiche ou masque
 * Formations › Tutorat (booking) et Outils › SCAT6 (scat6).
 * Route séparée de /auth/me : relue souvent (retour sur un onglet) sans compter une ouverture d'app.
 */
class FeatureController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['success' => true, 'data' => Features::all()]);
    }
}
