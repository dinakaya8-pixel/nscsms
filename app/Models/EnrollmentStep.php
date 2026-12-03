<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnrollmentStep extends Model
{
    protected $fillable = [
        'step_number',
        'title',
        'description',
        'sort_order',
    ];
}
