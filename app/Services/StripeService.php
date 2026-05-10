<?php 

namespace App\Services;

use Stripe\Checkout\Session;
use Stripe\Stripe;

class StripeService
{
    public function createSession($order)
    {
        \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

        $items = [];

        foreach ($order->items as $item) {
            $items[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $item->product_name_snapshot,
                    ],
                    'unit_amount' => $item->price * 100,
                ],
                'quantity' => $item->quantity,
            ];
        }

        return \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => $items,
            'mode' => 'payment',

            'success_url' => url('/checkout/success'),
            'cancel_url' => url('/checkout/cancel'),

            'client_reference_id' => $order->id,
        ]);
    }
}