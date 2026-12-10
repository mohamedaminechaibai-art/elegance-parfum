<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::query()->updateOrCreate(
            ['slug' => 'elysee-pour-homme'],
            [
                'name' => 'Élysée pour Homme',
                'version' => 'him',
                'price' => 120.00,
                'stock' => 40,
                'image' => '/images/him.jpg',
                'notes' => 'Bergamot · Vetiver · Amber',
                'description' => 'A warm, woody signature. Bergamot opens clean, vetiver stays close, amber keeps the trail for hours.',
            ],
        );

        Product::query()->updateOrCreate(
            ['slug' => 'elysee-pour-femme'],
            [
                'name' => 'Élysée pour Femme',
                'version' => 'her',
                'price' => 135.00,
                'stock' => 40,
                'image' => '/images/her.jpg',
                'notes' => 'Peony · Iris · White Musk',
                'description' => 'A soft, powdery signature. Peony and iris bloom at the heart, white musk leaves a quiet glow.',
            ],
        );
    }
}
