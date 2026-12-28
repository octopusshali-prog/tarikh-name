<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $authUser = $request->user();
        $users = $authUser->isOwner() ? User::all() : collect();

        return view('profile.edit', [
            'user' => $authUser,
            'users' => $users,
        ]);
    }

    public function store(Request $request)
    {
        if (!auth()->user()->isOwner()) {
            return response()->json([
                'success' => false,
                'message' => 'دسترسی غیرمجاز'
            ], 403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'is_active' => ['required', 'boolean'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'admin',
            'is_active' => $validated['is_active'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'ادمین جدید ثبت شد.'
        ]);
    }

    public function update(Request $request, User $user = null)
    {
        $authUser = $request->user();

        // owner در حال مدیریت کاربران
        if ($user && $authUser->isOwner()) {

            if ($user->isOwner()) {
                return response()->json([
                    'success' => false,
                    'message' => 'نقش owner قابل تغییر نیست.'
                ], 403);
            }

            $validated = $request->validate([
                'is_active' => ['required', 'boolean'],
            ]);

            $user->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'کاربر با موفقیت بروزرسانی شد.'
            ]);
        }

        // بروزرسانی پروفایل خودش
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($authUser->id)
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $authUser->name = $validated['name'];
        $authUser->email = $validated['email'];

        if (!empty($validated['password'])) {
            $authUser->password = $validated['password'];
        }

        $authUser->save();

        return response()->json([
            'success' => true,
            'message' => 'پروفایل بروزرسانی شد.'
        ]);
    }

    public function blockUser(Request $request, User $user)
    {
        if (!auth()->user()->isOwner()) {
            return response()->json([
                'success' => false,
                'message' => 'دسترسی غیرمجاز'
            ], 403);
        }

        if ($user->isOwner()) {
            return response()->json([
                'success' => false,
                'message' => 'owner قابل غیرفعال کردن نیست.'
            ], 403);
        }

        $validated = $request->validate([
            'is_active' => ['required', 'boolean']
        ]);

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'وضعیت کاربر بروزرسانی شد.'
        ]);
    }

    public function deleteUser(User $user)
    {
        if (!auth()->user()->isOwner()) {
            return response()->json([
                'success' => false,
                'message' => 'دسترسی غیرمجاز'
            ], 403);
        }

        if ($user->isOwner()) {
            return response()->json([
                'success' => false,
                'message' => 'owner قابل حذف نیست.'
            ], 403);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'کاربر حذف شد.'
        ]);
    }

    public function destroy(Request $request)
    {
        $authUser = $request->user();

        if ($authUser->isOwner()) {
            return response()->json([
                'success' => false,
                'message' => 'حساب owner قابل حذف نیست.'
            ], 403);
        }

        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password']
        ]);

        Auth::logout();

        $authUser->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => 'حساب شما حذف شد.'
        ]);
    }
}