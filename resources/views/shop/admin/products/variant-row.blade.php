<tr>
    <td>
        <input type="hidden" name="variants[{{ $i }}][id]" value="{{ $row['id'] ?? '' }}">
        <input class="form-control" name="variants[{{ $i }}][name]" maxlength="80" placeholder="Blanc, Bois…" aria-label="Nom de la version" value="{{ $row['name'] ?? '' }}">
    </td>
    <td><input class="form-control" name="variants[{{ $i }}][sku]" maxlength="60" aria-label="Référence" value="{{ $row['sku'] ?? '' }}"></td>
    <td><input class="form-control" name="variants[{{ $i }}][price_ht]" inputmode="decimal" required aria-label="Prix HT" value="{{ str_replace('.', ',', $row['price_ht'] ?? '') }}"></td>
    <td><input class="form-control" name="variants[{{ $i }}][cost_ht]" inputmode="decimal" aria-label="Prix d'achat HT" value="{{ str_replace('.', ',', $row['cost_ht'] ?? '') }}"></td>
    <td>
        @if (!empty($row['id']))
            {{-- Le stock d'une version existante se change dans l'onglet Stock, pour garder le journal --}}
            <a href="{{ route('shop.admin.stock.show', $row['id']) }}">{{ $row['stock'] ?? 'Voir' }}</a>
        @else
            <input class="form-control" name="variants[{{ $i }}][stock]" type="number" min="0" aria-label="Stock de départ" value="{{ $row['stock'] ?? 0 }}">
        @endif
    </td>
    <td><input class="form-control" name="variants[{{ $i }}][stock_alert]" type="number" min="0" aria-label="Alerte de stock" value="{{ $row['stock_alert'] ?? 3 }}"></td>
    <td><button type="button" class="btn btn-sm btn-danger remove-variant">Retirer</button></td>
</tr>
