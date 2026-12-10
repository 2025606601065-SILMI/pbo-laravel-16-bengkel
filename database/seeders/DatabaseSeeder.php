<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bengkel.test'],
            [
                'name' => 'Silmi (Owner)',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'mekanik@bengkel.test'],
            [
                'name' => 'Budi Mekanik',
                'role' => 'mekanik',
                'password' => Hash::make('password'),
            ]
        );

        $items = [
            ['code' => 'OLI-MTR-01', 'name' => 'Oli AHM MPX2 0.8L (Motor Matic)', 'category' => 'part', 'buy_price' => 42000, 'sell_price' => 55000, 'stock' => 15],
            ['code' => 'OLI-MBL-01', 'name' => 'Oli Shell Helix HX7 4L (Mobil)', 'category' => 'part', 'buy_price' => 280000, 'sell_price' => 350000, 'stock' => 6],
            ['code' => 'FLT-MBL-01', 'name' => 'Filter Oli Toyota / Daihatsu', 'category' => 'part', 'buy_price' => 30000, 'sell_price' => 45000, 'stock' => 10],
            ['code' => 'KMP-MTR-01', 'name' => 'Kampas Rem Depan Motor Matic', 'category' => 'part', 'buy_price' => 28000, 'sell_price' => 45000, 'stock' => 3],
            ['code' => 'JASA-MTR-01', 'name' => 'Jasa Servis Ringan Motor', 'category' => 'service', 'buy_price' => 0, 'sell_price' => 45000, 'stock' => 0],
            ['code' => 'JASA-MBL-01', 'name' => 'Jasa Tune Up & Ganti Oli Mobil', 'category' => 'service', 'buy_price' => 0, 'sell_price' => 150000, 'stock' => 0],
        ];

        foreach ($items as $item) {
            Item::updateOrCreate(['code' => $item['code']], $item);
        }

        $customerMotor = Customer::firstOrCreate(
            ['name' => 'Andi Pratama'],
            ['phone' => '081234567890', 'address' => 'Jl. Melati No. 12']
        );
        $customerMotor->vehicles()->firstOrCreate(
            ['plate_number' => 'BE1234AB'],
            ['vehicle_type' => 'motor', 'brand' => 'Honda', 'model' => 'Vario 125']
        );

        $customerMobil = Customer::firstOrCreate(
            ['name' => 'Rina Wijaya'],
            ['phone' => '081298765432', 'address' => 'Jl. Sudirman No. 45']
        );
        $customerMobil->vehicles()->firstOrCreate(
            ['plate_number' => 'BE5678CD'],
            ['vehicle_type' => 'mobil', 'brand' => 'Toyota', 'model' => 'Avanza']
        );
    }
}
