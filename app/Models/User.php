<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Channel;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Http;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_super_admin',
        'subscription_tier',
        'subscription_status',
        'youtube_access_token',
        'youtube_refresh_token',
        'youtube_token_expires_at',
    ];

    public function channels()
    {
        return $this->hasMany(Channel::class);
    }

    public function keywords()
    {
        return $this->hasMany(Keyword::class);
    }

    public function videoAnalyses()
    {
        return $this->hasMany(VideoAnalysis::class);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'youtube_access_token',
        'youtube_refresh_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_super_admin' => 'boolean',
            'youtube_token_expires_at' => 'datetime',
            'youtube_access_token' => 'encrypted',
            'youtube_refresh_token' => 'encrypted',
        ];
    }

    public function getYoutubeAccessToken(): ?string
    {
        if ($this->youtube_token_expires_at && $this->youtube_token_expires_at->isPast()) {
            return $this->refreshYoutubeToken();
        }

        return $this->youtube_access_token;
    }

    public function refreshYoutubeToken(): ?string
    {
        if (!$this->youtube_refresh_token) {
            return null;
        }

        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'refresh_token' => $this->youtube_refresh_token,
            'grant_type' => 'refresh_token',
        ]);

        if ($response->failed()) {
            return null;
        }

        $this->update([
            'youtube_access_token' => $response->json('access_token'),
            'youtube_token_expires_at' => now()->addSeconds((int) $response->json('expires_in', 3600)),
        ]);

        return $this->youtube_access_token;
    }
}
