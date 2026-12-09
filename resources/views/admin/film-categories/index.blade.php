@extends('admin.layouts.app')
@section('title', 'Жанры фильма')
@section('content')
    <h1>Жанры: {{ $film->title }}</h1>
    <div class="toolbar">
        <a class="button" href="{{ route('admin.films.categories.create', $film) }}">Добавить жанр</a>
        <a href="{{ route('admin.films.show', $film) }}">К фильму</a>
    </div>
    <div class="table-wrap"><table>
        <thead><tr><th>Жанр</th><th>Действие</th></tr></thead><tbody>
        @forelse ($categories as $category)
            <tr>
                <td>{{ $category->name }}{{ $category->trashed() ? ' (удалён из справочника)' : '' }}</td>
                <td><form method="POST" action="{{ route('admin.films.categories.destroy', [$film, $category]) }}" data-confirm="Убрать жанр у этого фильма?">
                    @csrf @method('DELETE')<button class="danger">Убрать у фильма</button>
                </form></td>
            </tr>
        @empty
            <tr><td colspan="2">Жанры не назначены.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $categories->links('admin.partials.pagination') }}
@endsection
