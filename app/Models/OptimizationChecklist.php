<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OptimizationChecklist extends Model
{
    use HasFactory;

    protected $fillable = [
        'video_id',
        'has_high_res_thumbnail',
        'has_tags_in_title',
        'has_tags_in_description',
        'cards_added',
    ];

    protected $casts = [
        'has_high_res_thumbnail' => 'boolean',
        'has_tags_in_title' => 'boolean',
        'has_tags_in_description' => 'boolean',
        'cards_added' => 'boolean',
    ];

    public function video()
    {
        return $this->belongsTo(Video::class);
    }
}
