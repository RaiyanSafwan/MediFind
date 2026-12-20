<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class EmailVerificationController extends Controller
{
    public function notice(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('home');
        }

        return view('auth.verify-email');
    }

    public function verify(EmailVerificationRequest $request)
    {
        $request->fulfill();

        $route = match ($request->user()->role) {
            'admin' => 'admin.dashboard',
            'pharmacy_owner' => 'pharmacy.create',
            'pharmacy_staff' => 'staff.dashboard',
            default => 'customer.dashboard',
        };

        return redirect()
            ->route($route)
            ->with('status', 'Your email has been verified. Welcome to MediFind!');
    }

    public function send(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('home');
        }

        try {
            $request->user()->sendEmailVerificationNotification();
        } catch (Throwable $e) {
            Log::error('Verification email could not be sent: ' . $e->getMessage());

            return back()->withErrors([
                'email' => 'We could not send the email right now. Please try again in a minute.',
            ]);
        }

        return back()->with('status', 'A new verification link has been sent to your email.');
    }
}
