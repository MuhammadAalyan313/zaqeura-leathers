<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductService
{

    public function store(array $data)
    {
        return DB::transaction(function () use ($data) {

            // 🛍️ Create Product
            $product = Product::create([
                'categories_id' => $data['categories_id'],
                'name' => $data['name'],
                'slug' => Str::slug($data['name']) . '-' . time(),
                'description' => $data['description'] ?? null,
                'status' => $data['status'] ?? 'draft',
            ]);

            // 🧩 Variants (optional)
            if (!empty($data['variants'])) {
                foreach ($data['variants'] as $variant) {
                    $product->productVariants()->create([
                        'name' => $variant['name'] ?? null,
                        'price' => $variant['price'] ?? 0,
                        'stock' => $variant['stock'] ?? 0,
                        'sku' => $variant['sku'] ?? 0,
                    ]);
                }
            }

        if (!empty($data['images'])) {
    foreach ($data['images'] as $image) {

        if (!$image->isValid()) continue;

        $path = $image->store('products', 'public');

        $product->images()->create([
            'image_url' => $path,
        ]);
    }
}

            return $product;
        });
    }
    public function update(Product $product, array $data)
    {
        return DB::transaction(function () use ($product, $data) {

            $product->update([
                'categories_id' => $data['categories_id'],
                'name' => $data['name'],
                'slug' => Str::slug($data['name']) . '-' . time(),
                'description' => $data['description'] ?? null,
                'status' => $data['status'] ?? 'draft',
            ]);

            return $product;
        });
    }
    public function delete(Product $product)
    {
        return DB::transaction(function () use ($product) {
            $product->delete();
        });
    }

}