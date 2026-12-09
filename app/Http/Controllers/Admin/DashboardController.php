<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Models\Movie;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'moviesCount' => Movie::count(),
            'categoriesCount' => Category::count(),
            'countriesCount' => Country::count(),
            'usersCount' => User::count(),
            'deletedUsersCount' => User::onlyTrashed()->count(),
            'reviewsCount' => Review::count(),
            'pendingReviewsCount' => Review::where('is_approved', false)->count(),
            'ratingsCount' => Rating::count(),
            'latestFilms' => Movie::with(['country', 'categories'])->withAvg('ratings', 'score')->latest('id')->limit(6)->get(),
        ]);
    }
}
