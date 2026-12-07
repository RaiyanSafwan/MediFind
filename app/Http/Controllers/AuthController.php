<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Show the common login page.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        return view('auth.login');
    }

    /**
     * Authenticate user and redirect according to role.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['is_active'] = true;

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Invalid email or password, or your account is inactive.',
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::user();

        return $this->redirectByRole($user->role);
    }

    /**
     * Redirect users to their role-specific dashboard.
     */
    private function redirectByRole(string $role)
    {
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'pharmacy_owner' => redirect()->route('owner.dashboard'),
            'pharmacy_staff' => redirect()->route('inventory-alerts'),
            'customer' => redirect()->route('customer.dashboard'),
            default => $this->logoutInvalidRole(),
        };
    }

    /**
     * Logout accounts with unsupported roles.
     */
    private function logoutInvalidRole()
    {
        Auth::logout();

        return redirect()
            ->route('login')
            ->withErrors([
                'email' => 'Your account role is not recognized.',
            ]);
    }

    /**
     * Logout authenticated user.
     */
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

