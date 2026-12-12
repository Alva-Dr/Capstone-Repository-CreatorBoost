<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http as HttpClient;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function demoLogin()
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@creatorboost.test'],
            [
                'name' => 'Demo Creator',
                'password' => Hash::make(Str::random(24)),
            ]
        );

        Auth::login($user, true);

        return redirect()->route('dashboard');
    }

    public function demoAdminLogin()
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@creatorboost.test'],
            [
                'name' => 'Platform Admin',
                'password' => Hash::make(Str::random(24)),
                'is_super_admin' => true,
                'subscription_tier' => 'premium',
                'subscription_status' => 'active',
            ]
        );

        // Keep the demo admin account usable even if it was changed previously.
        if (! $user->is_super_admin || $user->subscription_tier !== 'premium' || $user->subscription_status !== 'active') {
            $user->update([
                'is_super_admin' => true,
                'subscription_tier' => 'premium',
                'subscription_status' => 'active',
            ]);
        }

        Auth::login($user, true);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
