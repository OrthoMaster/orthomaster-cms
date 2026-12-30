<?php

namespace App\Http\Controllers\Shop\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Accès d'un utilisateur à la boutique (fiche compte du CMS, carte « Shop »).
 */
class AccessController extends Controller
{
    /** PUT /admin/accounts/{user}/shop-access */
    public function update(Request $request, User $user)
    {
        $data = $request->validate(['access' => 'required|boolean']);

        // Un administrateur a toujours accès : rien à enregistrer.
        if (!$user->isShopAdmin()) {
            $user->forceFill(['shop_access_flg' => (bool) $data['access']])->save();

            Log::info('Shop: accès ' . ($data['access'] ? 'ouvert' : 'retiré') . " pour l'utilisateur #{$user->id} par #" . Auth::id());
        }

        return back()->with([
            'message'    => $user->canAccessShop() ? 'Accès à la boutique ouvert.' : 'Accès à la boutique retiré.',
            'alert-type' => 'success',
        ]);
    }
}
