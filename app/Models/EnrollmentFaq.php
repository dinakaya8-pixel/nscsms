<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnrollmentFaq extends Model
{
    protected $fillable = [
        'question',
        'answer',
        'sub_heading',
        'sub_description',
        'bullets',
        'sort_order',
    ];

    protected $casts = [
        'bullets' => 'array',
    ];
}
