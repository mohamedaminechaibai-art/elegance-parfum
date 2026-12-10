<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'version',
        'price',
        'stock',
        'image',
        'notes',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
        ];
    }

    /**
     * The picture of the product as a full address, so it opens in the shop
     * and in the dashboard, also when the site lives in a subfolder.
     */
    protected function image(): Attribute
    {
        return Attribute::make(
            get: function (?string $value): string {
                $value = (string) $value;

                if ($value === '') {
                    return '';
                }

                if (str_starts_with($value, 'http://')
                    || str_starts_with($value, 'https://')
                    || str_starts_with($value, 'data:')) {
                    return $value;
                }

                return asset(ltrim($value, '/'));
            },
        );
    }

    /**
     * The stored path, without the address of the site.
     */
    public function imagePath(): string
    {
        return (string) $this->getRawOriginal('image');
    }

    /**
     * The version that drives the page theme: "him" or "her".
     */
    public function theme(): string
    {
        return $this->version;
    }
}
