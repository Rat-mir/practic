<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.dictionary.index', [
            'items' => Category::orderBy('name')->paginate(15),
            'resource' => 'categories', 'title' => 'Жанры',
        ]);
    }

    public function create()
    {
        return view('admin.dictionary.form', [
            'item' => new Category, 'resource' => 'categories', 'title' => 'Жанр',
        ]);
    }

    public function store(Request $request)
    {
        Category::create($request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categories')],
        ]));

        return to_route('admin.categories.index')->with('status', 'Жанр добавлен.');
    }

    public function edit(Category $category)
    {
        return view('admin.dictionary.form', [
            'item' => $category, 'resource' => 'categories', 'title' => 'Жанр',
        ]);
    }

    public function update(Request $request, Category $category)
    {
        $category->update($request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categories')->ignore($category)],
        ]));

        return to_route('admin.categories.index')->with('status', 'Жанр обновлён.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return to_route('admin.categories.index')->with('status', 'Жанр удалён.');
    }
}
