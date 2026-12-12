<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoAnalysis extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'video_id',
        'original_name',
        'disk',
        'disk_path',
        'mime_type',
        'size_bytes',
        'status',
        'driver',
        'transcript',
        'summary',
        'description_suggestion',
        'keywords',
        'tags',
        'title_suggestions',
        'topics',
        'scene_labels',
        'metadata',
        'confidence',
        'analyzed_at',
    ];

    protected $casts = [
        'keywords' => 'array',
        'tags' => 'array',
        'title_suggestions' => 'array',
        'topics' => 'array',
        'scene_labels' => 'array',
        'metadata' => 'array',
        'confidence' => 'float',
        'analyzed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function video()
    {
        return $this->belongsTo(Video::class);
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Shape the analysis for the upload / SEO interface.
     *
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'driver' => $this->driver,
            'original_name' => $this->original_name,
            'mime_type' => $this->mime_type,
            'size_bytes' => $this->size_bytes,
            'transcript' => $this->transcript,
            'summary' => $this->summary,
            'description' => $this->description_suggestion,
            'title_suggestions' => $this->title_suggestions ?? [],
            'keywords' => $this->keywords ?? [],
            'tags' => $this->tags ?? [],
            'topics' => $this->topics ?? [],
            'scene_labels' => $this->scene_labels ?? [],
            'confidence' => $this->confidence,
            'metadata' => $this->metadata ?? [],
            'analyzed_at' => $this->analyzed_at?->toIso8601String(),
        ];
    }
}
