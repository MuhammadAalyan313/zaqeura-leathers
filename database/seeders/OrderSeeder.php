<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\User;
use App\Models\Address;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $addresses = Address::all();

        if ($users->isEmpty() || $addresses->isEmpty()) {
            $this->command->error('⚠️ Run User & Address Seeder first!');
            return;
        }

        for ($i = 1; $i <= 20; $i++) {

            Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(6)),
                'user_id' => $users->random()->id,
                'address_id' => $addresses->random()->id,

                'status' => collect([
                    'pending','confirmed','shipped','delivered','cancelled'
                ])->random(),

                'payment_status' => collect([
                    'pending','paid','failed','refunded'
                ])->random(),

                'subtotal' => rand(1000, 5000),
                'discount_total' => rand(0, 500),
                'shipping_cost' => rand(100, 300),

                'grand_total' => rand(1200, 6000),
            ]);
        }
    }
}
