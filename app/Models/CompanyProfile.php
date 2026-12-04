<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $table = 'company_profiles';

    protected $fillable = [
        // Identitas perusahaan
        'company_name',
        'tagline',
        'short_description',
        'description',

        // Visi dan Misi
        'vision',
        'missions',

        // Core Values
        'core_values',

        // Keunggulan SCM
        'advantages',

        // Alur Kerja
        'workflows',

        // Kontak perusahaan
        'address',
        'phone',
        'whatsapp',
        'email',
        'website',

        // Media sosial
        'instagram',
        'facebook',
        'tiktok',
        'youtube',
    ];

    protected function casts(): array
    {
        return [
            'missions' => 'array',
            'core_values' => 'array',
            'advantages' => 'array',
            'workflows' => 'array',
        ];
    }
}
