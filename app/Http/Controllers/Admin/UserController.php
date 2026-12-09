<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate(['status' => ['nullable', Rule::in(['active', 'deleted', 'all'])]]);
        $status = $data['status'] ?? 'active';
        $users = User::query();
        if ($status === 'deleted') {
            $users->onlyTrashed();
        } elseif ($status === 'all') {
            $users->withTrashed();
        }

        return view('admin.users.index', [
            'users' => $users->orderByDesc('id')->paginate(15)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function destroy(User $user)
    {
        $user->delete();

        return to_route('admin.users.index')->with('status', 'Пользователь удалён. Его можно восстановить.');
    }

    public function restore(string $user)
    {
        User::onlyTrashed()->findOrFail($user)->restore();

        return to_route('admin.users.index', ['status' => 'deleted'])->with('status', 'Пользователь восстановлен.');
    }
}
