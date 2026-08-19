<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CourseFileUploaderService
{
    protected const TEMP_PATH = 'temp/course/media';
    public function storeTempFile(?UploadedFile $file): string
    {
        return $file->store(self::TEMP_PATH, 'public');
    }

    public function deleteTempFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}




































