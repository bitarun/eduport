<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Review;
use App\Models\Teacher;
use Illuminate\Support\Collection;

class IndexService
{
    protected ReviewService $reviewService;

    public function __construct(ReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    public function stats(): array
    {
        $activeCoursesCount = $this->activeCoursesCount();
        $teachersCount = $this->teachersCount();
        $activeStudentsCount = $this->activeStudentsCount();

        return [
            'activeCoursesCount' => $activeCoursesCount,
            'teachersCount' => $teachersCount,
            'activeStudentsCount' => $activeStudentsCount,
        ];
    }

    public function categoryWithCourses(): Collection
    {
        $categories = Category::with(['courses' => function ($query) {
            $query->where('status', 1)
                ->select(['id', 'title', 'brief', 'duration', 'category_id', 'total_videos', 'thumbnail', 'slug', 'level']);
        }])
            ->whereHas('courses', fn($q) => $q->where('status', 1))
            ->get();

        $categories->each(function (Category $category) {
            $category->courses->each(function (Course $course) {
                $average = $course->averageRating = $this->reviewService->getAverageRating($course);
                $course->ratingStars = $this->reviewService->getRatingStars($average);
            });
        });
        return $categories;
    }

    public function specialCourses()
    {
        $courses = Course::with(['category:id,name', 'teacher:id,first_name,last_name,avatar'])
            ->where('status', true)
            ->where('has_discount', true)
            ->where('discount' , '>', 0)
            ->select(['id', 'title', 'duration', 'total_videos', 'price', 'thumbnail', 'level',
                'has_discount', 'discount', 'category_id', 'teacher_id'])
            ->limit(3)
            ->inRandomOrder()
            ->withCount('reviews')
            ->withCount('enrollments')
            ->get();

        $courses->each(function (Course $course) {
            $average = $course->averageRating = $this->reviewService->getAverageRating($course);
            $course->ratingStars = $this->reviewService->getRatingStars($average);
        });

        return $courses;
    }

    public function randomReviews()
    {
        return Review::with('user:id,first_name,last_name,avatar')
            ->whereNotNull('comment')
            ->whereIsApproved(true)
            ->inRandomOrder()
            ->limit(3)
            ->get();
    }

    private function activeCoursesCount(): int
    {
        return Course::query()->where('status', true)->count();
    }

    private function teachersCount(): int
    {
        return Teacher::count();
    }

    private function activeStudentsCount(): int
    {
        return Enrollment::query()
            ->where('is_active', true)
            ->distinct('user_id')
            ->count('user_id');
    }
}
