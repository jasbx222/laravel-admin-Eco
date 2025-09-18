<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Client;
use App\Models\Coupon;
use Illuminate\Database\Seeder;
use App\Enums\OrderStatus;

class OrdersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // جلب بعض العملاء
        $clients = Client::take(5)->get(); 
        $coupons = Coupon::all();

        foreach ($clients as $client) {
            $coupon = $coupons->random() ?? null; 
            $discount = $coupon ? 10 : 0; 
            Order::create([
                'client_id' => $client->id,
                'status' => OrderStatus::PENDING, 
                'coupon_id' => $coupon?->id,
                'discount' => $discount,
                'total' => 100 + rand(10, 100) - $discount,
                'delivery_price' => rand(5, 20),
            ]);
        }
    }
}
