<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return toast_redirect('verification.notice', 'مشخصات وارد شده با اطلاعات ما سازگار نیست!', 'danger');
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('login')->with('status', 'ایمیل شما قبلا فعال شده‌است، لطفا لاگین نمائید!');
        }

        $user->sendEmailVerificationNotification();

        return back()->with('status', 'یک لینک تأیید جدید به ایمیلتان ارسال شد.');

        /*if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');*/
    }
}
