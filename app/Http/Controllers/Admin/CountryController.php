<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CountryController extends Controller
{
    public function index()
    {
        return view('admin.dictionary.index', [
            'items' => Country::orderBy('name')->paginate(15),
            'resource' => 'countries', 'title' => 'Страны',
        ]);
    }

    public function create()
    {
        return view('admin.dictionary.form', [
            'item' => new Country, 'resource' => 'countries', 'title' => 'Страна',
        ]);
    }

    public function store(Request $request)
    {
        Country::create($request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('countries')],
        ]));

        return to_route('admin.countries.index')->with('status', 'Страна добавлена.');
    }

    public function edit(Country $country)
    {
        return view('admin.dictionary.form', [
            'item' => $country, 'resource' => 'countries', 'title' => 'Страна',
        ]);
    }

    public function update(Request $request, Country $country)
    {
        $country->update($request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('countries')->ignore($country)],
        ]));

        return to_route('admin.countries.index')->with('status', 'Страна обновлена.');
    }

    public function destroy(Country $country)
    {
        $country->delete();

        return to_route('admin.countries.index')->with('status', 'Страна удалена.');
    }
}
