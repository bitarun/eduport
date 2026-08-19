<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CourseService;
use App\Services\FinanceService;

class DashboardController extends Controller
{
    protected FinanceService $financeService;
    protected CourseService $courseService;
    public function __construct(FinanceService $financeService, CourseService $courseService)
    {
        $this->financeService = $financeService;
        $this->courseService = $courseService;
    }

    public function index()
    {
        $stats = $this->financeService->dashboardStats();
        $teacherCourses = $this->courseService->getByAuthTeacher();
        $chartData = $this->financeService->monthlySalesChart();
        return view('admin.dashboard.index', compact('stats', 'teacherCourses', 'chartData'));
    }
}
