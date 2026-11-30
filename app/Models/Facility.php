<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    protected $fillable = [
        'name',
        'category',
        'description',
        'image_path',
        'features',
        'sort_order',
    ];

    protected $casts = [
        'features' => 'array',
    ];
}
