<?php

namespace App\Http\Controllers\Shop\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shop\PromoCode;
use App\Support\Shop\Money;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Codes promo de la boutique (CMS). */
class PromoCodeController extends Controller
{
    public function index()
    {
        return view('shop.admin.promos.index', ['promos' => PromoCode::withCount('uses')->latest('id')->paginate(50)]);
    }

    public function create()
    {
        return view('shop.admin.promos.form', ['promo' => new PromoCode(['type' => PromoCode::TYPE_PERCENT, 'active_flg' => true])]);
    }

    public function store(Request $request)
    {
        PromoCode::create($this->data($request));

        return redirect()->route('shop.admin.promos.index')->with(['message' => 'Code enregistré.', 'alert-type' => 'success']);
    }

    public function edit(PromoCode $promo)
    {
        return view('shop.admin.promos.form', ['promo' => $promo->loadCount('uses')]);
    }

    public function update(Request $request, PromoCode $promo)
    {
        $promo->update($this->data($request, $promo));

        return redirect()->route('shop.admin.promos.index')->with(['message' => 'Code enregistré.', 'alert-type' => 'success']);
    }

    /** Un code déjà utilisé se désactive : le supprimer effacerait le décompte de ses utilisations. */
    public function destroy(PromoCode $promo)
    {
        if ($promo->uses()->exists()) {
            return back()->withErrors(['code' => 'Ce code a déjà servi : désactivez-le au lieu de le supprimer.']);
        }
        $promo->delete();

        return redirect()->route('shop.admin.promos.index')->with(['message' => 'Code supprimé.', 'alert-type' => 'success']);
    }

    private function data(Request $request, ?PromoCode $promo = null): array
    {
        $request->merge([
            'code'   => PromoCode::normalize((string) $request->input('code')),
            'value'  => Money::parse($request->input('value')),
            'min_ht' => Money::parse($request->input('min_ht')),
        ]);

        return $request->validate([
            'code'              => ['required', 'max:40', 'regex:/^[A-Z0-9_-]+$/', Rule::unique('shop_promo_codes', 'code')->ignore($promo?->id)],
            'type'              => ['required', Rule::in([PromoCode::TYPE_PERCENT, PromoCode::TYPE_AMOUNT])],
            'value'             => ['required', 'numeric', 'decimal:0,2', 'gt:0', $request->input('type') === PromoCode::TYPE_PERCENT ? 'max:100' : 'max:99999'],
            'starts_on'         => 'nullable|date',
            'ends_on'           => ['nullable', 'date', $request->filled('starts_on') ? 'after_or_equal:starts_on' : 'nullable'],
            'min_ht'            => 'nullable|numeric|decimal:0,2|min:0|max:99999',
            'max_uses'          => 'nullable|integer|min:1|max:1000000',
            'max_uses_per_user' => 'nullable|integer|min:1|max:1000000',
        ], [
            'code.required'          => 'Indiquez le code.',
            'code.regex'             => 'Le code n’accepte que des lettres sans accent, des chiffres et les tirets.',
            'code.unique'            => 'Ce code existe déjà.',
            'value.*'                => 'Indiquez une remise valable (100 % au plus).',
            'ends_on.after_or_equal' => 'La fin doit suivre le début.',
            'min_ht.*'               => 'Le minimum doit être un montant.',
            'max_uses.*'             => 'La limite doit être un nombre entier.',
            'max_uses_per_user.*'    => 'La limite par client doit être un nombre entier.',
        ]) + ['active_flg' => $request->boolean('active_flg')];
    }
}
