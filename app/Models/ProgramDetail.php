<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramDetail extends Model
{
    protected $fillable = [
        'program_id',
        'slug',
        'code',
        'title',
        'banner_subtitle',
        'banner_image',
        'overview',
        'majors_callout_title',
        'majors',
        'head_name',
        'head_role',
        'head_photo',
        'contact_email',
        'contact_phone',
        'contact_location',
        'program_faqs',
        'updates',
    ];

    protected $casts = [
        'majors' => 'array',
        'program_faqs' => 'array',
        'updates' => 'array',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
}
