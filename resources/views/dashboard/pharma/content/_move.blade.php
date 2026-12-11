{{-- Monter / descendre un élément d'une liste. $route, $first, $last --}}
<form method="POST" action="{{ $route }}">
    @csrf
    <input type="hidden" name="dir" value="up">
    <button type="submit" class="btn btn-sm btn-default" title="Monter" @disabled($first)><i class="voyager-angle-up"></i></button>
</form>
<form method="POST" action="{{ $route }}">
    @csrf
    <input type="hidden" name="dir" value="down">
    <button type="submit" class="btn btn-sm btn-default" title="Descendre" @disabled($last)><i class="voyager-angle-down"></i></button>
</form>
