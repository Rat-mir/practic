@extends('admin.layouts.app')

@section('title', 'Вход')

@section('content')
    <section class="card login">
        <h1>Вход в админку</h1>
        <p>Управление онлайн-кинотеатром Kinotower</p>

        @if ($errors->any())
            <div class="error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('admin.login.submit') }}"
              data-login-form>
            @csrf

            <label for="email">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                autocomplete="username"
                required
                autofocus
            >

            <label for="password">Пароль</label>
            <input
                id="password"
                type="password"
                name="password"
                autocomplete="current-password"
                required
            >

            <button type="submit">Войти</button>
        </form>
    </section>
@endsection