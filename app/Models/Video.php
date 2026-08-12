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

    public function optimizationChecklist()
    {
        return $this->hasOne(OptimizationChecklist::class);
    }
}
