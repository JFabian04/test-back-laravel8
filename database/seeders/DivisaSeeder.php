<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DivisaSeeder extends Seeder
{
    public function run(): void
    {
        // Seed a few common divisas; USD as base with exchange_rate = 1
        DB::table('divisas')->insertOrIgnore([
            ['name' => 'Dólar estadounidense', 'symbol' => 'USD', 'exchange_rate' => 1.000000, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Euro', 'symbol' => 'EUR', 'exchange_rate' => 0.900000, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Peso colombiano', 'symbol' => 'COP', 'exchange_rate' => 4000.000000, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
