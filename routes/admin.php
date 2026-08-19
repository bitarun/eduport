<?php

use App\Http\Controllers\Admin\ChapterController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EarningController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TeacherController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->prefix('admin')->as('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('teachers/deleted', [TeacherController::class, 'showDeleted'])->name('teachers.deleted');
    Route::post('teachers/restore/{id}', [TeacherController::class, 'restore'])->name('teachers.restore');
    Route::delete('teachers/{teacher}/force-delete', [TeacherController::class, 'forceDelete'])->withTrashed()
        ->name('teachers.force-delete');
    Route::resource('teachers', TeacherController::class);

    Route::post('courses/validate-steps', [CourseController::class, 'validateSteps'])->name('courses.validate-steps');
    Route::put('courses/{course}/approve', [CourseController::class, 'approve'])->name('course.approve');
    Route::resource('courses', CourseController::class);

    Route::post('chapters/update-order', [ChapterController::class, 'updateOrder'])->name('chapters.update-order');
    Route::resource('chapters', ChapterController::class);
    Route::resource('lessons', LessonController::class);

    Route::get('earnings', [EarningController::class, 'index'])->name('earning.index');

    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings/website', [SettingController::class, 'website'])->name('settings.website');
    Route::post('settings/social', [SettingController::class, 'social'])->name('settings.social');
    Route::post('settings/email', [SettingController::class, 'email'])->name('settings.email');
    Route::post('settings/gateway', [SettingController::class, 'gateway'])->name('settings.gateway');
});
