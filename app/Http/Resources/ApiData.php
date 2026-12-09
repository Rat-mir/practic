<?php

namespace App\Http\Resources;

use App\Models\Movie;
use App\Models\Rating;
use App\Models\Review;

class ApiData
{
    public static function film(Movie $film): array
    {
        return [
            'id' => $film->id, 'name' => $film->title,
            'duration' => (int) $film->duration, 'year_of_issue' => $film->release_year,
            'age' => (int) $film->age, 'link_img' => $film->link_img,
            'link_kinopoisk' => $film->link_kinopoisk, 'link_video' => $film->link_video,
            'created_at' => $film->created_at->toISOString(),
            'country' => $film->country?->only(['id', 'name']),
            'categories' => $film->categories->whereNull('deleted_at')->map->only(['id', 'name'])->values()->all(),
            'ratingAvg' => $film->ratings_avg_score === null ? null : (float) $film->ratings_avg_score,
            'reviewCount' => (int) $film->reviews_count,
        ];
    }

    public static function review(Review $review, bool $public = false): array
    {
        $data = ['id' => $review->id];
        if ($public) {
            $data['user'] = ['id' => $review->user_id, 'fio' => $review->user?->name];
        } else {
            $data['film'] = ['id' => $review->movie_id, 'name' => $review->movie?->title];
        }
        $data['message'] = $review->body;
        if (! $public) {
            $data['is_approved'] = (int) $review->is_approved;
        }
        $data['created_at'] = $review->created_at->toISOString();

        return $data;
    }

    public static function rating(Rating $rating): array
    {
        return ['id' => $rating->id,
            'film' => ['id' => $rating->movie_id, 'name' => $rating->movie?->title],
            'score' => $rating->score, 'created_at' => $rating->created_at->toISOString()];
    }
}
