<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        {
            $now = now();
            DB::table('products')->insert([
                'name' => 'Produk A',
                'type' => 'Elektronik',
                'price' => 1500000.00,
                'quantity' => 10,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('products')->insert([
                'name' => 'Produk B',
                'type' => 'Sembako',
                'price' => 15000.00,
                'quantity' => 15,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('products')->insert([
                'name' => 'Produk C',
                'type' => 'Furnitur',
                'price' => 30000.00,
                'quantity' => 5,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
