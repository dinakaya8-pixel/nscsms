<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CourseGuideOption extends Model
{
    protected $fillable = [
        'title',
        'description',
        'sort_order',
    ];

    public function programs(): BelongsToMany
    {
        return $this->belongsToMany(Program::class);
    }
}
