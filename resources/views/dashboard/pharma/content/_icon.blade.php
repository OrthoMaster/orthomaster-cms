{{-- Pastille d'une catégorie : sa couleur et son pictogramme blanc (ou un point de couleur sans pictogramme). $s, $size --}}
<span class="pc-icon" style="width: {{ $size }}px; height: {{ $size }}px; background: {{ $s->color }}">
    @if ($s->icon && isset(\App\Models\PharmaSymptom::ICONS[$s->icon]))
        <img src="{{ asset('pharma-app/categories/' . $s->icon . '.svg') }}" alt="">
    @endif
</span>
