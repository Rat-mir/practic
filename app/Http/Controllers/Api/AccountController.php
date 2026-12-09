<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApiData;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function show(Request $request, string $id)
    {
        $user = $this->owner($request, $id)->load('gender')->loadCount(['reviews', 'ratings']);

        return response()->json(['id' => $user->id, 'fio' => $user->name, 'email' => $user->email,
            'birthday' => $user->birthday?->format('Y-m-d'), 'gender' => $user->gender?->only(['id', 'name']),
            'reviewCount' => $user->reviews_count, 'ratingCount' => $user->ratings_count]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $v = $request->validate(['fio' => 'required|string|min:2|max:150',
            'email' => ['required', 'string', 'email', 'min:4', 'max:50', Rule::unique('users')->ignore($user->id)],
            'birthday' => 'required|date', 'gender_id' => 'required|integer|exists:genders,id']);
        $v['name'] = $v['fio'];
        unset($v['fio']);
        $user->update($v);

        return response()->json(['status' => 'success']);
    }

    public function destroy(Request $request)
    {
        DB::transaction(function () use ($request) {
            $request->user()->tokens()->delete();
            $request->user()->delete();
        });

        return response()->noContent();
    }

    public function reviews(Request $request, string $userId)
    {
        $user = $this->owner($request, $userId);

        return response()->json(['reviews' => $user->reviews()->with('movie')->orderBy('id')->get()->map(fn ($r) => ApiData::review($r))->all()]);
    }

    public function storeReview(Request $request, string $userId)
    {
        $user = $this->owner($request, $userId);
        $v = $request->validate(['film_id' => ['required', 'integer', Rule::exists('movies', 'id')->withoutTrashed()],
            'message' => 'required|string|min:4|max:1024']);
        $review = $user->reviews()->create(['movie_id' => $v['film_id'], 'body' => $v['message'], 'is_approved' => false]);

        return response()->json(ApiData::review($review->load('movie')), 201);
    }

    public function destroyReview(Request $request, string $userId, string $id)
    {
        $review = $this->owner($request, $userId)->reviews()->find($id);
        if (! $review) {
            $this->missing('Review');
        }
        $review->delete();

        return response()->noContent();
    }

    public function ratings(Request $request, string $userId)
    {
        return response()->json(['ratings' => $this->owner($request, $userId)->ratings()->with('movie')->orderBy('id')->get()->map(fn ($r) => ApiData::rating($r))->all()]);
    }

    public function storeRating(Request $request, string $userId)
    {
        $user = $this->owner($request, $userId);
        $v = $request->validate(['film_id' => ['required', 'integer', Rule::exists('movies', 'id')->withoutTrashed()],
            'ball' => 'required|integer|between:1,5']);
        $duplicate = fn () => response()->json(['status' => 'invalid', 'message' => 'Score exist'], 401);
        if ($user->ratings()->where('movie_id', $v['film_id'])->exists()) {
            return $duplicate();
        }
        try {
            $rating = $user->ratings()->create(['movie_id' => $v['film_id'], 'score' => $v['ball']]);
        } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
            return $duplicate();
        }

        return response()->json(ApiData::rating($rating->load('movie')), 201);
    }

    public function destroyRating(Request $request, string $userId, string $id)
    {
        $rating = $this->owner($request, $userId)->ratings()->find($id);
        if (! $rating) {
            $this->missing('Rating');
        }
        $rating->delete();

        return response()->noContent();
    }

    private function owner(Request $request, string $id): User
    {
        $user = User::find($id);
        if (! $user) {
            $this->missing('User');
        }
        if ($user->id !== $request->user()->id) {
            throw new HttpResponseException(response()->json(['message' => 'Forbidden'], 403));
        }

        return $user;
    }

    private function missing(string $resource): never
    {
        throw new HttpResponseException(response()->json(['message' => $resource.' not found'], 404));
    }
}
