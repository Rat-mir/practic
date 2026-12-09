<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function signup(Request $request)
    {
        $v = $request->validate([
            'fio' => 'required|string|min:2|max:150', 'email' => 'required|string|email|min:4|max:50|unique:users,email',
            'password' => 'required|string|min:6|max:65536', 'birthday' => 'required|date',
            'gender_id' => 'required|integer|exists:genders,id',
        ]);

        return DB::transaction(function () use ($v) {
            $v['name'] = $v['fio'];
            unset($v['fio']);
            $user = User::create($v);

            return $this->token($user, 201);
        });
    }

    public function signin(Request $request)
    {
        $v = $request->validate(['email' => 'required|string|email|min:4|max:50', 'password' => 'required|string|min:6|max:65536']);
        $user = User::where('email', $v['email'])->first();
        if (! $user || ! password_verify($v['password'], $user->password)) {
            return response()->json(['status' => 'invalid', 'message' => 'Wrong email or password'], 401);
        }

        return $this->token($user);
    }

    public function signout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['status' => 'success']);
    }

    private function token(User $user, int $status = 200)
    {
        return response()->json(['status' => 'success', 'token' => $user->createToken('api')->plainTextToken,
            'id' => $user->id, 'fio' => $user->name], $status);
    }
}
