<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();

        if ($categories->isEmpty()) {
            $this->command->error('⚠️ Please run CategorySeeder first!');
            return;
        }

        $products = [
            'Black Leather Jacket',
            'Brown Biker Jacket',
            'Winter Hoodie Jacket',
            'Men Slim Fit Jacket',
            'Women Stylish Coat',
            'Classic Bomber Jacket',
            'Fur Collar Jacket',
            'Denim Jacket',
            'Casual Street Jacket',
            'Premium Leather Coat'
        ];

        foreach ($products as $key => $name) {

            Product::firstOrCreate([
                'slug' => Str::slug($name)
            ], [
                'categories_id' => $categories->random()->id,
                'name' => $name,
                'description' => 'High quality ' . $name . ' for winter season.',
                'status' => $key % 2 == 0 ? 'active' : 'inactive', // mix data
            ]);
        }
    }
}
