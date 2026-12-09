@extends('admin.layouts.app')

@section('title', 'Форма страны')

@section('content')
    <h1>
        {{ $country->exists ? 'Изменить страну' : 'Добавить страну' }}
    </h1>

    @if ($errors->any())
        <div role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ $country->exists
            ? route('admin.countries.update', $country)
            : route('admin.countries.store') }}"
    >
        @csrf

        @if ($country->exists)
            @method('PUT')
        @endif

        <label for="name">
            Название страны
        </label>

        <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name', $country->name) }}"
            maxlength="255"
            required
        >

        <button type="submit">
            Сохранить
        </button>
    </form>

    <p>
        <a href="{{ route('admin.countries.index') }}">
            Вернуться к списку
        </a>
    </p>
@endsection