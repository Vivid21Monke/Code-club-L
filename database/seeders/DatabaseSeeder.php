<?php

namespace Database\Seeders;

use App\Models\DalibasPlans;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
         DalibasPlans::firstOrCreate(['nosaukums' => 'Bezmaksas'], ['cena' => 0]);
         DalibasPlans::firstOrCreate(['nosaukums' => 'Premium'], ['cena' => 9.99]);
    }
}
