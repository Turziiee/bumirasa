<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            ['category_name' => 'Baking'],
            ['category_name' => 'Cooking & Grocery'],
            ['category_name' => 'Baking Tools'],
            ['category_name' => 'Decoration Tools'],
            ['category_name' => 'Kitchen Appliance'],
            ['category_name' => 'Packaging'],
        ]);
    }
}