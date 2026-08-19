<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseStep1Request;
use App\Http\Requests\CourseStep2Request;
use App\Models\Category;
use App\Models\Course;
use App\Models\Teacher;
use App\Services\CourseFileUploaderService;
use App\Services\CourseService;
use App\Services\CourseSessionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    protected const STEP_MEDIA_FIELDS = ['demo', 'thumbnail'];
    protected const LEVELS = [
        'beginner' => 'مقدماتی',
        'intermediate' => 'متوسط',
        'advanced' => 'پیشرفته',
    ];

    protected CourseFileUploaderService $uploaderService;
    protected CourseSessionService $sessionService;
    protected CourseService $courseService;

    public function __construct(
        CourseFileUploaderService $uploaderService,
        CourseSessionService $sessionService,
        CourseService $courseService)
    {
        $this->uploaderService = $uploaderService;
        $this->sessionService = $sessionService;
        $this->courseService = $courseService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::with('teacher:id,first_name,last_name,avatar')->get();
        $coursesCount = Course::query()->count();
        $activeCoursesCount = Course::whereStatus(1)->count();
        $specialCoursesCount = Course::whereIsSpecial(1)->count();
        return view('admin.courses.index', compact('courses', 'coursesCount',
            'activeCoursesCount', 'specialCoursesCount'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $course = null;
        $teachers = Teacher::all();
        $categories = Category::all();
        $levels = self::LEVELS;

        return view('admin.courses.create.index', compact('course', 'teachers', 'categories', 'levels'));
    }

    public function validateSteps(Request $request)
    {
        $step = (int)$request->input('step');

        $requests = [
            1 => CourseStep1Request::class,
            2 => CourseStep2Request::class,
        ];

        if (!isset($requests[$step])) {
            return response()->json([
                'message' => 'step نامعتبر است!',
                'type' => 'danger',
            ]);
        }

        $validatedData = app($requests[$step])->validated();

        $files = [];
        foreach (self::STEP_MEDIA_FIELDS as $field) {
            $files[$field] = $request->file($field);
        }

        foreach ($files as $key => $file) {
            if (!$file) {
                continue;
            }

            $validatedData[$key] = $file->getClientOriginalName();
            $validatedData[$key . '_temp_path'] = $this->uploaderService->storeTempFile($file);
        }

        $this->sessionService->setStepSession($step, $validatedData);
        $this->sessionService->getAllStepsSession(2);

        return response_toast_success('مرحله ' . $step . ' با موفقیت تکمیل شد.', $validatedData);
    }

    /**
     * Store a newly created resource in storage.
     * @throws \Throwable
     */
    public function store(Request $request)
    {
        $allStepsData = $this->sessionService->getAllStepsSession(2);
        return $this->persistCourse($allStepsData);
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        $this->courseService->loadStructure($course);
        return view('admin.courses.chapters.index', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        $teachers = Teacher::all();
        $categories = Category::all();
        $levels = self::LEVELS;

        return view('admin.courses.create.index', compact('course', 'teachers', 'categories', 'levels'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Course $course)
    {
        $allStepsData = $this->sessionService->getAllStepsSession(2);
        return $this->persistCourse($allStepsData, $course);
    }

    public function approve(Course $course)
    {
        $course->update([
            'status' => true,
        ]);

        return response_toast_success('دوره "' . $course->title . '" با موفقیت تأیید شد.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $course->delete();
        return response_toast_success('دوره ' . $course->title . ' با موفقیت حذف شد.');
    }

    private function persistCourse(array $data, ?Course $course = null)
    {
        DB::beginTransaction();
        try {

            $this->storeFiles($data);

            $course ? $course->update($data) : Course::create($data);

            DB::commit();

            $this->sessionService->forgetStepSession(2);

            $actionText = $course ? 'ویرایش' : 'به عنوان در انتظار بررسی علامت گذاری';

            return response_toast_success("دوره آموزشی شما با موفقیت  {$actionText} شد.",
                ['redirect_route' => route('admin.courses.index')]);

        } catch (\Throwable $e) {
            DB::rollBack();
            $this->deleteTempFile($data);

            return response()->json([
                'message' => 'خطایی در ایجاد دوره به وجود آمد.',
                'type' => 'danger',
            ], 403);
        }
    }

    private function storeFiles(array $allStepsData): void
    {
        foreach (self::STEP_MEDIA_FIELDS as $file) {
            if (!empty($allStepsData[$file]) && !empty($allStepsData[$file . '_temp_path'])) {
                $tempFile = $allStepsData[$file . '_temp_path'];
                $newFileName = $allStepsData['slug'] . $allStepsData[$file];
                $newDirectory = "courses/{$file}";

                if (!Storage::disk('public')->exists($newDirectory)) {
                    Storage::disk('public')->makeDirectory($newDirectory);
                }

                Storage::disk('public')->move($tempFile, $newDirectory . '/' . $newFileName);
            }
        }
    }

    private function deleteTempFile(array $allStepData)
    {
        foreach (self::STEP_MEDIA_FIELDS as $file) {
            if (!empty($allStepData[$file . '_temp_path'])) {
                $this->uploaderService->deleteTempFile($allStepData[$file . '_temp_path']);
            }
        }
    }
}
