<?php

namespace Database\Seeders;

use App\Models\Promo;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            MenuSeeder::class,
        ]);

        Promo::create(['code' => 'NGOPIPAGI', 'percent' => 10]);
    }
}
