<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['Elektronik', 'Buku', 'Pakaian', 'Perabotan'];
        $units = ['pcs', 'unit', 'box', 'kg'];
        $now = Carbon::now();

        for ($i = 1; $i <= 10; $i++) {
            DB::table('products')->insert([
                'created_by' => 1,
                'updated_by' => 1,
                'product_name' => 'Produk ' . Str::words(2, true),
                'product_code' => 'SKU-' . Str::upper(Str::random(5)) . $i,
                'category' => $categories[array_rand($categories)],
                'unit' => $units[array_rand($units)],
                'price' => rand(50, 1000) * 1000,
                'quantity' => rand(10, 200),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
