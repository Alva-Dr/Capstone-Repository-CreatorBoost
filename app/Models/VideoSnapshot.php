<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoSnapshot extends Model
{
    use HasFactory;

    protected $fillable = [
        'video_id',
        'captured_at',
        'view_count',
        'like_count',
        'comment_count',
    ];

    protected $casts = [
        'captured_at' => 'datetime',
    ];

    public function video()
    {
        return $this->belongsTo(Video::class);
    }
}
