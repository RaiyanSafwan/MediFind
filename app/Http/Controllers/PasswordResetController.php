<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Throwable;

class PasswordResetController extends Controller
{
    public function request()
    {
        return view('auth.forgot-password');
    }

    public function email(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string', 'max:255'],
        ], [
            'login.required' => 'Please enter your email or phone number.',
        ]);

        $login = trim((string) $request->input('login'));

        // Accept either the email address or the registered phone number.
        $email = filter_var($login, FILTER_VALIDATE_EMAIL)
            ? Str::lower($login)
            : User::where('phone', preg_replace('/\s+/', '', $login))->value('email');

        // Same message whether or not the account exists, so accounts cannot be guessed.
        $message = 'If an account matches what you entered, we have emailed a password reset link to it.';

        if (!$email) {
            return back()->with('status', $message);
        }

        try {
            $status = Password::sendResetLink(['email' => $email]);
        } catch (Throwable $e) {
            Log::error('Password reset email could not be sent: ' . $e->getMessage());

            return back()
                ->withInput()
                ->withErrors(['login' => 'We could not send the email right now. Please try again in a minute.']);
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()
                ->withInput()
                ->withErrors(['login' => 'Please wait a minute before asking for another reset link.']);
        }

        return back()->with('status', $message);
    }

    public function edit(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function update(Request $request)
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
        ]);

        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->password = $password;
                $user->setRememberToken(Str::random(60));
                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('status', 'Your password has been changed. You can log in now.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'This reset link is invalid or has expired. Please ask for a new one.']);
    }
}
