<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmergencyProcedure extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'icon',
        'steps',
        'sort_order',
    ];

    protected $casts = [
        'steps' => 'array',
    ];
}
