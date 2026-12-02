<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmergencyContact extends Model
{
    protected $fillable = [
        'group_type',
        'name',
        'role_or_note',
        'phone',
        'sort_order',
    ];
}
