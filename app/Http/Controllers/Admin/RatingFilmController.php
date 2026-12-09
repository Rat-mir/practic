<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RatingFilmController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'film_id' => ['nullable', 'integer', Rule::exists('movies', 'id')],
        ]);

        return view('admin.ratings.index', [
            'ratings' => Rating::with(['movie', 'user'])
                ->when($data['film_id'] ?? null, fn ($q, $id) => $q->where('movie_id', $id))
                ->orderByDesc('id')->paginate(15)->withQueryString(),
            'films' => Movie::withTrashed()->orderBy('title')->get(),
        ]);
    }

    public function destroy(Rating $rating)
    {
        $rating->delete();

        return back()->with('status', 'Оценка удалена.');
    }
}
