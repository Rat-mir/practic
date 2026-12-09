<?php

use App\Models\Category;
use App\Models\Country;
use App\Models\Gender;
use App\Models\Movie;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;

function apiFilm(array $attributes = []): Movie
{
    return Movie::create(array_merge(['title' => 'Alpha', 'release_year' => 2025,
        'country_id' => Country::factory()->create()->id, 'duration' => 100, 'age' => 12,
        'link_video' => 'https://example.com/film'], $attributes));
}

function apiLogin(User $user): string
{
    return $user->createToken('test')->plainTextToken;
}

it('returns the specified catalogue shape filters pagination and sorting', function () {
    $genre = Category::factory()->create();
    $first = apiFilm();
    $first->categories()->attach($genre);
    $second = apiFilm(['title' => 'Beta', 'release_year' => 2020, 'country_id' => $first->country_id]);
    $viewer = User::factory()->create();
    Rating::create(['movie_id' => $first->id, 'user_id' => $viewer->id, 'score' => 5]);
    Review::create(['movie_id' => $first->id, 'user_id' => $viewer->id, 'body' => 'Public review', 'is_approved' => true]);
    Review::create(['movie_id' => $first->id, 'user_id' => $viewer->id, 'body' => 'Pending review']);
    $hidden = apiFilm(['title' => 'Hidden']);
    $hidden->delete();
    $this->getJson('/api/v1/films?size=1')->assertOk()->assertJsonPath('page', 1)->assertJsonPath('size', 1)
        ->assertJsonPath('total', 2)->assertJsonPath('films.0.id', $first->id)->assertJsonPath('films.0.ratingAvg', 5)
        ->assertJsonPath('films.0.reviewCount', 1)->assertJsonPath('films.0.duration', 100)
        ->assertJsonPath('films.0.link_img', null)->assertJsonPath('films.0.categories.0.id', $genre->id);
    $this->getJson('/api/v1/films?size=1&page=2')->assertOk()->assertJsonPath('films.0.id', $second->id);
    $this->getJson('/api/v1/films?page=20')->assertOk()->assertJsonPath('size', 0)->assertJsonPath('films', []);
    $this->getJson('/api/v1/films?sortBy=year&sortDir=asc')->assertOk()->assertJsonPath('films.0.id', $second->id);
    $this->getJson('/api/v1/films?sortBy=rating&sortDir=desc')->assertOk()->assertJsonPath('films.0.id', $first->id);
    $this->getJson('/api/v1/films?category='.$genre->id.'&country='.$first->country_id.'&search=Al')
        ->assertOk()->assertJsonPath('total', 1)->assertJsonPath('films.0.id', $first->id);
    $this->getJson('/api/v1/films?sortBy=password')->assertUnprocessable();
    $this->getJson('/api/v1/films?size=0')->assertUnprocessable();
    $this->get('/api/v1/films?size=0')->assertUnprocessable()->assertHeader('Content-Type', 'application/json');
    $this->getJson('/api/v1/films/'.$first->id)->assertOk()->assertJsonPath('name', 'Alpha')->assertJsonPath('country.id', $first->country_id);
    foreach ([999999, $hidden->id] as $id) {
        $this->getJson('/api/v1/films/'.$id)->assertNotFound()->assertExactJson(['message' => 'Film not found']);
    }
});

it('returns dictionaries with real film counts and category parents', function () {
    $parent = Category::factory()->create();
    $genre = Category::factory()->create(['parent_id' => $parent->id]);
    $film = apiFilm();
    $film->categories()->attach($genre);
    $gender = Gender::factory()->create();
    $this->getJson('/api/v1/categories')->assertOk()->assertJsonPath('categories.1.parentCategory.id', $parent->id)
        ->assertJsonPath('categories.1.filmCount', 1);
    $this->getJson('/api/v1/countries')->assertOk()->assertJsonPath('countries.0.filmCount', 1);
    $this->getJson('/api/v1/genders')->assertOk()->assertJsonPath('genders.0.id', $gender->id);
    $film->delete();
    $genre->delete();
    $this->getJson('/api/v1/categories')->assertOk()->assertJsonCount(1, 'categories');
    $this->getJson('/api/v1/countries')->assertOk()->assertJsonPath('countries.0.filmCount', 0);
});

it('publishes only approved non-deleted film reviews', function () {
    $film = apiFilm();
    $user = User::factory()->create();
    $approved = Review::create(['movie_id' => $film->id, 'user_id' => $user->id, 'body' => 'Approved', 'is_approved' => true]);
    Review::create(['movie_id' => $film->id, 'user_id' => $user->id, 'body' => 'Pending']);
    $this->getJson('/api/v1/films/'.$film->id.'/reviews')->assertOk()->assertJsonCount(1, 'reviews')
        ->assertJsonPath('reviews.0.user.fio', $user->name)->assertJsonPath('reviews.0.message', 'Approved');
    $approved->delete();
    $this->getJson('/api/v1/films/'.$film->id.'/reviews')->assertOk()->assertJsonPath('reviews', []);
    $this->getJson('/api/v1/films/999999/reviews')->assertNotFound()->assertExactJson(['message' => 'Film not found']);
});

it('registers signs in updates profile signs out and revokes only the current token', function () {
    $gender = Gender::factory()->create();
    $input = ['fio' => 'Test User', 'email' => 'viewer@example.test', 'password' => 'secret123',
        'birthday' => '2000-04-15', 'gender_id' => $gender->id];
    $signup = $this->postJson('/api/v1/auth/signup', $input)->assertCreated()->assertJsonPath('status', 'success')->assertJsonPath('fio', 'Test User');
    $id = $signup->json('id');
    $token = $signup->json('token');
    expect(password_verify('secret123', User::find($id)->password))->toBeTrue();
    $this->postJson('/api/v1/auth/signup', $input)->assertUnprocessable()->assertJsonValidationErrors('email');
    $this->postJson('/api/v1/auth/signin', ['email' => $input['email'], 'password' => 'incorrect'])
        ->assertUnauthorized()->assertExactJson(['status' => 'invalid', 'message' => 'Wrong email or password']);
    $signin = $this->postJson('/api/v1/auth/signin', $input)->assertOk()->assertJsonPath('id', $id);
    $this->withToken($token)->getJson('/api/v1/users/'.$id)->assertOk()->assertJsonPath('birthday', '2000-04-15')
        ->assertJsonPath('gender.id', $gender->id)->assertJsonPath('reviewCount', 0)->assertJsonMissingPath('password');
    $input['fio'] = 'Updated User';
    unset($input['password']);
    $this->withToken($token)->putJson('/api/v1/users', $input)->assertOk()->assertExactJson(['status' => 'success']);
    expect(User::find($id)->name)->toBe('Updated User');
    $this->withToken($token)->postJson('/api/v1/auth/signout')->assertOk()->assertExactJson(['status' => 'success']);
    auth()->forgetGuards();
    $this->withToken($token)->getJson('/api/v1/users/'.$id)->assertUnauthorized();
    auth()->forgetGuards();
    $this->withToken($signin->json('token'))->getJson('/api/v1/users/'.$id)->assertOk();
});

it('validates signup and profile fields', function () {
    $this->postJson('/api/v1/auth/signup', [])->assertUnprocessable()->assertJsonValidationErrors(['fio', 'email', 'password', 'birthday', 'gender_id']);
    $this->postJson('/api/v1/auth/signin', [])->assertUnprocessable();
    $user = User::factory()->create();
    $this->withToken(apiLogin($user))->putJson('/api/v1/users', ['gender_id' => 999999, 'birthday' => 'bad'])
        ->assertUnprocessable()->assertJsonValidationErrors(['fio', 'email', 'birthday', 'gender_id']);
});

it('preserves long passwords without bcrypt prefix collisions', function () {
    $gender = Gender::factory()->create();
    $input = ['fio' => 'Long Password', 'email' => 'long@example.test', 'password' => str_repeat('a', 80).'original',
        'birthday' => '2000-01-01', 'gender_id' => $gender->id];
    $this->postJson('/api/v1/auth/signup', $input)->assertCreated();
    $this->postJson('/api/v1/auth/signin', ['email' => $input['email'], 'password' => str_repeat('a', 80).'different'])->assertUnauthorized();
    $this->postJson('/api/v1/auth/signin', $input)->assertOk();
});

it('requires a bearer token on every protected endpoint', function ($method, $path) {
    $this->json($method, '/api/v1/'.$path)->assertUnauthorized()->assertHeader('Content-Type', 'application/json');
})->with([
    ['POST', 'auth/signout'], ['GET', 'users/1'], ['PUT', 'users'], ['DELETE', 'users'],
    ['GET', 'users/1/reviews'], ['POST', 'users/1/reviews'], ['DELETE', 'users/1/reviews/1'],
    ['GET', 'users/1/ratings'], ['POST', 'users/1/ratings'], ['DELETE', 'users/1/ratings/1'],
]);

it('creates lists and soft-deletes own reviews and rejects invalid or foreign resources', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $film = apiFilm();
    $this->withToken(apiLogin($user));
    $url = '/api/v1/users/'.$user->id.'/reviews';
    $review = $this->postJson($url, ['film_id' => $film->id, 'message' => 'Very Good!'])->assertCreated()
        ->assertJsonPath('is_approved', 0)->assertJsonPath('film.name', $film->title);
    $this->getJson($url)->assertOk()->assertJsonCount(1, 'reviews');
    $this->getJson('/api/v1/users/'.$user->id)->assertOk()->assertJsonPath('reviewCount', 1);
    $this->postJson($url, ['film_id' => 999999, 'message' => 'bad'])->assertUnprocessable();
    $this->getJson('/api/v1/users/'.$other->id.'/reviews')->assertForbidden();
    $this->postJson('/api/v1/users/'.$other->id.'/reviews', ['film_id' => $film->id, 'message' => 'Fake review'])->assertForbidden();
    $this->deleteJson('/api/v1/users/'.$other->id.'/reviews/'.$review->json('id'))->assertForbidden();
    $this->deleteJson($url.'/999999')->assertNotFound()->assertExactJson(['message' => 'Review not found']);
    $this->deleteJson($url.'/'.$review->json('id'))->assertNoContent();
    $this->assertSoftDeleted('reviews', ['id' => $review->json('id')]);
    $this->getJson($url)->assertOk()->assertJsonPath('reviews', []);
    $film->delete();
    $this->postJson($url, ['film_id' => $film->id, 'message' => 'Deleted film'])->assertUnprocessable();
});

it('creates lists and deletes ratings enforces five-point scale and prevents duplicates', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $film = apiFilm();
    $this->withToken(apiLogin($user));
    $url = '/api/v1/users/'.$user->id.'/ratings';
    $rating = $this->postJson($url, ['film_id' => $film->id, 'ball' => 5])->assertCreated()->assertJsonPath('score', 5);
    $this->getJson($url)->assertOk()->assertJsonCount(1, 'ratings');
    $this->getJson('/api/v1/users/'.$user->id)->assertOk()->assertJsonPath('ratingCount', 1);
    $this->postJson($url, ['film_id' => $film->id, 'ball' => 5])->assertUnauthorized()->assertExactJson(['status' => 'invalid', 'message' => 'Score exist']);
    $this->postJson($url, ['film_id' => $film->id, 'ball' => 6])->assertUnprocessable();
    $this->getJson('/api/v1/users/'.$other->id.'/ratings')->assertForbidden();
    $this->postJson('/api/v1/users/'.$other->id.'/ratings', ['film_id' => $film->id, 'ball' => 5])->assertForbidden();
    $this->deleteJson('/api/v1/users/'.$other->id.'/ratings/'.$rating->json('id'))->assertForbidden();
    $this->deleteJson($url.'/999999')->assertNotFound()->assertExactJson(['message' => 'Rating not found']);
    $this->deleteJson($url.'/'.$rating->json('id'))->assertNoContent();
    $this->assertDatabaseMissing('ratings', ['id' => $rating->json('id')]);
    $this->getJson($url)->assertOk()->assertJsonPath('ratings', []);
});

it('returns precise missing-user responses and forbids another profile', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $this->withToken(apiLogin($user));
    $this->getJson('/api/v1/users/'.$other->id)->assertForbidden();
    foreach (['', '/reviews', '/ratings'] as $suffix) {
        $this->getJson('/api/v1/users/999999'.$suffix)->assertNotFound()->assertExactJson(['message' => 'User not found']);
    }
    foreach (['reviews', 'ratings'] as $type) {
        $this->postJson('/api/v1/users/999999/'.$type, [])->assertNotFound()->assertExactJson(['message' => 'User not found']);
        $this->deleteJson('/api/v1/users/999999/'.$type.'/1')->assertNotFound()->assertExactJson(['message' => 'User not found']);
    }
});

it('soft-deletes the account and revokes every session', function () {
    $user = User::factory()->create(['password' => 'secret123']);
    $token = apiLogin($user);
    apiLogin($user);
    $this->withToken($token)->deleteJson('/api/v1/users')->assertNoContent();
    $this->assertSoftDeleted('users', ['id' => $user->id]);
    expect($user->tokens()->count())->toBe(0);
    auth()->forgetGuards();
    $this->withToken($token)->getJson('/api/v1/users/'.$user->id)->assertUnauthorized();
    $this->postJson('/api/v1/auth/signin', ['email' => $user->email, 'password' => 'secret123'])->assertUnauthorized();
});
