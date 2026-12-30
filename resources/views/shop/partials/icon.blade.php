@php
    $paths = [
        'home'   => '<path d="M4 11l8-7 8 7v9h-5v-6H9v6H4z"/>',
        'user'   => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1-5 4-7 8-7s7 2 8 7"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
        'list'   => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'cart'   => '<path d="M3 4h2.5l2.2 11h10.6l2-8H6.3"/><circle cx="9.5" cy="19.5" r="1.4"/><circle cx="17" cy="19.5" r="1.4"/>',
        'minus'  => '<path d="M5 12h14"/>',
        'plus'   => '<path d="M12 5v14M5 12h14"/>',
        'trash'  => '<path d="M5 7h14M9 7V4h6v3M7 7l1 13h8l1-13M10.5 11v5M13.5 11v5"/>',
        'logout' => '<path d="M14 4H5v16h9M10 12h10M17 8.5l3.5 3.5-3.5 3.5"/>',
    ];
@endphp
<svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $paths[$name] !!}</svg>
