<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'display_type',
        'is_featured',
        'show_in_footer',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'show_in_footer' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function media(): HasMany
    {
        return $this->hasMany(ServiceMedia::class)
            ->orderBy('sort_order');
    }

    public function scopes(): HasMany
    {
        return $this->hasMany(ServiceScope::class)
            ->orderBy('sort_order');
    }
}
