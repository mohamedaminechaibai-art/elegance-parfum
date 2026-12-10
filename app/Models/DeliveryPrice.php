<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryPrice extends Model
{
    protected $fillable = [
        'wilaya',
        'price',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
        ];
    }
}
