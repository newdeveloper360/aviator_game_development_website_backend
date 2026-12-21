<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'company_name',
        'site_title',
        'meta_description',
        'meta_keywords',
        'email',
        'mobile',
        'website',
        'address',
        'maintenance_mode',
        'maintenance_message',
        'facebook',
        'instagram',
        'youtube',
    ];

    protected $casts = [
        'maintenance_mode' => 'boolean',
    ];
}
