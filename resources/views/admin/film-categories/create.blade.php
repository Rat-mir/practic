@extends('admin.layouts.app')
@section('title', 'Добавление жанра')
@section('content')
    <h1>Добавить жанр: {{ $film->title }}</h1>
    @if ($categories->isEmpty())
        <p>Нет доступных жанров. Все назначены или справочник пуст.</p>
    @else
        <form class="card" method="POST" action="{{ route('admin.films.categories.store', $film) }}">
            @csrf
            <label for="category_id">Жанр</label>
            <select id="category_id" name="category_id" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <div class="toolbar"><button>Добавить</button></div>
        </form>
    @endif
    <p><a href="{{ route('admin.films.categories.index', $film) }}">К жанрам фильма</a></p>
@endsection
