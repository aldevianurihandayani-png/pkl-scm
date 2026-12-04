<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'project_name',
        'project_description',
        'project_image',
        'service_category',
        'statistic_value',
        'statistic_description',
        'rating',
        'testimonial',
        'client_name',
        'client_position',
        'client_photo',
        'is_verified',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_verified' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
