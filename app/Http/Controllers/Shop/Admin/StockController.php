<?php

namespace App\Http\Controllers\Shop\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shop\ProductVariant;
use App\Models\Shop\StockMovement;
use App\Services\Shop\StockException;
use App\Services\Shop\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/** Stock de la boutique (CMS). */
class StockController extends Controller
{
    /** GET /admin/shop/stock */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $variants = ProductVariant::with('product')
            ->where('active_flg', true)
            ->whereHas('product', fn ($q) => $q->whereNull('deleted_at'))
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('sku', 'like', "%{$search}%")
                ->orWhereHas('product', fn ($p) => $p->where('name', 'like', "%{$search}%"))))
            ->when($request->boolean('low'), fn ($q) => $q->whereColumn('stock', '<=', 'stock_alert'))
            ->orderBy('stock')->orderBy('id')
            ->paginate(50)->withQueryString();

        return view('shop.admin.stock.index', compact('variants'));
    }

    /** GET /admin/shop/stock/{variant} */
    public function show(ProductVariant $variant)
    {
        return view('shop.admin.stock.show', [
            'variant'   => $variant->load('product'),
            'movements' => $variant->movements()->with('user')->paginate(50),
        ]);
    }

    /** POST /admin/shop/stock/{variant} */
    public function move(Request $request, ProductVariant $variant, StockService $stock)
    {
        $data = $request->validate([
            'reason'   => ['required', Rule::in(StockMovement::MANUAL_REASONS)],
            'quantity' => 'required|integer|between:-99999,99999|not_in:0',
            'note'     => 'nullable|string|max:200',
        ], [
            'quantity.required' => 'Indiquez une quantité.',
            'quantity.integer'  => 'La quantité doit être un nombre entier.',
            'quantity.not_in'   => 'La quantité ne peut pas être 0.',
        ]);

        // Le sens suit le motif ; seule une correction accepte les deux.
        $quantity = match ($data['reason']) {
            'reception', 'return' => abs($data['quantity']),
            'loss'                => -abs($data['quantity']),
            default               => (int) $data['quantity'],
        };

        try {
            $variant = $stock->move($variant->id, $quantity, $data['reason'], $data['note'] ?? null, Auth::id());
        } catch (StockException $e) {
            return back()->withInput()->withErrors(['quantity' => $e->getMessage()]);
        }

        return back()->with(['message' => "Stock mis à jour : {$variant->stock}.", 'alert-type' => 'success']);
    }
}
