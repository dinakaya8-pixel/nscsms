<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthProtocolItem extends Model
{
    protected $fillable = [
        'health_protocol_id',
        'detail',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function protocol(): BelongsTo
    {
        return $this->belongsTo(HealthProtocol::class, 'health_protocol_id');
    }
}
