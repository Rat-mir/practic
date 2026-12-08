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
        @yield('content')
    </main>
</body>
</html>