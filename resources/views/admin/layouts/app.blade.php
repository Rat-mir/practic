<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Админка') — Kinotower</title>
    <link rel="stylesheet" href="{{ asset('admin/admin.css') }}">
    <script src="{{ asset('admin/admin.js') }}" defer></script>
</head>
<body>
    <header class="header">
        <a class="brand" href="{{ route('admin.dashboard') }}">
            KINOTOWER
        </a>

        @auth('admin')
            <div class="account">
                <span>{{ auth('admin')->user()->name }}</span>

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit">Выйти</button>
                </form>
            </div>
        @endauth
    </header>

    <main class="container">
        @auth('admin')
            <nav class="menu" aria-label="Разделы админки">
                <a href="{{ route('admin.dashboard') }}">Главная</a>
                <a href="{{ route('admin.countries.index') }}">Страны</a>
                <a href="{{ route('admin.categories.index') }}">Жанры</a>
                <a href="{{ route('admin.films.index') }}">Фильмы</a>
                <a href="{{ route('admin.users.index') }}">Пользователи</a>
                <a href="{{ route('admin.reviews.index') }}">Отзывы</a>
                <a href="{{ route('admin.ratings.index') }}">Оценки</a>
            </nav>
        @endauth
        @if (session('status'))
            <div class="notice" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="error" role="alert"><ul>
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul></div>
        @endif
        @yield('content')
    </main>
</body>
</html>
