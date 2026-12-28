<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('admin.index', absolute: false).'?verified=1');
        }

        if ($request->user()->markEmailAsVerified()) {
            // ثبت لاگ برای تأیید ایمیل
            ActivityLog::record('verified', 'User', $request->user()->id, 'Verified email address');
            event(new Verified($request->user()));
        }

        return redirect()->intended(route('admin.index', absolute: false).'?verified=1');
    }
}