<form class="card filters" method="GET" action="{{ $action }}">
    <div><label for="film_id">Фильм</label><select id="film_id" name="film_id">
        <option value="">Все фильмы</option>
        @foreach ($films as $film)
            <option value="{{ $film->id }}" @selected(request('film_id') == $film->id)>
                {{ $film->title }}{{ $film->trashed() ? ' (удалён)' : '' }}
            </option>
        @endforeach
    </select></div>
    <button>Применить</button><a href="{{ $action }}">Сбросить</a>
</form>
