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
     * نمایش فرم لاگین
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * پردازش لاگین
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        if (!$user->is_active) {

            Auth::logout();

            return back()->withErrors([
                'email' => 'حساب کاربری شما غیرفعال یا مسدود شده است.'
            ])->onlyInput('email');
        }

        return $this->redirectBasedOnRole($user);
    }

    protected function redirectBasedOnRole($user): RedirectResponse
    {
        if ($user->isAdminOrOwner()) {
            return redirect()->route('admin.index');
        }

        return redirect()->route('home');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}