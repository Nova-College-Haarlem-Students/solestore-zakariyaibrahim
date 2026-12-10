<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Orderrow;
use App\Models\Order;
use App\Models\Sneaker;

class OrderrowSeeder extends Seeder
{
    public function run(): void
    {
        $order = Order::first();
        $sneaker = Sneaker::first();

        if ($order && $sneaker) {
            Orderrow::create([
                'order_id' => $order->id,
                'sneaker_id' => $sneaker->id,
                'quantity' => 1,
                'price_in_cents' => 12995,
            ]);
        }
    }
}