@extends('admin.layouts.app')
@section('title', 'Пользователи')
@section('content')
    <h1>Пользователи</h1>
    <form class="filters card" method="GET" action="{{ route('admin.users.index') }}">
        <div><label for="status">Показать</label><select id="status" name="status">
            <option value="active" @selected($status === 'active')>Активные</option>
            <option value="deleted" @selected($status === 'deleted')>Удалённые</option>
            <option value="all" @selected($status === 'all')>Все</option>
        </select></div><button>Применить</button>
    </form>
    <div class="table-wrap"><table>
        <thead><tr><th>Имя</th><th>Email</th><th>Удалён</th><th>Действие</th></tr></thead><tbody>
        @forelse ($users as $user)
            <tr>
                <td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->deleted_at?->format('d.m.Y H:i') ?? 'Нет' }}</td>
                <td>
                    @if ($user->trashed())
                        <form method="POST" action="{{ route('admin.users.restore', $user->id) }}">
                            @csrf @method('PATCH')<button>Восстановить</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" data-confirm="Удалить пользователя?">
                            @csrf @method('DELETE')<button class="danger">Удалить</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="4">Пользователи не найдены.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $users->links('admin.partials.pagination') }}
@endsection
