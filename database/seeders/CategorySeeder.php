<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Jackets',
            'Leather Jackets',
            'Winter Collection',
            'Men Collection',
            'Women Collection'
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate([
                'name' => $cat
            ], [
                'slug' => Str::slug($cat)
            ]);
        }
    }
}
