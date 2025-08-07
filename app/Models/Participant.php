<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Participant extends Model
{
    protected $fillable = [
        'album_id',
        'name',
        'photo_path'
    ];

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }
}
