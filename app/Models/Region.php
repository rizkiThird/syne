<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Region extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'latitude',
        'longitude',
        'radius_km',
        'theme_color',
        'description',
        'fun_fact',
        'hero_image',
    ];

    public function destinations(): HasMany
    {
        return $this->hasMany(Destination::class);
    }
}