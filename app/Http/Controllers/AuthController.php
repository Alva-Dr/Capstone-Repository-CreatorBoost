<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http as HttpClient;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->scopes([
                'openid',
                'profile',
                'email',
                'https://www.googleapis.com/auth/youtube.readonly',
            ])
            ->with(['access_type' => 'offline', 'prompt' => 'consent'])
            ->redirect();
    }

    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        $user = User::firstOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName() ?: $googleUser->getNickname() ?: 'Google User',
                'password' => Hash::make(Str::random(24)),
            ]
        );

        Auth::login($user, true);

        $token = $googleUser->token;
        $channel = null;
        $videos = [];

        if ($token) {
            try {
                $channelResponse = HttpClient::withToken($token)
                    ->acceptJson()
                    ->get('https://www.googleapis.com/youtube/v3/channels', [
                        'part' => 'snippet,statistics',
                        'mine' => 'true',
                    ]);

                $channel = $channelResponse->json('items.0');

                $videoResponse = HttpClient::withToken($token)
                    ->acceptJson()
                    ->get('https://www.googleapis.com/youtube/v3/search', [
                        'part' => 'snippet',
                        'forMine' => 'true',
                        'order' => 'date',
                        'maxResults' => 6,
                        'type' => 'video',
                    ]);

                $videos = $videoResponse->json('items', []);
            } catch (\Throwable $exception) {
                session()->flash('error', 'Google login succeeded, but we could not fetch YouTube data.');
            }
        }

        session([
            'youtube_channel' => $channel,
            'youtube_videos' => $videos,
        ]);

        return redirect()->route('dashboard');
    }

    public function loginDemo(Request $request)
    {
        $role = $request->input('role', 'user');

        if ($role === 'admin') {
            $user = User::firstOrCreate(
                ['email' => 'admin@creatorboost.test'],
                [
                    'name' => 'Super Admin',
                    'password' => Hash::make(Str::random(24)),
                    'is_super_admin' => true,
                    'subscription_plan' => 'premium',
                    'subscription_status' => 'active',
                ]
            );
            
            session([
                'youtube_channel' => [
                    'snippet' => [
                        'title' => 'CreatorBoost Admin Studio',
                        'description' => 'Super Admin YouTube Control Panel',
                    ],
                    'statistics' => [
                        'subscriberCount' => 24890,
                        'viewCount' => 982100,
                    ],
                ],
                'youtube_videos' => [
                    ['snippet' => ['title' => 'Super Admin Platform Performance Overview', 'channelTitle' => 'CreatorBoost Admin Studio']],
                ],
            ]);
        } else {
            $user = User::firstOrCreate(
                ['email' => 'juan@creatorboost.ph'],
                [
                    'name' => 'Juan Dela Cruz',
                    'password' => Hash::make(Str::random(24)),
                    'is_super_admin' => false,
                    'subscription_plan' => 'pro',
                    'subscription_status' => 'active',
                ]
            );

            session([
                'youtube_channel' => [
                    'snippet' => [
                        'title' => 'CreatorBoost Studio',
                        'description' => 'Prototype YouTube channel demo',
                    ],
                    'statistics' => [
                        'subscriberCount' => 4821,
                        'viewCount' => 128400,
                    ],
                ],
                'youtube_videos' => [
                    ['snippet' => ['title' => 'Prototype YouTube Demo', 'channelTitle' => 'CreatorBoost Studio']],
                ],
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
