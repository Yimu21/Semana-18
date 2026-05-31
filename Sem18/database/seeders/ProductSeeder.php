<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    
    public function run(): void
{
    Product::create(['name' => 'Laptop Mac', 'price' => 750.00, 'stock' => 25]);
    Product::create(['name' => 'Mouse  inalambrico', 'price' => 25.00, 'stock' => 100]);
    Product::create(['name' => 'Extension', 'price' => 60.00, 'stock' => 1000]);
}
}
