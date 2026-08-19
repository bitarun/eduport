<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Review;

class ReviewService
{
    public function store(array $data, Course $course, int $userID)
    {
        $data['is_approved'] = empty($data['comment']);

        return $course->reviews()->create([
            'user_id' => $userID,
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
            'is_approved' => $data['is_approved'],
        ]);
    }

    public function getRatingPercentages(Course $course): array
    {
        $totalReviews = $course->reviews()->count();

        if ($totalReviews === 0) {
            return [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
        }

        $countsByRating = $course->reviews()
            ->select('rating')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('rating')
            ->pluck('count', 'rating')
            ->toArray();


        $ratingPercentages = [];

        foreach (range(5, 1) as $ratingValue) {
            $count = $countsByRating[$ratingValue] ?? 0;
            $percentage = ($count / $totalReviews) * 100;
            $ratingPercentages[$ratingValue] = round($percentage);
        }

        return $ratingPercentages;
    }

    public function getAverageRating(Course $course): float
    {
        return round(
            $course->reviews()->avg('rating') ?? 0,
            1
        );
    }

    public function getRatingStars(float $average): array
    {
        $rounded = round($average * 2) / 2;

        return [
            'full'  => floor($rounded),
            'half'  => ($rounded - floor($rounded)) === 0.5,
            'empty' => 5 - ceil($rounded),
        ];
    }


}
