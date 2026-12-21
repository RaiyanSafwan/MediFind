<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

    /**
     * Opened from the link in the verification email.
     *
     * The link is signed and expires, so it works even if it is opened in
     * another browser or device, or while someone else is logged in.
     */
    public function verify(Request $request, string $id, string $hash)
    {
        $user = User::find($id);

        if (!$user || !hash_equals(sha1($user->getEmailForVerification()), $hash)) {
            return redirect()
                ->route('login')
                ->withErrors(['login' => 'This verification link is not valid. Please log in and ask for a new one.']);
        }

        if (!$user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
        }

        if (!$user->is_active) {
            return redirect()
                ->route('login')
                ->withErrors(['login' => 'Your email is verified, but this account is inactive.']);
        }

        // Sign the account owner in (or switch to them) after a successful verification.
        if (!Auth::check() || (int) Auth::id() !== (int) $user->id) {
            if (Auth::check()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            Auth::login($user);
            $request->session()->regenerate();
        }

        $route = match ($user->role) {
            'admin' => 'admin.dashboard',
            'pharmacy_owner' => 'pharmacy.create',
            'pharmacy_staff' => 'staff.dashboard',
            default => 'customer.dashboard',
        };

        return redirect()
            ->route($route)
            ->with('status', 'Your email has been verified. Welcome to MediFind!')
            ->with('success', 'Your email has been verified. Welcome to MediFind!');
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
