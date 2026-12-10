<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Review;
use App\Models\Sneaker;
use App\Models\User;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sneaker = Sneaker::first();
        $user = User::first();

        if ($sneaker && $user) {
            Review::create([
                'sneaker_id' => $sneaker->id,
                'user_id' => $user->id,
                'rating' => 4,
                'comment' => 'Erg comfortable en super leuk!',
            ]);
        }
    }
}