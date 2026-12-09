<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Écran pharmacie, mode Pro : ce que l'écran demande en plus de l'API produits de l'application.
 *
 * La liste reste celle de ProductController::index (mêmes filtres, même ordre, mêmes champs) ;
 * on y ajoute seulement « images » (toutes les photos), pour faire défiler les photos sur les cartes.
 * L'API de l'application n'est pas modifiée.
 */
class PharmaProController extends Controller
{
    /**
     * GET /api/pharma/pro/products
     */
    public function products(Request $request, ProductController $products): JsonResponse
    {
        $payload = $products->index($request)->getData(true);
        $items = $payload['data'] ?? [];

        $ids = array_column($items, 'id');
        $imagesById = Product::query()
            ->whereIn('id', $ids)
            ->get(['id', 'images'])
            ->mapWithKeys(fn (Product $p) => [(string) $p->id => $this->normalizeImages($p->images ?? [])]);

        foreach ($items as &$item) {
            $images = $imagesById[(string) $item['id']] ?? [];
            // Toujours au moins la couverture de la liste, si elle existe.
            if (!$images && !empty($item['image'])) {
                $images = [$item['image']];
            }
            $item['images'] = $images;
        }
        unset($item);

        $payload['data'] = $items;

        return response()->json($payload);
    }

    /** Même normalisation que ProductController : ["url", …] ou [{"url": …}, …] → liste d'URL. */
    private function normalizeImages($images): array
    {
        if (!is_array($images)) {
            return [];
        }

        return collect($images)
            ->map(fn ($i) => is_array($i) ? ($i['url'] ?? null) : $i)
            ->filter(fn ($u) => is_string($u) && $u !== '')
            ->values()
            ->all();
    }
}
