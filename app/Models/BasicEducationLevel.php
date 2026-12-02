<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BasicEducationLevel extends Model
{
    public const STAGES = [
        'early_childhood' => 'Early Childhood',
        'elementary' => 'Elementary',
        'junior_high' => 'Junior High School',
        'senior_high' => 'Senior High School',
    ];

    protected $fillable = [
        'stage',
        'name',
        'sort_order',
    ];
}
