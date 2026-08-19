<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TeacherStoreRequest;
use App\Http\Requests\TeacherUpdateRequest;
use App\Models\Teacher;
use Illuminate\Validation\ValidationException;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $deleted = false;
        $teachers = Teacher::query()->latest()->paginate(7);
        return view('admin.teachers.index', compact('teachers', 'deleted'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TeacherStoreRequest $request)
    {
        try {
            $teacher = Teacher::create($request->all());
            return response_toast_success('مدرس مورد نظر با موفقیت ثبت شد.',
                [
                    'mode' => 'create',
                    'teacher' => $teacher,
                    'avatar' => $request->avatar,
                ]
            );

        } catch (ValidationException $e) {
            return response()->json([
                'errors' => $e->errors(),
            ], 422);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Teacher $teacher)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        return response()->json(['teacher' => $teacher]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TeacherUpdateRequest $request, Teacher $teacher)
    {
        try {

            $teacher->update($request->all());
            return response_toast_success('مدرس مورد نظر با موفقیت بروزرسانی گردید.', [
                'mode' => 'edit',
                'teacher' => $teacher,
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'errors' => $e->errors(),
            ], 422);
        }
    }

    public function showDeleted()
    {
        $deleted = true;
        $deletedTeachers = Teacher::onlyTrashed()->latest()->paginate(10);
        return view('admin.teachers.index', compact('deletedTeachers', 'deleted'));
    }

    public function restore(string $id)
    {
        try {
            $teacher = Teacher::withTrashed()->findOrFail($id);
            $teacher->restore();
            return response_toast_success('مدرس مورد نظر با موفقیت بازیابی شد.');

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'خطایی در حین بازیابی رخ داده‌است. چند دقیقا بعد تلاش نمائید.',
                'type' => 'danger',
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        try {
            $teacher->delete();
            return response_toast_success('مدرس مورد نظر به به صورت موقت حذف گردید.');

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'خطایی رخ داد!',
                'type' => 'danger',
            ], 500);
        }
    }

    public function forceDelete(Teacher $teacher)
    {
        try {
            $teacher->forceDelete();
            return response_toast_success('مدرس مورد نظر به به صورت دائم حذف گردید.');
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'خطایی رخ داد!',
                'type' => 'danger',
            ], 500);
        }
    }
}
