<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * HOMEPAGE
     */
    public function index()
    {
        $products = Product::with(['images', 'productVariants', 'category'])
            ->where('status', 'active')
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::where('status', 'active')
            ->latest()
            ->get();

        return view('web.home', compact('products', 'categories'));
    }

    /**
     * PRODUCTS INDEX - ALL PRODUCTS PAGE
     */
    public function productIndex()
    {
        $products = Product::with(['images', 'productVariants', 'category'])
            ->where('status', 'active')
            ->latest()
            ->paginate(12);

        $categories = Category::where('status', 'active')
            ->latest()
            ->get();

        return view('web.products-list', compact('products', 'categories'));
    }

    /**
     * PRODUCT DETAIL PAGE
     */
    public function productShow($slug)
    {
        $product = Product::with(['images', 'productVariants', 'category'])
            ->where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();

        // Get related products from same category
        $relatedProducts = Product::with(['images', 'productVariants'])
            ->where('categories_id', $product->categories_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->take(4)
            ->get();

        return view('web.pages.product-show', compact('product', 'relatedProducts'));
    }

    /**
     * SALE PRODUCTS PAGE
     */
    public function productSale()
    {
        // Get products that have a compare_price (on sale)
        $products = Product::with(['images', 'productVariants', 'category'])
            ->whereHas('productVariants', function ($query) {
                $query->where('status', 'active')
                    ->whereNotNull('compare_price')
                    ->whereRaw('compare_price > price');
            })
            ->where('status', 'active')
            ->latest()
            ->paginate(12);

        $categories = Category::where('status', 'active')
            ->latest()
            ->get();

        return view('web.products-list', compact('products', 'categories'));
    }

    /**
     * CATEGORIES INDEX - ALL CATEGORIES PAGE
     */
    public function categoriesIndex()
    {
        $categories = Category::where('status', 'active')
            ->with('products')
            ->latest()
            ->get();

        return view('web.categories-list', compact('categories'));
    }

    /**
     * CATEGORY DETAIL PAGE
     */
    public function categoryShow($slug)
    {
        $category = Category::where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();

        $products = Product::with(['images', 'productVariants'])
            ->where('categories_id', $category->id)
            ->where('status', 'active')
            ->latest()
            ->paginate(12);

        $categories = Category::where('status', 'active')
            ->latest()
            ->get();

        return view('web.category-products', compact('category', 'products', 'categories'));
    }
}