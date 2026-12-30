@php use App\Support\Shop\Money; use App\Support\Shop\ShopUrl; @endphp
<nav class="account-nav" aria-label="Mon compte">
    <a href="{{ ShopUrl::to('orders') }}" @if (ShopUrl::is('orders', 'orders.show')) aria-current="page" @endif>Commandes</a>
    <a href="{{ ShopUrl::to('addresses') }}" @if (ShopUrl::is('addresses', 'addresses.*')) aria-current="page" @endif>Adresses</a>
    <form method="post" action="{{ ShopUrl::to('logout') }}">@csrf<button type="submit">Se déconnecter</button></form>
</nav>
