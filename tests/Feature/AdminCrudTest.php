<?php

use App\Models\Admin;
use App\Models\Category;
use App\Models\Country;
use App\Models\Movie;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\DB;

function catalogFilm(array $attributes = []): Movie
{
    return Movie::create(array_merge([
        'title' => 'Учебный фильм',
        'country_id' => Country::factory()->create()->id,
        'release_year' => 2024,
    ], $attributes));
}

beforeEach(function () {
    $this->actingAs(Admin::factory()->create(), 'admin');
});

it('protects all administration resources from guests', function () {
    auth('admin')->logout();
    foreach (['countries', 'categories', 'films', 'users', 'reviews', 'ratings'] as $section) {
        $this->get('/admin/'.$section)->assertRedirect('/admin/login');
        $this->delete('/admin/'.$section.'/999')->assertRedirect('/admin/login');
    }
});

it('does not authorize an ordinary user as an administrator', function () {
    auth('admin')->logout();
    $this->actingAs(User::factory()->create(), 'web');
    $this->get('/admin/films')->assertRedirect('/admin/login');
});

it('authenticates and logs out administrators', function () {
    auth('admin')->logout();
    $admin = Admin::factory()->create(['password' => 'Test-password-123']);
    $this->post('/admin/login', ['email' => $admin->email, 'password' => 'wrong'])
        ->assertSessionHasErrors('email');
    $this->assertGuest('admin');
    $this->post('/admin/login', ['email' => $admin->email, 'password' => 'Test-password-123'])
        ->assertRedirect('/admin');
    $this->assertAuthenticatedAs($admin, 'admin');
    $this->post('/admin/logout')->assertRedirect('/admin/login');
    $this->assertGuest('admin');
});

it('supports dictionary CRUD validation and forms', function (string $resource, string $model) {
    $this->get('/admin/'.$resource)->assertOk();
    $this->get('/admin/'.$resource.'/create')->assertOk();
    $this->post('/admin/'.$resource, ['name' => 'Тестовое название'])->assertRedirect();
    $item = $model::where('name', 'Тестовое название')->firstOrFail();
    $this->get('/admin/'.$resource.'/'.$item->id.'/edit')->assertOk();
    $this->put('/admin/'.$resource.'/'.$item->id, ['name' => 'Тестовое название'])->assertSessionHasNoErrors();
    $this->post('/admin/'.$resource, ['name' => 'Тестовое название'])->assertSessionHasErrors('name');
    $this->post('/admin/'.$resource, ['name' => ''])->assertSessionHasErrors('name');
    $this->put('/admin/'.$resource.'/'.$item->id, ['name' => 'Новое название'])->assertRedirect();
    expect($item->fresh()->name)->toBe('Новое название');
    $this->delete('/admin/'.$resource.'/'.$item->id)->assertRedirect();
    $this->assertSoftDeleted($item);
    $this->post('/admin/'.$resource, ['name' => 'Новое название'])->assertSessionHasErrors('name');
    $this->get('/admin/'.$resource.'/'.$item->id.'/edit')->assertNotFound();
})->with([
    ['countries', Country::class],
    ['categories', Category::class],
]);

it('creates updates shows and soft deletes films', function () {
    $country = Country::factory()->create();
    $this->get('/admin/films/create')->assertOk();
    $this->post('/admin/films', [
        'title' => 'Новый фильм', 'country_id' => $country->id, 'release_year' => 2025,
    ])->assertRedirect();
    $film = Movie::where('title', 'Новый фильм')->firstOrFail();
    $this->get('/admin/films/'.$film->id)->assertOk()->assertSee('Новый фильм');
    $this->get('/admin/films/'.$film->id.'/edit')->assertOk();
    $this->put('/admin/films/'.$film->id, [
        'title' => 'Изменённый фильм', 'country_id' => $country->id,
    ])->assertSessionHasNoErrors();
    expect($film->fresh()->title)->toBe('Изменённый фильм');
    $this->delete('/admin/films/'.$film->id)->assertRedirect();
    $this->assertSoftDeleted($film);
    $this->get('/admin/films/'.$film->id)->assertNotFound();
});

it('validates film fields and prevents assigning deleted countries', function () {
    $country = Country::factory()->create();
    $country->delete();
    $this->post('/admin/films', [
        'title' => '', 'country_id' => $country->id, 'release_year' => 12,
    ])->assertSessionHasErrors(['title', 'country_id', 'release_year']);

    $film = catalogFilm();
    $film->country->delete();
    $this->get('/admin/films/'.$film->id.'/edit')->assertOk();
    $this->put('/admin/films/'.$film->id, [
        'title' => 'Старая страна сохранена', 'country_id' => $film->country_id,
    ])->assertSessionHasNoErrors();
});

it('combines country and genre filters and preserves pagination parameters', function () {
    $country = Country::factory()->create();
    $category = Category::factory()->create();
    for ($i = 0; $i < 17; $i++) {
        $film = catalogFilm(['title' => 'Подходящий '.$i, 'country_id' => $country->id]);
        $film->categories()->attach($category);
    }
    $otherCountry = catalogFilm(['title' => 'Другая страна']);
    $otherCountry->categories()->attach($category);
    catalogFilm(['title' => 'Другой жанр', 'country_id' => $country->id]);

    $response = $this->get('/admin/films?country_id='.$country->id.'&category_id='.$category->id);
    $response->assertOk()->assertDontSee('Другая страна')->assertDontSee('Другой жанр');
    expect($response->viewData('films')->total())->toBe(17);
    expect($response->viewData('films')->items())->toHaveCount(15);
    expect($response->viewData('films')->nextPageUrl())
        ->toContain('country_id='.$country->id)->toContain('category_id='.$category->id);
    $this->get('/admin/films?country_id='.$country->id.'&category_id='.$category->id.'&page=2')
        ->assertOk()->assertViewHas('films', fn ($films) => $films->count() === 2);
});

it('attaches multiple genres without duplicates and detaches only linked genres', function () {
    $film = catalogFilm();
    $other = catalogFilm();
    $category = Category::factory()->create();
    $second = Category::factory()->create();
    $prefix = '/admin/films/'.$film->id.'/categories';
    $this->get($prefix)->assertOk();
    $this->get($prefix.'/create')->assertOk();
    $this->post($prefix, ['category_id' => $category->id])->assertRedirect();
    $this->post($prefix, ['category_id' => $category->id])->assertRedirect();
    $this->post($prefix, ['category_id' => $second->id])->assertRedirect();
    expect($film->categories()->count())->toBe(2);
    $this->delete('/admin/films/'.$other->id.'/categories/'.$category->id)->assertNotFound();
    expect($film->categories()->count())->toBe(2);
    $category->delete();
    $this->get($prefix)->assertOk()->assertSee('удалён из справочника');
    $this->post($prefix, ['category_id' => $category->id])->assertSessionHasErrors('category_id');
    $this->delete($prefix.'/'.$category->id)->assertRedirect();
    expect($film->categories()->count())->toBe(1);
    expect(Category::withTrashed()->find($category->id))->not->toBeNull();
});

it('lists deleted users and restores them', function () {
    $user = User::factory()->create();
    $this->delete('/admin/users/'.$user->id)->assertRedirect();
    $this->assertSoftDeleted($user);
    $this->get('/admin/users')->assertOk()->assertDontSee($user->email);
    $this->get('/admin/users?status=deleted')->assertOk()->assertSee($user->email);
    $this->get('/admin/users?status=all')->assertOk()->assertSee($user->email);
    $this->patch('/admin/users/'.$user->id.'/restore')->assertRedirect();
    expect($user->fresh()->trashed())->toBeFalse();
    $this->patch('/admin/users/'.$user->id.'/restore')->assertNotFound();
});

it('filters approves and deletes reviews including those by deleted users', function () {
    $film = catalogFilm();
    $other = catalogFilm();
    $user = User::factory()->create();
    $review = Review::create(['movie_id' => $film->id, 'user_id' => $user->id, 'body' => '<script>alert(1)</script>']);
    Review::create(['movie_id' => $other->id, 'user_id' => $user->id, 'body' => 'Другой отзыв']);
    $user->delete();
    $this->get('/admin/reviews')->assertOk()->assertSee('Другой отзыв');
    $this->get('/admin/reviews?film_id='.$film->id)->assertOk()
        ->assertDontSee('Другой отзыв')->assertSee('&lt;script&gt;', false)->assertDontSee('<script>alert(1)</script>', false);
    $this->patch('/admin/reviews/'.$review->id.'/approved')->assertRedirect();
    expect($review->fresh()->is_approved)->toBeTrue();
    $this->patch('/admin/reviews/'.$review->id.'/approved')->assertRedirect();
    $this->delete('/admin/reviews/'.$review->id)->assertRedirect();
    $this->assertSoftDeleted('reviews', ['id' => $review->id]);
});

it('filters and deletes ratings and updates the displayed average', function () {
    $film = catalogFilm();
    $other = catalogFilm(['title' => 'Другой фильм оценок']);
    $user = User::factory()->create();
    $rating = Rating::create(['movie_id' => $film->id, 'user_id' => $user->id, 'score' => 4]);
    Rating::create(['movie_id' => $other->id, 'user_id' => $user->id, 'score' => 3]);
    $this->get('/admin/ratings')->assertOk()->assertViewHas('ratings', fn ($ratings) => $ratings->total() === 2);
    $this->get('/admin/ratings?film_id='.$film->id)->assertOk()
        ->assertViewHas('ratings', fn ($ratings) => $ratings->total() === 1);
    $this->get('/admin/films/'.$film->id)->assertOk()->assertSee('4.0 / 5');
    $this->delete('/admin/ratings/'.$rating->id)->assertRedirect();
    $this->assertDatabaseMissing('ratings', ['id' => $rating->id]);
    $this->get('/admin/films/'.$film->id)->assertOk()->assertSee('Нет оценок');
});

it('keeps moderation accessible for deleted films', function () {
    $film = catalogFilm();
    $user = User::factory()->create();
    Review::create(['movie_id' => $film->id, 'user_id' => $user->id, 'body' => 'Архивный отзыв']);
    Rating::create(['movie_id' => $film->id, 'user_id' => $user->id, 'score' => 5]);
    $film->delete();
    $this->get('/admin/reviews?film_id='.$film->id)->assertOk()->assertSee('Архивный отзыв');
    $this->get('/admin/ratings?film_id='.$film->id)->assertOk()->assertSee('5 / 5');
});

it('migrates existing single category assignments without losing them', function () {
    $migration = require database_path('migrations/2026_12_08_100000_extend_catalog_and_add_moderation.php');
    $migration->down();
    $category = Category::factory()->create();
    $film = catalogFilm(['category_id' => $category->id]);
    $migration->up();
    $this->assertDatabaseHas('category_movie', ['movie_id' => $film->id, 'category_id' => $category->id]);
});

it('seeds demo data without duplicating records', function () {
    $this->seed(Database\Seeders\DemoSeeder::class);
    $this->seed(Database\Seeders\DemoSeeder::class);
    expect(Movie::count())->toBe(18);
    expect(Review::count())->toBe(18);
    expect(Rating::count())->toBe(18);
    expect(DB::table('category_movie')->count())->toBe(18);
});
