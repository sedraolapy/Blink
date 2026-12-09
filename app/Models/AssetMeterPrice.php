<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetMeterPrice extends Model
{
    protected $fillable = [
        'type',
        'local_price_per_meter',
        'foreign_price_per_meter',
    ];

    protected function casts(): array
    {
        return [
            'local_price_per_meter' => 'decimal:2',
            'foreign_price_per_meter' => 'decimal:2',
        ];
    }
}
