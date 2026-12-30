<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnsureShopAccess;
use App\Models\User;
use App\Status;
use App\Support\Shop\ShopUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Connexion à la boutique, avec le même compte que l'application et le CMS.
 */
class AuthController extends Controller
{
    /** Essais autorisés par e-mail et par adresse IP, sur une minute. */
    private const MAX_ATTEMPTS = 5;

    /** GET /login */
    public function show()
    {
        return Auth::check() ? redirect(ShopUrl::to('home')) : view('shop.auth.login');
    }

    /** POST /login */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|string|email|max:191',
            'password' => 'required|string|max:255',
        ], [
            'email.required'    => 'Indiquez votre adresse e-mail.',
            'email.email'       => 'Cette adresse e-mail n’est pas valide.',
            'password.required' => 'Indiquez votre mot de passe.',
        ]);

        $key = 'shop-login|' . Str::lower($data['email']) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $this->fail('Trop d’essais. Réessayez dans ' . RateLimiter::availableIn($key) . ' secondes.');
        }

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], (string) $user->password)) {
            RateLimiter::hit($key);
            $this->fail('E-mail ou mot de passe incorrect.');
        }

        RateLimiter::clear($key);

        // Les raisons précises ne sont données qu'après un mot de passe juste : rien à apprendre pour un inconnu.
        if (in_array((int) $user->status, [Status::DISABLED->value, Status::DELETED->value], true)) {
            $this->fail('Ce compte est désactivé.');
        }

        if ($user->student_flg && $user->expires_at && $user->expires_at < now()) {
            $this->fail('Votre compte étudiant a expiré. Contactez-nous avec un nouveau certificat de scolarité.');
        }

        if (!$user->canAccessShop()) {
            return response()->view('shop.auth.denied', ['user' => $user], 403);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect($request->session()->pull(EnsureShopAccess::INTENDED_KEY, ShopUrl::to('home')));
    }

    /** POST /logout */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(ShopUrl::to('login'));
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['email' => $message])->redirectTo(ShopUrl::to('login'));
    }
}
