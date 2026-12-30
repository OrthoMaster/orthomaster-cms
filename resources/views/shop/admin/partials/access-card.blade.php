{{-- Carte « Shop » de la fiche compte. Les boutons visent #shop-access-form, placé hors du formulaire principal. --}}
<div class="panel panel-bordered" id="shop-access">
    <div class="panel-heading">
        <h4 class="panel-title">Shop
            @if ($user->canAccessShop())
                <span class="label label-success">Accès ouvert</span>
            @else
                <span class="label label-default">Pas d'accès</span>
            @endif
        </h4>
    </div>
    <div class="panel-body">
        @if ($user->isShopAdmin())
            <p style="margin: 0">Accès automatique : les administrateurs entrent toujours dans la boutique.</p>
        @elseif ($user->canAccessShop())
            <p>Cet utilisateur peut se connecter à la boutique et commander.</p>
            <button type="submit" form="shop-access-form" name="access" value="0" class="btn btn-danger">Retirer l'accès</button>
        @else
            <p>Cet utilisateur ne peut pas entrer dans la boutique.</p>
            <button type="submit" form="shop-access-form" name="access" value="1" class="btn btn-success">Ouvrir l'accès</button>
        @endif
    </div>
</div>
