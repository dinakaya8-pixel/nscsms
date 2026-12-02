<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OsasProfile extends Model
{
    protected $fillable = [
        'eyebrow',
        'heading',
        'description',
        'services_label',
        'services',
        'processes_label',
        'basic_processes',
        'office_title',
        'location',
        'office_hours',
        'phone',
        'email',
        'facebook_label',
        'facebook_url',
    ];

    protected $casts = [
        'services' => 'array',
    ];
}
