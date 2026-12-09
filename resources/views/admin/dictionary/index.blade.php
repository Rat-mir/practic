@extends('admin.layouts.app')
@section('title', $title)
@section('content')
    <div class="toolbar">
        <h1>{{ $title }}</h1>
        <a class="button" href="{{ route('admin.'.$resource.'.create') }}">Добавить</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>ID</th><th>Название</th><th>Действия</th></tr></thead>
            <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $item->id }}</td><td>{{ $item->name }}</td>
                    <td class="actions">
                        <a href="{{ route('admin.'.$resource.'.edit', $item) }}">Изменить</a>
                        <form method="POST" action="{{ route('admin.'.$resource.'.destroy', $item) }}" data-confirm="Удалить запись?">
                            @csrf @method('DELETE')
                            <button class="danger">Удалить</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3">Записей пока нет.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links('admin.partials.pagination') }}
@endsection
