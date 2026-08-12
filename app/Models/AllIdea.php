<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AllIdea extends Model
{
    use HasFactory;

    protected $table = 'allideas';

    protected $fillable = [
        'channel_id',
        'suggested_title',
        'search_prediction',
        'is_saved',
        'generated_at',
    ];

    protected $casts = [
        'is_saved' => 'boolean',
        'generated_at' => 'datetime',
    ];

    public function channel()
    {
        return $this->belongsTo(Channel::class);
    }
}
