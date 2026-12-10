<?php

namespace Database\Seeders;

use App\Models\DeliveryPrice;
use Illuminate\Database\Seeder;

class DeliveryPriceSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('wilayas') as $wilaya) {
            DeliveryPrice::query()->updateOrCreate(
                ['wilaya' => $wilaya],
                ['price' => DeliveryPrice::query()->where('wilaya', $wilaya)->value('price') ?? 8.00],
            );
        }
    }
}
