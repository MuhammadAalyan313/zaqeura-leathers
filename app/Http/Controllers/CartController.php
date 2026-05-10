<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Actions\AddToCartAction;
use App\Models\Cart;

class CartController extends Controller
{
    /**
     * GET CART - HTML PAGE
     */
    public function index()
    {
        $cart = $this->getCart();
        $cart->load('items.variant.product');
        $total = $this->calculateTotal($cart);

        return view('web.pages.cart', compact('cart', 'total'));
    }

    /**
     * GET CART AS JSON (for Alpine store)
     */
    public function json()
    {
        $cart = $this->getCart();
        $cart->load('items.variant.product');

        $items = $cart->items->map(function ($item) {
            return [
                'id'       => $item->id,
                'variant_id' => $item->variant_id,
                'quantity' => $item->quantity,
                'price'    => $item->price_snapshot,
                'total'    => $item->price_snapshot * $item->quantity,
                'product_name' => $item->variant->product->name ?? 'Product',
                'product_image' => optional($item->variant->product->images->where('is_primary', 1)->first()
                                    ?? $item->variant->product->images->first())->image_url,
                'sku' => $item->variant->sku ?? 'N/A',
            ];
        });

        $total = $this->calculateTotal($cart);
        $count = $cart->items->count();

        return response()->json([
            'items'  => $items,
            'count'  => $count,
            'total'  => $total,
            'subtotal' => $total,
            'shipping' => $total >= 5000 ? 0 : 200,
            'grand_total' => $total >= 5000 ? $total : $total + 200,
        ]);
    }

    /**
     * ADD TO CART - JSON RESPONSE
     */
    public function add(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1|max:10'
        ]);

        try {
            $cart = app(AddToCartAction::class)->execute(
                auth()->user(),
                $request->variant_id,
                $request->quantity
            );

            $cart->load('items.variant.product');
            $total = $this->calculateTotal($cart);

            // Build response
            $items = $cart->items->map(function ($item) {
                return [
                    'id'       => $item->id,
                    'variant_id' => $item->variant_id,
                    'quantity' => $item->quantity,
                    'price'    => $item->price_snapshot,
                    'total'    => $item->price_snapshot * $item->quantity,
                    'product_name' => $item->variant->product->name ?? 'Product',
                    'product_image' => optional($item->variant->product->images->where('is_primary', 1)->first()
                                        ?? $item->variant->product->images->first())->image_url,
                    'sku' => $item->variant->sku ?? 'N/A',
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Product added to cart!',
                'items'   => $items,
                'count'   => $cart->items->count(),
                'total'   => $total,
                'subtotal' => $total,
                'shipping' => $total >= 5000 ? 0 : 200,
                'grand_total' => $total >= 5000 ? $total : $total + 200,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add to cart: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * UPDATE ITEM QTY - JSON RESPONSE
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:10'
        ]);

        try {
            $cart = $this->getCart();
            $item = $cart->items()->where('id', $id)->firstOrFail();
            $item->update(['quantity' => $request->quantity]);

            $cart->load('items.variant.product');
            $total = $this->calculateTotal($cart);

            $items = $cart->items->map(function ($item) {
                return [
                    'id'       => $item->id,
                    'variant_id' => $item->variant_id,
                    'quantity' => $item->quantity,
                    'price'    => $item->price_snapshot,
                    'total'    => $item->price_snapshot * $item->quantity,
                    'product_name' => $item->variant->product->name ?? 'Product',
                    'product_image' => optional($item->variant->product->images->where('is_primary', 1)->first()
                                        ?? $item->variant->product->images->first())->image_url,
                    'sku' => $item->variant->sku ?? 'N/A',
                ];
            });

            return response()->json([
                'success' => true,
                'items'   => $items,
                'count'   => $cart->items->count(),
                'total'   => $total,
                'subtotal' => $total,
                'shipping' => $total >= 5000 ? 0 : 200,
                'grand_total' => $total >= 5000 ? $total : $total + 200,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Update failed'
            ], 400);
        }
    }

    /**
     * REMOVE ITEM - JSON RESPONSE
     */
    public function remove($id)
    {
        try {
            $cart = $this->getCart();
            $cart->items()->where('id', $id)->delete();

            $cart->load('items.variant.product');
            $total = $this->calculateTotal($cart);

            $items = $cart->items->map(function ($item) {
                return [
                    'id'       => $item->id,
                    'variant_id' => $item->variant_id,
                    'quantity' => $item->quantity,
                    'price'    => $item->price_snapshot,
                    'total'    => $item->price_snapshot * $item->quantity,
                    'product_name' => $item->variant->product->name ?? 'Product',
                    'product_image' => optional($item->variant->product->images->where('is_primary', 1)->first()
                                        ?? $item->variant->product->images->first())->image_url,
                    'sku' => $item->variant->sku ?? 'N/A',
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Item removed',
                'items'   => $items,
                'count'   => $cart->items->count(),
                'total'   => $total,
                'subtotal' => $total,
                'shipping' => $total >= 5000 ? 0 : 200,
                'grand_total' => $total >= 5000 ? $total : $total + 200,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Remove failed'
            ], 400);
        }
    }

    /**
     * CLEAR CART - JSON RESPONSE
     */
    public function clear()
    {
        try {
            $cart = $this->getCart();
            $cart->items()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Cart cleared',
                'items'   => [],
                'count'   => 0,
                'total'   => 0,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Clear failed'
            ], 400);
        }
    }

    /**
     * PRIVATE: GET CART
     */
    private function getCart()
    {
        if (auth()->check()) {
            return Cart::firstOrCreate(['user_id' => auth()->id()]);
        }

        return Cart::firstOrCreate(['session_id' => session()->getId()]);
    }

    /**
     * PRIVATE: CALCULATE TOTAL
     */
    private function calculateTotal($cart)
    {
        return $cart->items->sum(function ($item) {
            return $item->price_snapshot * $item->quantity;
        });
    }
}