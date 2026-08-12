<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keyword extends Model
{
    use HasFactory;

    protected $fillable = [
        'phrase',
        'search_volume',
        'search_low',
        'competition_score',
        'overall_score',
        'last_updated',
    ];

    protected $casts = [
        'last_updated' => 'datetime',
    ];

    public function videos()
    {
        return $this->belongsToMany(Video::class, 'video_tags');
    }
}
