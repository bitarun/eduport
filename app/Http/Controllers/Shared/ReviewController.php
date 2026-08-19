<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewStoreRequest;
use App\Models\Course;
use App\Services\ReviewService;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    protected ReviewService $reviewService;

    public function __construct(ReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    public function store(ReviewStoreRequest $request, Course $course)
    {
        $createdReview = $this->reviewService->store($request->validated(), $course, auth()->id());
        return create_toast('back', 'دیدگاه', $createdReview);
    }
}
