@extends('admin.layouts.app')
@section('title', 'Отзывы')
@section('content')
    <h1>Отзывы к фильмам</h1>
    @include('admin.partials.film-filter', ['action' => route('admin.reviews.index')])
    <div class="table-wrap"><table>
        <thead><tr><th>Фильм</th><th>Автор</th><th>Отзыв</th><th>Статус</th><th>Действия</th></tr></thead><tbody>
        @forelse ($reviews as $review)
            <tr>
                <td>{{ $review->movie?->title ?? 'Фильм отсутствует' }}</td>
                <td>{{ $review->user?->name ?? 'Пользователь отсутствует' }}{{ $review->user?->trashed() ? ' (удалён)' : '' }}</td>
                <td class="description">{{ $review->body }}</td>
                <td>{{ $review->is_approved ? 'Одобрен' : 'На проверке' }}</td>
                <td class="actions">
                    @unless ($review->is_approved)
                        <form method="POST" action="{{ route('admin.reviews.approved', $review) }}">
                            @csrf @method('PATCH')<button>Одобрить</button>
                        </form>
                    @endunless
                    <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" data-confirm="Удалить отзыв?">
                        @csrf @method('DELETE')<button class="danger">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Отзывы не найдены.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $reviews->links('admin.partials.pagination') }}
@endsection
