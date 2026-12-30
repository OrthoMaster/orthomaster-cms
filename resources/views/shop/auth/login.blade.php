@extends('shop.layouts.gate')
@php use App\Support\Shop\ShopUrl; @endphp

@section('title', 'Connexion')

@section('content')
    <div>
        <h1>Connexion</h1>
        <p class="muted">Utilisez votre compte OrthoMaster.</p>
    </div>

    @if ($errors->any())
        <div class="alert" role="alert" id="erreur">{{ $errors->first() }}</div>
    @endif

    <form method="post" action="{{ ShopUrl::to('login.submit') }}">
        @csrf
        <div class="field">
            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email" autocomplete="username" required value="{{ old('email') }}"
                @if ($errors->any()) aria-invalid="true" aria-describedby="erreur" @else autofocus @endif>
        </div>
        <div class="field">
            <label for="password">Mot de passe</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required
                @if ($errors->any()) aria-invalid="true" aria-describedby="erreur" @endif>
        </div>
        <label class="check"><input type="checkbox" name="remember" value="1">Rester connecté</label>
        <button class="btn btn-wide" type="submit">Se connecter</button>
    </form>

    <a href="https://auth.orthomaster.fr/forgot-password">Mot de passe oublié ?</a>
@endsection
