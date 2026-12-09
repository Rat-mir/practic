<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryFilmController extends Controller
{
    public function index(Movie $film)
    {
        return view('admin.film-categories.index', [
            'film' => $film,
            'categories' => $film->categories()->orderBy('name')->paginate(15),
        ]);
    }

    public function create(Movie $film)
    {
        return view('admin.film-categories.create', [
            'film' => $film,
            'categories' => Category::whereDoesntHave('movies', fn ($q) => $q->where('movies.id', $film->id))
                ->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, Movie $film)
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->withoutTrashed()],
        ]);

        // The composite primary key prevents duplicate links, including concurrent requests.
        \Illuminate\Support\Facades\DB::table('category_movie')->insertOrIgnore([
            'movie_id' => $film->id,
            'category_id' => $data['category_id'],
        ]);

        return to_route('admin.films.categories.index', $film)->with('status', 'Жанр назначен.');
    }

    public function destroy(Movie $film, string $category)
    {
        $linkedCategory = $film->categories()->findOrFail($category);
        $film->categories()->detach($linkedCategory->id);

        return to_route('admin.films.categories.index', $film)->with('status', 'Жанр убран у фильма.');
    }
}
