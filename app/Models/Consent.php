<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consent extends Model
{
    protected $fillable = [
        'guid',
        'consented_at',
        'version',
        'status',
        'ip_address',
        'user_agent',
        'expires_at',
        'cookie_duration',
        'performance_cookies',
        'marketing_cookies',
    ];

    protected $casts = [
        'consented_at' => 'datetime'
    ];
}
