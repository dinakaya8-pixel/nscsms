<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeniorHighTrack extends Model
{
    public const CATEGORIES = [
        'academic' => 'Academic Track',
        'technical_vocational' => 'Technical Vocational Track',
    ];

    protected $fillable = [
        'category',
        'name',
        'sort_order',
    ];
}
