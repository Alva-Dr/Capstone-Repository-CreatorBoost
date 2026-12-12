<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'channel_id',
        'title',
        'description',
        'published_at',
        'thumbnail_url',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function channel()
    {
        return $this->belongsTo(Channel::class);
    }

    public function snapshots()
    {
        return $this->hasMany(VideoSnapshot::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Keyword::class, 'video_tags');
    }

    public function applyKeywordPhrases(array $phrases, ?int $userId = null)
    {
        $owner = $userId ?? ($this->channel?->user_id ?? auth()->id());

        $keywordIds = collect($phrases)
            ->map(function (string $phrase) use ($owner): ?int {
                $phrase = trim($phrase);
                if ($phrase === '') {
                    return null;
                }

                $keyword = Keyword::firstOrCreate(
                    ['phrase' => $phrase, 'user_id' => $owner],
                    ['last_updated' => now()],
                );

                $keyword->increment('times_used');

                return $keyword->id;
            })
            ->filter()
            ->values();

        if ($keywordIds->isNotEmpty()) {
            $this->tags()->syncWithoutDetaching($keywordIds->all());
        }

        return $keywordIds;
    }

    public function optimizationChecklist()
    {
        return $this->hasOne(OptimizationChecklist::class);
    }
}
