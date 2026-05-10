<?php

namespace App\Actions;

use App\Models\Cart;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use Exception;

class AddToCartAction
{
    /**
     * Execute the add to cart logic.
     *
     * @param mixed $user        The authenticated user or null for guests
     * @param int $variantId     The ID of the product variant
     * @param int $qty           The quantity to add
     * @return Cart
     * @throws Exception
     */
    public function execute($user, $variantId, $qty)
    {
        // 1. Validation
        if ($qty < 1) {
            throw new Exception("Invalid quantity");
        }

        // 2. Use a Transaction to ensure data integrity
        return DB::transaction(function () use ($user, $variantId, $qty) {
            
            $cart = $this->getCart($user);

            // 3. Find the variant and ensure it is active
            $variant = ProductVariant::where('status', 'active')->findOrFail($variantId);

            // 4. Check if the item already exists in the cart
            $item = $cart->items()->where('variant_id', $variantId)->first();

            if ($item) {
                // If exists, just bump the quantity
                $item->increment('quantity', $qty);
            } else {
                // If new, create the record with a price snapshot
                $cart->items()->create([
                    'variant_id' => $variant->id,
                    'quantity' => $qty,
                    'price_snapshot' => $variant->price,
                ]);
            }

            // 5. Return the refreshed cart with related data loaded
            return $cart->fresh('items.variant.product');
        });
    }

    /**
     * Retrieve the cart for the user or the current session.
     */
    private function getCart($user)
    {
        if ($user) {
            return Cart::firstOrCreate(['user_id' => $user->id]);
        }

        return Cart::firstOrCreate([
            'session_id' => session()->getId()
        ]);
    }
}