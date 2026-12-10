<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'reference',
        'first_name',
        'last_name',
        'phone',
        'wilaya',
        'items_summary',
        'total',
        'delivery_price',
        'status',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'float',
            'delivery_price' => 'float',
            'delivered_at' => 'datetime',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * A short, clear name for the order step.
     */
    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Waiting for call',
            'confirmed' => 'Confirmed by phone',
            'in_shop' => 'In our magazine',
            'in_delivery' => 'In the delivery company',
            'delivered' => 'Delivered, client received',
            'cancelled' => 'Cancelled',
            default => ucfirst(str_replace('_', ' ', (string) $this->status)),
        };
    }
}
