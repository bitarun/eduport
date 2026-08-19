<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Services\IndexService;

class IndexController extends Controller
{
    protected IndexService $indexService;

    public function __construct(IndexService $indexService)
    {
        $this->indexService = $indexService;
    }

    public function index()
    {
        $stats = $this->indexService->stats();
        $categoryWithCourses = $this->indexService->categoryWithCourses();
        $specialCourses = $this->indexService->specialCourses();
        $randomReviews = $this->indexService->randomReviews();

        return view('front.index.home', compact('stats', 'categoryWithCourses', 'specialCourses', 'randomReviews'));
    }
}
