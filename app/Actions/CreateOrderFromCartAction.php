<?php

namespace App\Actions;

use App\Models\Order;
use App\Models\Cart;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateOrderFromCartAction
{
    public function execute($user, $addressId)
    {
        $cart = Cart::where('user_id', $user->id)
            ->with('items.variant.product')
            ->firstOrFail();

        DB::beginTransaction();

        try {

            $order = Order::create([
                'order_number' => Str::uuid(),
                'user_id' => $user->id,
                'address_id' => $addressId,
                'status' => 'pending',
                'payment_status' => 'pending',
                'subtotal' => 0,
                'grand_total' => 0,
            ]);

            $subtotal = 0;

            foreach ($cart->items as $item) {

                $line = $item->price_snapshot * $item->quantity;

                $order->items()->create([
                    'variant_id' => $item->variant_id,
                    'product_name_snapshot' => $item->variant->product->name,
                    'sku_snapshot' => $item->variant->sku,
                    'price' => $item->price_snapshot,
                    'quantity' => $item->quantity,
                    'total' => $line,
                ]);

                $subtotal += $line;
            }

            $order->update([
                'subtotal' => $subtotal,
                'grand_total' => $subtotal,
            ]);

            // clear cart
            $cart->items()->delete();

            DB::commit();

            return $order;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}