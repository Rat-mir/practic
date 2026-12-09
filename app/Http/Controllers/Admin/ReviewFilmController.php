<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReviewFilmController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'film_id' => ['nullable', 'integer', Rule::exists('movies', 'id')],
        ]);

        return view('admin.reviews.index', [
            'reviews' => Review::with(['movie', 'user'])
                ->when($data['film_id'] ?? null, fn ($q, $id) => $q->where('movie_id', $id))
                ->orderByDesc('id')->paginate(15)->withQueryString(),
            'films' => Movie::withTrashed()->orderBy('title')->get(),
        ]);
    }

    public function approved(Review $review)
    {
        $review->update(['is_approved' => true]);

        return back()->with('status', 'Отзыв одобрен.');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('status', 'Отзыв удалён.');
    }
}
