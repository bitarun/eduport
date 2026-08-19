<?php

namespace App\Services;

use Illuminate\Http\JsonResponse;

class CourseSessionService
{
    protected const SESSION_PREFIX = 'course_step_data_';
    public function setStepSession(int $step, array $data): void
    {
        $sessionName = self::SESSION_PREFIX . $step;
        session()->put($sessionName, $data);
    }

    public function getStepSession($step): array
    {
        return session()->get(self::SESSION_PREFIX . $step, []);
    }

    public function getAllStepsSession(int $totalSteps): array|JsonResponse
    {
        $allStepsData = [];

        foreach (range(1, $totalSteps) as $step) {
            $stepData = $this->getStepSession($step);
            if (!$stepData) {
                return response()->json([
                    'message' => "داده‌های مرحله {$step} موجود نیست!",
                    'type' => 'danger',
                ]);
            }
            $allStepsData = array_merge($allStepsData, $stepData);
        }

        return $allStepsData;
    }

    public function forgetStepSession(int $totalSteps): void
    {
        foreach (range(1, $totalSteps) as $step) {
            session()->forget(self::SESSION_PREFIX . $step);
        }
    }
}
