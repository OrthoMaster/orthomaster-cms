@extends('shop.admin.layout', ['title' => 'Rayons'])

@section('body')
    <div class="row">
        <div class="col-md-8">
            <div class="panel panel-bordered"><div class="panel-body table-responsive">
                <table class="table table-hover">
                    <thead><tr><th></th><th>Rayon</th><th class="shop-num">Ordre</th><th class="shop-num">Produits</th><th>État</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>@if ($category->image)<img class="shop-thumb" src="{{ $category->imageUrl() }}" alt="">@endif</td>
                                <td><strong>{{ $category->name }}</strong></td>
                                <td class="shop-num">{{ $category->position }}</td>
                                <td class="shop-num">{{ $category->products_count }}</td>
                                <td><span class="label label-{{ $category->active_flg ? 'success' : 'default' }}">{{ $category->active_flg ? 'Actif' : 'Masqué' }}</span></td>
                                <td class="shop-num">
                                    <a class="btn btn-sm btn-primary" href="{{ route('shop.admin.categories.index', ['edit' => $category->id]) }}">Modifier</a>
                                    <form style="display: inline" method="post" action="{{ route('shop.admin.categories.destroy', $category) }}" onsubmit="return confirm('Supprimer ce rayon ?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Supprimer</button></form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6">Aucun rayon pour l'instant.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div></div>
        </div>
        <div class="col-md-4">
            <form class="panel panel-bordered" method="post" enctype="multipart/form-data" action="{{ $editing ? route('shop.admin.categories.update', $editing) : route('shop.admin.categories.store') }}">
                @csrf
                @if ($editing) @method('PUT') @endif
                <div class="panel-heading"><h4 class="panel-title">{{ $editing ? 'Modifier « ' . $editing->name . ' »' : 'Nouveau rayon' }}</h4></div>
                <div class="panel-body">
                    <div class="form-group"><label for="name">Nom</label><input class="form-control" id="name" name="name" maxlength="80" required value="{{ old('name', $editing?->name) }}"></div>
                    <div class="form-group"><label for="position">Ordre</label><input class="form-control" id="position" name="position" type="number" min="0" value="{{ old('position', $editing?->position) }}" placeholder="À la suite"></div>
                    <div class="form-group"><label for="image">Image</label><input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"></div>
                    <div class="checkbox"><label><input type="checkbox" name="active_flg" value="1" @checked(old('_token') ? old('active_flg') : ($editing?->active_flg ?? true))> Visible dans la boutique</label></div>
                </div>
                <div class="panel-footer">
                    <button class="btn btn-success" type="submit">Enregistrer</button>
                    @if ($editing)<a class="btn btn-default" href="{{ route('shop.admin.categories.index') }}">Annuler</a>@endif
                </div>
            </form>
        </div>
    </div>
@stop
