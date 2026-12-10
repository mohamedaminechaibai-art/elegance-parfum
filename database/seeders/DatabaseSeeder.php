<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ProductSeeder::class);
        $this->call(DeliveryPriceSeeder::class);
        $this->call(AdminUserSeeder::class);
    }
}
