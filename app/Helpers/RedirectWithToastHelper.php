<?php

use Illuminate\Http\RedirectResponse;

if (!function_exists('toast_redirect')) {
    function toast_redirect($route, $message, $type = 'success'): RedirectResponse
    {
        if ($route === 'back') {
            return redirect()->back()->with('toast', [
                'message' => $message,
                'type' => $type
            ]);
        } elseif ($route === 'intended') {
            return redirect()->intended()->with('toast', [
                'message' => $message,
                'type' => $type
            ]);
        } else {
            return redirect()->route($route)->with('toast', [
                'message' => $message,
                'type' => $type
            ]);
        }
    }
}

if (!function_exists('create_toast')) {
    function create_toast($route, $entry, $createdObject): RedirectResponse
    {
        return $createdObject ? toast_redirect($route, "ایجاد {$entry} موردنظر با موفقیت انجام شد.")
            : toast_redirect($route, "ایجاد {$entry} مورد نظر با خطا مواجه شد.", 'danger');
    }
}

if (!function_exists('add_toast')) {
    function add_toast($route, $entry, $addedObject): RedirectResponse
    {
        return $addedObject ? toast_redirect($route, "{$entry} موردنظر با موفقیت اضافه شد(ند).")
            : toast_redirect($route, "اضافه کردن {$entry} مورد نظر با خطا مواجه شد.", 'danger');
    }
}

if (!function_exists('edit_toast')) {
    function edit_toast($route, $entry, $editedObject): RedirectResponse
    {
        return $editedObject ? toast_redirect($route, "ویرایش {$entry} با موفقیت انجام شد.")
            : toast_redirect($route, "ویرایش {$entry} با خطا مواجه شد.", 'danger');
    }
}

if (!function_exists('delete_toast')) {
    function delete_toast($route, $entry, $deletedObject): RedirectResponse
    {
        return $deletedObject ? toast_redirect($route, "حذف {$entry} موردنظر با موفقیت انجام شد.")
            : toast_redirect($route, "حذف {$entry} مورد نظر با خطا مواجه شد.", 'danger');
    }
}

/*JSON Response*/

if (!function_exists('response_toast_success')) {
    function response_toast_success(string $message, array $options = [], int $status = 200)
    {
        return response()->json(array_merge([
            'message' => $message,
            'type' => 'success',
        ], $options), $status);
    }
}
