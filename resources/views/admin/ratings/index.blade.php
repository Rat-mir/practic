@extends('admin.layouts.app')
@section('title', 'Оценки')
@section('content')
    <h1>Оценки фильмов</h1>
    @include('admin.partials.film-filter', ['action' => route('admin.ratings.index')])
    <div class="table-wrap"><table>
        <thead><tr><th>Фильм</th><th>Пользователь</th><th>Оценка</th><th>Дата</th><th>Действие</th></tr></thead><tbody>
        @forelse ($ratings as $rating)
            <tr>
                <td>{{ $rating->movie?->title ?? 'Фильм отсутствует' }}</td>
                <td>{{ $rating->user?->name ?? 'Пользователь отсутствует' }}{{ $rating->user?->trashed() ? ' (удалён)' : '' }}</td>
                <td>{{ $rating->score }} / 5</td><td>{{ $rating->created_at?->format('d.m.Y H:i') }}</td>
                <td><form method="POST" action="{{ route('admin.ratings.destroy', $rating) }}" data-confirm="Удалить оценку окончательно?">
                    @csrf @method('DELETE')<button class="danger">Удалить</button>
                </form></td>
            </tr>
        @empty
            <tr><td colspan="5">Оценки не найдены.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $ratings->links('admin.partials.pagination') }}
@endsection
