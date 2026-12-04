<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ContactMessage extends Model
{
    protected $fillable = [
        'name',
        'company',
        'email',
        'whatsapp',
        'service',
        'message',
        'status',
    ];

    // Relasi ke permintaan layanan
    public function serviceRequest(): HasOne
    {
        return $this->hasOne(ServiceRequest::class);
    }
}
