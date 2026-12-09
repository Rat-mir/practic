@extends('admin.layouts.app')

@section('title', 'Страны')

@section('content')
    <h1>Страны</h1>

    @if (session('success'))
        <p role="status">
            {{ session('success') }}
        </p>
    @endif

    <p>
        <a href="{{ route('admin.countries.create') }}">
            Добавить страну
        </a>
    </p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Действия</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($countries as $country)
                <tr>
                    <td>{{ $country->id }}</td>

                    <td>{{ $country->name }}</td>

                    <td>
                        <a href="{{ route('admin.countries.edit', $country) }}">
                            Изменить
                        </a>

                        <form
                            method="POST"
                            action="{{ route('admin.countries.destroy', $country) }}"
                            onsubmit="return confirm('Удалить страну?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit">
                                Удалить
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">
                        Страны пока не добавлены.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $countries->links('pagination::simple-default') }}

    <p>
        <a href="{{ route('admin.dashboard') }}">
            На главную
        </a>
    </p>
@endsection