<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Models\Movie;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'moviesCount' => Movie::count(),
            'categoriesCount' => Category::count(),
            'countriesCount' => Country::count(),
        ]);
    }
}