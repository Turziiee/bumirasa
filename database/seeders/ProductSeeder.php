<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'category_id' => 1,
                'product_name' => 'Tepung Terigu Segitiga Biru',
                'description' => 'Tepung serbaguna berkualitas.',
                'price' => 12000,
                'stock' => 50,
                'image' => 'tepung.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 1,
                'product_name' => 'Gula Halus Premium',
                'description' => 'Gula halus lembut untuk baking.',
                'price' => 15000,
                'stock' => 40,
                'image' => 'gula.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 3,
                'product_name' => 'Spatula Silicone',
                'description' => 'Spatula tahan panas.',
                'price' => 18000,
                'stock' => 30,
                'image' => 'spatula.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 4,
                'product_name' => 'Nozzle Dekorasi Kue',
                'description' => 'Set nozzle dekorasi.',
                'price' => 25000,
                'stock' => 25,
                'image' => 'nozzle.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 5,
                'product_name' => 'Mixer Roti Mini',
                'description' => 'Mixer praktis untuk dapur.',
                'price' => 250000,
                'stock' => 10,
                'image' => 'mixer.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 6,
                'product_name' => 'Kotak Kue Kraft',
                'description' => 'Kemasan ramah lingkungan.',
                'price' => 5000,
                'stock' => 100,
                'image' => 'box.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
