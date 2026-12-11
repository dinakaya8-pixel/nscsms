<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class NewsItem extends Model
{
    protected $fillable = [
        'title',
        'excerpt',
        'body',
        'category',
        'image_path',
        'is_featured',
        'published_date',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'published_date' => 'date',
            'expires_at' => 'date',
            'body' => 'string',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->whereNull('expires_at')
                ->orWhereDate('expires_at', '>=', now()->toDateString());
        });
    }
}
