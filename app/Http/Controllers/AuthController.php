<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->merge([
            'email' => Str::lower(
                trim((string) $request->input('email'))
            ),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9]{10,15}$/'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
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

        return redirect()->route(
            $user->isOwner() ? 'pharmacy.create' : 'catalog'
        );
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

        return $this->redirectByRole(Auth::user()->role);
    }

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

    private function logoutInvalidRole()
    {
        Auth::logout();

        return redirect()
            ->route('login')
            ->withErrors([
                'email' => 'Your account role is not recognized.',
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
