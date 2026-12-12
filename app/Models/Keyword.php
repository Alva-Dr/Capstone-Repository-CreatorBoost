<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keyword extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phrase',
        'search_volume',
        'search_low',
        'competition_score',
        'overall_score',
        'last_updated',
        'times_used',
    ];

    protected $casts = [
        'last_updated' => 'datetime',
        'times_used' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function videos()
    {
        return $this->belongsToMany(Video::class, 'video_tags');
    }
}
