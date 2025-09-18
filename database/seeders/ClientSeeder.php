<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ClientsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // عملاء محددين يدويًا
        Client::create([
            'name' => 'Yassen',
            'phone' => '07700000001',
            'password' => bcrypt('password123'),
            'is_active' => true,
        ]);

        Client::create([
            'name' => 'Ahmed',
            'phone' => '07700000002',
            'password' => bcrypt('password123'),
            'is_active' => true,
        ]);

        // توليد 10 عملاء وهميين باستخدام factory
        \App\Models\Client::factory(10)->create();
    }
}
