<?php

use App\Models\Admin;
use App\Models\Category;
use App\Models\Country;
use App\Models\Movie;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\ShowcaseSeeder;

it('provides populated paginated administration sections without duplicating or resetting data', function () {
    $this->seed(ShowcaseSeeder::class);
    $restored = User::onlyTrashed()->firstOrFail();
    $restored->restore();
    $film = Movie::firstOrFail();
    $film->update(['description' => 'Отредактировано администратором']);
    $this->seed(ShowcaseSeeder::class);
    expect(Movie::count())->toBe(32);
    expect(Country::count())->toBe(20);
    expect(Category::count())->toBe(20);
    expect(User::withTrashed()->count())->toBe(36);
    expect(User::onlyTrashed()->count())->toBe(5);
    expect(Review::count())->toBe(96);
    expect(Rating::count())->toBe(96);
    expect($film->fresh()->description)->toBe('Отредактировано администратором');
    expect($restored->fresh()->trashed())->toBeFalse();
    $this->actingAs(Admin::factory()->create(), 'admin');
    foreach (['countries', 'categories', 'films', 'users', 'reviews', 'ratings'] as $section) {
        $this->get('/admin/'.$section)->assertOk()->assertSee('Страница 1 из');
        $this->get('/admin/'.$section.'?page=2')->assertOk()->assertSee('Страница 2 из');
    }
    $this->get('/admin')->assertOk()->assertSee('Последние фильмы')->assertSee('Ожидают проверки')
        ->assertSee(Movie::latest('id')->first()->title);
    $this->get('/admin/films/'.$film->id)->assertOk()->assertSee('Продолжительность:')->assertSee('Отредактировано администратором');
    $this->get('/admin/films/'.$film->id.'/categories')->assertOk()->assertSee($film->categories->first()->name);
    $this->get('/admin/users?status=deleted')->assertOk()->assertSee('Восстановить');
    $this->get('/admin/reviews?film_id='.$film->id)->assertOk()
        ->assertViewHas('reviews', fn ($reviews) => $reviews->total() === 3);
    $this->get('/admin/ratings?film_id='.$film->id)->assertOk()
        ->assertViewHas('ratings', fn ($ratings) => $ratings->total() === 3);
});
