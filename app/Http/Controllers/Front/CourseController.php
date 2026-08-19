<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Review;
use App\Services\ReviewService;

class CourseController extends Controller
{
    protected ReviewService $reviewService;
    public function __construct(ReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    public function show(Course $course)
    {
        $course->load([
            'chapters' => function ($query) {
            $query->published()->orderBy('order');
        },
            'reviews' => function ($query) {
                $query->approvedWithComment();
            }
        ]);

        $ratingPercentages = $this->reviewService->getRatingPercentages($course);
        $averageRating = $this->reviewService->getAverageRating($course);
        $ratingStars = $this->reviewService->getRatingStars($averageRating);
        $canReview = auth()->check() && auth()->user()->can('create', [Review::class, $course]);

        return view('front.courses.show.index', compact('course', 'ratingPercentages', 'averageRating',
            'ratingStars', 'canReview'));
    }
}
