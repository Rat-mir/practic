@extends('admin.layouts.app')
@section('title', $title)
@section('content')
    <h1>{{ $item->exists ? 'Изменить' : 'Добавить' }}: {{ $title }}</h1>
    <form class="card" method="POST" action="{{ $item->exists ? route('admin.'.$resource.'.update', $item) : route('admin.'.$resource.'.store') }}">
        @csrf
        @if ($item->exists) @method('PUT') @endif
        <label for="name">Название</label>
        <input id="name" name="name" maxlength="255" value="{{ old('name', $item->name) }}" required>
        <div class="toolbar">
            <button>Сохранить</button>
            <a href="{{ route('admin.'.$resource.'.index') }}">Отмена</a>
        </div>
    </form>
@endsection
