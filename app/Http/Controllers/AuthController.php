<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
            'phone' => preg_replace('/\s+/', '', (string) $request->input('phone')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9]{10,15}$/', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ], [
            'phone.unique' => 'This phone number is already registered.',
            'email.unique' => 'This email is already registered. Try logging in or resetting your password.',
        ]);

        if (strlen($data['password']) > 72) {
            throw ValidationException::withMessages([
                'password' => 'The password must not exceed 72 bytes.',
            ]);
        }

        $user = new User();

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->phone = $data['phone'];
        $user->password = $data['password'];

        $user->role = $request->routeIs('customer.store')
            ? 'customer'
            : 'pharmacy_owner';

        $user->is_active = true;
        $user->save();

        Auth::login($user);

        $request->session()->regenerate();

        $status = 'Your account was created. We sent a verification link to ' . $user->email . '.';

        try {
            $user->sendEmailVerificationNotification();
        } catch (Throwable $e) {
            Log::error('Verification email could not be sent: ' . $e->getMessage());
            $status = 'Your account was created, but the verification email could not be sent right now. Please use "Resend verification email".';
        }

        return redirect()
            ->route('verification.notice')
            ->with('status', $status);
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Older forms send "email"; the new form sends "login" (email or phone).
        if (!$request->filled('login') && $request->filled('email')) {
            $request->merge(['login' => $request->input('email')]);
        }

        $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Please enter your email or phone number.',
        ]);

        $login = trim((string) $request->input('login'));

        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $credentials = ['email' => Str::lower($login)];
        } else {
            $credentials = ['phone' => preg_replace('/\s+/', '', $login)];
        }

        $credentials['password'] = (string) $request->input('password');
        $credentials['is_active'] = true;

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'login' => 'Invalid email/phone or password, or your account is inactive.',
            ]);
        }

        $request->session()->regenerate();

        return $this->redirectByRole(Auth::user()->role, true);
    }

    private function redirectByRole(string $role, bool $intended = false)
    {
        $route = match ($role) {
            'admin' => 'admin.dashboard',
            'pharmacy_owner' => 'owner.dashboard',
            'pharmacy_staff' => 'staff.dashboard',
            'customer' => 'customer.dashboard',
            default => null,
        };

        if ($route === null) {
            return $this->logoutInvalidRole();
        }

        return $intended
            ? redirect()->intended(route($route))
            : redirect()->route($route);
    }

    private function logoutInvalidRole()
    {
        Auth::logout();

        return redirect()
            ->route('login')
            ->withErrors([
                'login' => 'Your account role is not recognized.',
            ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'You have been logged out successfully.');
    }
}
