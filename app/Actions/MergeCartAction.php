<?php

namespace App\Actions;

use App\Models\Cart;

class MergeCartAction
{
    public function execute($user)
    {
        $sessionCart = Cart::where('session_id', session()->getId())->first();

        if (!$sessionCart) return;

        $userCart = Cart::firstOrCreate(['user_id' => $user->id]);

        foreach ($sessionCart->items as $item) {

            $existing = $userCart->items()
                ->where('variant_id', $item->variant_id)
                ->first();

            if ($existing) {
                $existing->increment('quantity', $item->quantity);
            } else {
                $item->update(['cart_id' => $userCart->id]);
            }
        }

        $sessionCart->delete();
    }
}
