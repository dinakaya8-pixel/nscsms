<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    protected $fillable = [
        'section',
        'title',
        'benefit_highlight',
        'description',
        'requirements',
        'application_steps',
        'sort_order',
    ];

    protected $casts = [
        'requirements' => 'array',
        'application_steps' => 'array',
    ];
}
