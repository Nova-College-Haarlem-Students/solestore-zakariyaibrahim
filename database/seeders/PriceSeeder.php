<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Price;
use App\Models\Sneaker;

class PriceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all sneakers from the database
        $sneakers = Sneaker::all();

        foreach ($sneakers as $sneaker) {
            Price::create([
                'sneaker_id'     => $sneaker->id,
                'price'          => rand(9900, 28000), // Random price between €99.00 and €220.00 in cents
                'in_effect_date' => now()->subDays(rand(1, 30)),
            ]);
        }
    }
}