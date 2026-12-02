<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OsasServiceCard extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'summary',
        'icon',
        'show_in_overview',
        'show_in_details',
        'detail_description',
        'location_note',
        'schedule_note',
        'contact_email',
        'contact_phone',
        'items_heading',
        'items_list',
        'sort_order',
    ];

    protected $casts = [
        'show_in_overview' => 'boolean',
        'show_in_details' => 'boolean',
        'items_list' => 'array',
    ];
}
