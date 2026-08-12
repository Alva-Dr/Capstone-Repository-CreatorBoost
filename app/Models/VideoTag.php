<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoTag extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $primaryKey = null;
    protected $fillable = [
        'video_id',
        'keyword_id',
    ];

    public function video()
    {
        return $this->belongsTo(Video::class);
    }

    public function keyword()
    {
        return $this->belongsTo(Keyword::class);
    }
}
