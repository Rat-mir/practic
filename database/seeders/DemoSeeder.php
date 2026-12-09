<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Country;
use App\Models\Movie;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $country = Country::firstOrCreate(['name' => 'Демо-страна']);
            $category = Category::firstOrCreate(['name' => 'Приключения (демо)']);
            $user = User::firstOrCreate(['email' => 'demo-viewer@kinotower.test'], [
                'name' => 'Демо-зритель', 'password' => Str::random(40),
            ]);

            for ($i = 1; $i <= 18; $i++) {
                $movie = Movie::firstOrCreate(['title' => 'Демо-фильм '.$i], [
                    'country_id' => $country->id,
                    'release_year' => 2020 + $i % 6,
                    'description' => 'Учебная запись для проверки админки.',
                    'duration' => 90 + $i, 'age' => 12, 'link_video' => 'https://example.com/demo-film-'.$i,
                ]);
                $movie->categories()->syncWithoutDetaching([$category->id]);
                Review::firstOrCreate([
                    'movie_id' => $movie->id, 'user_id' => $user->id,
                    'body' => 'Пример отзыва к фильму '.$i,
                ], ['is_approved' => $i % 2 === 0]);
                Rating::firstOrCreate([
                    'movie_id' => $movie->id, 'user_id' => $user->id,
                ], ['score' => 1 + $i % 5]);
            }
        });
    }
}
