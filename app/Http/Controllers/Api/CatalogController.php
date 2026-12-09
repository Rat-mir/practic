<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApiData;
use App\Models\Category;
use App\Models\Country;
use App\Models\Gender;
use App\Models\Movie;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function films(Request $request)
    {
        $v = $request->validate([
            'page' => 'sometimes|integer|min:1', 'size' => 'sometimes|integer|min:1',
            'sortBy' => 'sometimes|in:name,year,rating', 'sortDir' => 'sometimes|in:asc,desc',
            'category' => 'sometimes|integer|min:0', 'country' => 'sometimes|integer|min:0',
            'search' => 'nullable|string|max:150',
        ]);
        $sort = ['name' => 'title', 'year' => 'release_year', 'rating' => 'ratings_avg_score'][$v['sortBy'] ?? 'name'];
        $query = $this->query()
            ->when($v['category'] ?? 0, fn ($q, $id) => $q->whereHas('categories', fn ($c) => $c->where('categories.id', $id)->whereNull('categories.deleted_at')))
            ->when($v['country'] ?? 0, fn ($q, $id) => $q->where('country_id', $id))
            ->when($v['search'] ?? null, fn ($q, $s) => $q->where('title', 'like', '%'.$s.'%'));
        $page = $query->orderBy($sort, $v['sortDir'] ?? 'asc')->orderBy('id')
            ->paginate($v['size'] ?? 10, ['*'], 'page', $v['page'] ?? 1);

        return response()->json(['page' => $page->currentPage(), 'size' => $page->count(),
            'total' => $page->total(), 'films' => $page->getCollection()->map(fn ($f) => ApiData::film($f))->all()]);
    }

    public function film(string $id)
    {
        $film = $this->query()->find($id);
        if (! $film) {
            $this->missing();
        }

        return response()->json(ApiData::film($film));
    }

    public function reviews(string $id)
    {
        $film = Movie::find($id);
        if (! $film) {
            $this->missing();
        }

        return response()->json(['reviews' => $film->reviews()->where('is_approved', true)->with('user')->orderBy('id')->get()
            ->map(fn ($r) => ApiData::review($r, true))->all()]);
    }

    public function categories()
    {
        return response()->json(['categories' => Category::with('parent')->withCount('movies')->orderBy('id')->get()->map(fn ($c) => [
            'id' => $c->id, 'name' => $c->name, 'parentCategory' => $c->parent?->only(['id', 'name']), 'filmCount' => $c->movies_count,
        ])->all()]);
    }

    public function countries()
    {
        return response()->json(['countries' => Country::withCount('movies')->orderBy('id')->get()->map(fn ($c) => [
            'id' => $c->id, 'name' => $c->name, 'filmCount' => $c->movies_count,
        ])->all()]);
    }

    public function genders()
    {
        return response()->json(['genders' => Gender::orderBy('id')->get(['id', 'name'])]);
    }

    private function query()
    {
        return Movie::with(['country', 'categories'])->withAvg('ratings', 'score')
            ->withCount(['reviews' => fn ($q) => $q->where('is_approved', true)]);
    }

    private function missing(): never
    {
        throw new HttpResponseException(response()->json(['message' => 'Film not found'], 404));
    }
}
