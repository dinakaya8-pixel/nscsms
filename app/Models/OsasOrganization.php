<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OsasOrganization extends Model
{
    protected $fillable = [
        'name',
        'specialization',
        'faculty_adviser',
        'president_head',
        'sort_order',
    ];
}
