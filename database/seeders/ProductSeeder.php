<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Published products
        Product::factory()->published()->withImage()->count(15)->create();

        // Draft products
        Product::factory()->draft()->count(8)->create();

        // Mobile apps
        Product::factory()->mobileApp()->published()->count(6)->create();

        // Premium products
        Product::factory()->premium()->withImage()->count(3)->create();

        // Deleted products for testing
        Product::factory()->deleted()->count(5)->create();

        $this->command->info('✅ Product seeder berhasil dijalankan! Total: ' . Product::count() . ' records');
    }
}
