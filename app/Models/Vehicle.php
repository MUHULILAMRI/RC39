<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'brand',
        'type',
        'category',
        'year',
        'capacity',
        'transmission',
        'fuel',
        'luggage',
        'services',
        'featured',
        'short_description',
        'description',
        'features',
        'image',
        'gallery',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'capacity' => 'integer',
            'services' => 'array',
            'featured' => 'boolean',
            'features' => 'array',
            'gallery' => 'array',
            'sort_order' => 'integer',
        ];
    }
}
