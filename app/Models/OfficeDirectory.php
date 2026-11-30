<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfficeDirectory extends Model
{
    protected $fillable = [
        'name',
        'category',
        'phone',
        'email',
        'sort_order',
    ];
}
