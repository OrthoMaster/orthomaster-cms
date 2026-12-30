{{-- Message de réussite et erreurs, en haut d'une page --}}
@if (session('notice'))<p class="notice" role="status">{{ session('notice') }}</p>@endif
@if ($errors->any())
    <div class="alert" role="alert">@foreach (array_unique($errors->all()) as $error)<p>{{ $error }}</p>@endforeach</div>
@endif
