@extends('admin.layouts.app')
@section('title', $film->title)
@section('content')
    <h1>{{ $film->title }}</h1>
    <section class="card">
        <p>Год: {{ $film->release_year ?? '—' }}</p>
        <p>Страна: {{ $film->country?->name ?? '—' }}</p>
        <p>Продолжительность: {{ $film->duration }} минут · Возраст: {{ $film->age }}+</p>
        @foreach (['link_video' => 'Видео', 'link_img' => 'Постер', 'link_kinopoisk' => 'Кинопоиск'] as $field => $label)
            @if ($film->$field)<p><a href="{{ $film->$field }}" target="_blank" rel="noopener noreferrer">{{ $label }}</a></p>@endif
        @endforeach
        <p>Жанры: {{ $film->categories->pluck('name')->join(', ') ?: 'Не назначены' }}</p>
        <p>Средняя оценка: {{ $film->ratings_avg_score === null ? 'Нет оценок' : number_format($film->ratings_avg_score, 1).' / 5' }}</p>
        <div class="description">{{ $film->description ?: 'Описание отсутствует.' }}</div>
    </section>
    <div class="toolbar">
        <a href="{{ route('admin.films.edit', $film) }}">Изменить</a>
        <a href="{{ route('admin.films.categories.index', $film) }}">Управлять жанрами</a>
        <a href="{{ route('admin.reviews.index', ['film_id' => $film->id]) }}">Отзывы фильма</a>
        <a href="{{ route('admin.ratings.index', ['film_id' => $film->id]) }}">Оценки фильма</a>
        <a href="{{ route('admin.films.index') }}">К списку</a>
    </div>
@endsection
