<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150|unique:users,email',
            'phone' => 'nullable|string|max:32',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?: null,
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_CUSTOMER,
            'locale' => app()->getLocale(),
            'is_active' => true,
        ]);

        // Automatically attach any previous guest orders matching this buyer's email
        Order::query()
            ->whereNull('donor_id')
            ->where('donor_email', $user->email)
            ->update(['donor_id' => $user->id]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('customer.dashboard')->with('status', app()->getLocale() === 'ar'
            ? 'مرحباً بك! تم إنشاء حسابك بنجاح ويمكنك الآن تتبع جميع مشترياتك والمستفيدين.'
            : 'Welcome! Your account is ready to track all your purchases and recipients.');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => app()->getLocale() === 'ar'
                    ? 'بيانات الدخول غير صحيحة.'
                    : 'The provided credentials do not match our records.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        /** @var User $user */
        $user = Auth::user();

        return match ($user->role) {
            User::ROLE_ADMIN => redirect()->route('admin.dashboard'),
            User::ROLE_ORGANIZATION => redirect()->route('organization.dashboard'),
            User::ROLE_DISTRIBUTOR => redirect()->route('distributor.portal'),
            User::ROLE_CUSTOMER => redirect()->route('customer.dashboard'),
            default => redirect()->route('home'),
        };
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
