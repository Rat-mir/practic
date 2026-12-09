@extends('admin.layouts.app')
@section('title', 'Фильмы')
@section('content')
    <div class="toolbar"><h1>Фильмы</h1><a class="button" href="{{ route('admin.films.create') }}">Добавить фильм</a></div>
    <form class="card filters" method="GET" action="{{ route('admin.films.index') }}">
        <div><label for="country_id">Страна</label><select id="country_id" name="country_id">
            <option value="">Все страны</option>
            @foreach ($countries as $country)
                <option value="{{ $country->id }}" @selected(request('country_id') == $country->id)>{{ $country->name }}</option>
            @endforeach
        </select></div>
        <div><label for="category_id">Жанр</label><select id="category_id" name="category_id">
            <option value="">Все жанры</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select></div>
        <button>Применить</button><a href="{{ route('admin.films.index') }}">Сбросить</a>
    </form>
    <div class="table-wrap"><table>
        <thead><tr><th>Название</th><th>Год</th><th>Страна</th><th>Жанры</th><th>Действия</th></tr></thead>
        <tbody>
        @forelse ($films as $film)
            <tr>
                <td><a href="{{ route('admin.films.show', $film) }}">{{ $film->title }}</a></td>
                <td>{{ $film->release_year ?? '—' }}</td><td>{{ $film->country?->name ?? '—' }}</td>
                <td>{{ $film->categories->pluck('name')->join(', ') ?: '—' }}</td>
                <td class="actions">
                    <a href="{{ route('admin.films.edit', $film) }}">Изменить</a>
                    <form method="POST" action="{{ route('admin.films.destroy', $film) }}" data-confirm="Удалить фильм?">
                        @csrf @method('DELETE')<button class="danger">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Фильмы не найдены.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $films->links('admin.partials.pagination') }}
@endsection
