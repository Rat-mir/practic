@extends('admin.layouts.app')

@section('title', 'Главная')

@section('content')
    <h1>Панель управления</h1>
    <p>Добро пожаловать, {{ auth('admin')->user()->name }}.</p>

    <p>Выберите раздел, чтобы управлять каталогом, зрителями и модерацией.</p>
    <div class="stats">
        @foreach ([['films', 'Фильмы', $moviesCount, 'Каталог, фильтры и жанры'], ['categories', 'Жанры', $categoriesCount, 'Справочник жанров'], ['countries', 'Страны', $countriesCount, 'Страны производства'], ['users', 'Пользователи', $usersCount, 'Зрители и восстановление аккаунтов'], ['reviews', 'Отзывы', $reviewsCount, 'Одобрение и удаление отзывов'], ['ratings', 'Оценки', $ratingsCount, 'Оценки зрителей от 1 до 5']] as [$section, $title, $count, $description])
            <a class="card stat-link" href="{{ route('admin.'.$section.'.index') }}">
                <h2>{{ $title }}</h2><strong>{{ $count }}</strong><p>{{ $description }}</p><span>Открыть раздел →</span>
            </a>
        @endforeach
    </div>
    <div class="toolbar">
        <p>Ожидают проверки: <strong>{{ $pendingReviewsCount }}</strong> отзывов.</p>
        <a href="{{ route('admin.users.index', ['status' => 'deleted']) }}">Удалённые пользователи: {{ $deletedUsersCount }}</a>
    </div>
    <div class="toolbar"><h2>Последние фильмы</h2><a class="button" href="{{ route('admin.films.create') }}">Добавить фильм</a></div>
    <div class="film-grid">
        @forelse ($latestFilms as $film)
            <article class="card">
                <p class="film-meta">{{ $film->release_year }} · {{ $film->country?->name }} · {{ $film->duration }} мин · {{ $film->age }}+</p>
                <h3><a href="{{ route('admin.films.show', $film) }}">{{ $film->title }}</a></h3>
                <p>{{ $film->categories->pluck('name')->join(' · ') }}</p>
                <p>{{ \Illuminate\Support\Str::limit($film->description, 140) }}</p>
                <span>{{ $film->ratings_avg_score === null ? 'Пока без оценок' : number_format($film->ratings_avg_score, 1).' / 5' }}</span>
            </article>
        @empty
            <p>Каталог пока пуст. Добавьте первый фильм.</p>
        @endforelse
    </div>
@endsection
