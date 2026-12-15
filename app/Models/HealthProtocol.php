<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HealthProtocol extends Model
{
    public const ICONS = [
        'shield' => 'Shield',
        'medical' => 'Medical',
        'alert' => 'Warning',
        'fire' => 'Fire',
        'earthquake' => 'Earthquake',
        'weather' => 'Weather',
    ];

    protected $fillable = [
        'title',
        'icon',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(HealthProtocolItem::class)->orderBy('sort_order')->orderBy('id');
    }
}
