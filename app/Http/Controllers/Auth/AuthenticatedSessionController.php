<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        //return toast_redirect('back', auth()->user()->name . ' عزیز، خوش آمدید.');
        return toast_redirect('intended', auth()->user()->name . ' عزیز، خوش آمدید.');

        /*return toast_redirect('intended', $request->user->);
        return redirect()->intended(route('dashboard', false));*/
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return toast_redirect('home', 'به امید دیدار مجدد شما 👋🏻', 'warning');
    }
}
