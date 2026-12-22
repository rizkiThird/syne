<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Destination extends Model
{
    protected $fillable = [
        'region_id',
        'name',
        'slug',
        'category',
        'description',
        'address',
        'latitude',
        'longitude',
        'image',
        'is_unique',
    ];

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }
}