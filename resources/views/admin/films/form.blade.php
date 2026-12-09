@extends('admin.layouts.app')
@section('title', $film->exists ? 'Редактирование фильма' : 'Новый фильм')
@section('content')
    <h1>{{ $film->exists ? 'Редактирование фильма' : 'Новый фильм' }}</h1>
    <form class="card" method="POST" action="{{ $film->exists ? route('admin.films.update', $film) : route('admin.films.store') }}">
        @csrf
        @if ($film->exists) @method('PUT') @endif
        <label for="title">Название</label>
        <input id="title" name="title" maxlength="255" value="{{ old('title', $film->title) }}" required>
        <label for="description">Описание</label>
        <textarea id="description" name="description" rows="6" maxlength="20000">{{ old('description', $film->description) }}</textarea>
        <label for="release_year">Год выпуска</label>
        <input id="release_year" name="release_year" type="number" min="1888" max="2100" value="{{ old('release_year', $film->release_year) }}">
        <label for="country_id">Страна</label>
        <select id="country_id" name="country_id" required>
            <option value="">Выберите страну</option>
            @foreach ($countries as $country)
                <option value="{{ $country->id }}" @selected(old('country_id', $film->country_id) == $country->id)>
                    {{ $country->name }}{{ $country->trashed() ? ' (удалена)' : '' }}
                </option>
            @endforeach
        </select>
        <label for="duration">Продолжительность, минут</label>
        <input id="duration" name="duration" type="number" min="1" max="65535" value="{{ old('duration', $film->duration ?: 90) }}" required>
        <label for="age">Возрастное ограничение</label>
        <input id="age" name="age" type="number" min="0" max="21" value="{{ old('age', $film->age ?? 0) }}" required>
        @foreach (['link_img' => 'Ссылка на постер', 'link_kinopoisk' => 'Ссылка на Кинопоиск', 'link_video' => 'Ссылка на видео'] as $field => $label)
            <label for="{{ $field }}">{{ $label }}</label>
            <input id="{{ $field }}" name="{{ $field }}" type="url" maxlength="255" value="{{ old($field, $film->$field) }}" @required($field === 'link_video')>
        @endforeach
        <p>Жанры назначаются на отдельной странице после сохранения фильма.</p>
        <div class="toolbar"><button>Сохранить</button><a href="{{ route('admin.films.index') }}">Отмена</a></div>
    </form>
@endsection
