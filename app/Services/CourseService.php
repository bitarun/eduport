<?php

namespace App\Services;

use App\Models\Course;
use Illuminate\Support\Collection;

class CourseService
{
    public function loadStructure(Course $course): Course
    {
        return $course->load(['chapters.lessons']);
    }

    public function getByAuthTeacher(): Collection
    {
        return Course::with('teacher')->where('teacher_id', '=', auth()->id())->get();
    }
}
