<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | ثبت‌نام عمومی غیرفعال است (فقط owner با seeder، admin توسط owner)
    |--------------------------------------------------------------------------
    */

    public function create(): View|RedirectResponse
    {
        return redirect()
            ->route('login')
            ->with('error', 'ثبت‌نام عمومی غیرفعال است.');
    }

    public function store(Request $request): RedirectResponse
    {
        abort(403, 'ثبت‌نام عمومی غیرفعال است.');
    }

    /*
    |--------------------------------------------------------------------------
    | ساخت ادمین توسط Owner
    |--------------------------------------------------------------------------
    */

    public function adminRegisterForm(): View|RedirectResponse
    {
        if (!Auth::check() || !Auth::user()->isOwner()) {
            return redirect()
                ->route('admin.index')
                ->with('error', 'دسترسی غیرمجاز');
        }

        return view('admin.users.create');
    }

    public function adminRegisterUser(Request $request): RedirectResponse
    {
        if (!Auth::check() || !Auth::user()->isOwner()) {
            return redirect()
                ->route('admin.index')
                ->with('error', 'دسترسی غیرمجاز');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'is_active' => ['required', 'boolean'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'admin',
            'is_active' => $validated['is_active'],
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'ادمین جدید با موفقیت ایجاد شد.');
    }
}