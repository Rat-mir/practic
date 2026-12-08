@extends('admin.layouts.app')

@section('title', 'Главная')

@section('content')
    <h1>Панель управления</h1>
    <p>Добро пожаловать, {{ auth('admin')->user()->name }}.</p>

    <div class="stats">
        <section class="card">
            <h2>Фильмы</h2>
            <strong>{{ $moviesCount }}</strong>
        </section>

        <section class="card">
            <h2>Категории</h2>
            <strong>{{ $categoriesCount }}</strong>
        </section>

        <section class="card">
            <h2>Страны</h2>
            <strong>{{ $countriesCount }}</strong>
        </section>
    </div>
@endsection