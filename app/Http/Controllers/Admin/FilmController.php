<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FilmController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'country_id' => ['nullable', 'integer', Rule::exists('countries', 'id')->withoutTrashed()],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->withoutTrashed()],
        ]);

        $films = Movie::with(['country', 'categories'])
            ->when($filters['country_id'] ?? null, fn ($q, $id) => $q->where('country_id', $id))
            ->when($filters['category_id'] ?? null, fn ($q, $id) => $q->whereHas(
                'categories', fn ($genres) => $genres->where('categories.id', $id)
            ))
            ->orderByDesc('id')->paginate(15)->withQueryString();

        return view('admin.films.index', [
            'films' => $films,
            'countries' => Country::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return $this->form(new Movie);
    }

    public function store(Request $request)
    {
        $film = Movie::create($this->validated($request));

        return to_route('admin.films.show', $film)->with('status', 'Фильм добавлен. Назначьте ему жанры.');
    }

    public function show(Movie $film)
    {
        return view('admin.films.show', [
            'film' => $film->load(['country', 'categories'])->loadAvg('ratings', 'score'),
        ]);
    }

    public function edit(Movie $film)
    {
        return $this->form($film);
    }

    public function update(Request $request, Movie $film)
    {
        $film->update($this->validated($request, $film));

        return to_route('admin.films.show', $film)->with('status', 'Фильм обновлён.');
    }

    public function destroy(Movie $film)
    {
        $film->delete();

        return to_route('admin.films.index')->with('status', 'Фильм удалён.');
    }

    private function form(Movie $film)
    {
        return view('admin.films.form', [
            'film' => $film,
            'countries' => Country::withTrashed()
                ->where(fn ($q) => $q->whereNull('deleted_at')->orWhere('id', $film->country_id))
                ->orderBy('name')->get(),
        ]);
    }

    private function validated(Request $request, ?Movie $film = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:20000'],
            'release_year' => ['nullable', 'integer', 'between:1888,2100'],
            'duration' => ['sometimes', 'required', 'integer', 'between:1,65535'],
            'age' => ['sometimes', 'required', 'integer', 'between:0,21'],
            'link_img' => ['nullable', 'url:http,https', 'max:255'],
            'link_kinopoisk' => ['nullable', 'url:http,https', 'max:255'],
            'link_video' => ['sometimes', 'required', 'url:http,https', 'max:255'],
            'country_id' => ['required', 'integer', Rule::exists('countries', 'id')->where(
                fn ($q) => $q->where(fn ($q) => $q->whereNull('deleted_at')->orWhere('id', $film?->country_id))
            )],
        ]);
    }
}
