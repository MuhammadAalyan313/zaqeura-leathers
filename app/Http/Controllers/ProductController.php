<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Services\ProductService;

class ProductController extends Controller
{
    use AuthorizesRequests;
    public function __construct(public ProductService $productService)
    {
    }
    public function index()
    {
        $this->authorize('viewAny', Product::class);

        $products = Product::with('category')
            ->latest()
            ->get();

        return view('admin.products.index', compact('products'));
    }
    public function create()
    {
        $this->authorize('create', Product::class);
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'categories_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',

            'images.*' => 'nullable|image|mimes:jpg,jpeg,png',
            'variants.*.sku' => 'nullable|string|max:100|unique:product_variants,sku',
            'variants' => 'nullable|array',
            'variants.*.name' => 'nullable|string',
            'variants.*.price' => 'nullable|numeric',
            'variants.*.stock' => 'nullable|integer',
            ]);
            
            $validated['images'] = $request->file('images');
            
            $product = $this->productService->store($validated);
        return redirect()->back()->with('success', 'Product Addedd Successfully..');
    }
    public function show(Product $product)
{
    $this->authorize('view', $product);

    $product->load(['category', 'productVariants', 'images']);

    return view('admin.products.view', compact('product'));
}
    public function edit(Product $product)
    {
        $this->authorize('update', $product);

        return view('products.edit', compact('product'));
    }
    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);

        $product->delete();

        return back();
    }
}
