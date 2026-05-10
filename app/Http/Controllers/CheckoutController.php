<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Actions\CreateOrderFromCartAction;
use App\Services\StripeService;
use App\Models\Payment;
use App\Models\Address;
use App\Models\Cart;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = $this->getCart();

        if (!$cart || $cart->items()->count() === 0) {
            return redirect('/cart')->with('error', 'Cart is empty');
        }

        $cart->load('items.variant.product');

        $total = $cart->items->sum(fn($item) =>
            $item->price_snapshot * $item->quantity
        );

        $addresses = auth()->user()->addresses;
        return view('web.pages.checkout', compact('cart', 'total', 'addresses'));
    }
public function process(Request $request)
{
    $request->validate([
        'address_id' => 'required|integer'
    ]);

    // 🔥 STRICT OWNERSHIP CHECK
    $address = Address::where('id', $request->address_id)
        ->where('user_id', auth()->id())
        ->first();

    if (!$address) {
        return redirect()->back()->withErrors([
            'address_id' => 'Invalid address selected'
        ]);
    }

    $order = app(CreateOrderFromCartAction::class)
        ->execute(auth()->user(), $address->id);

    $session = app(StripeService::class)
        ->createSession($order);

    Payment::create([
        'order_id' => $order->id,
        'method' => 'card',
        'provider' => 'stripe',
        'transaction_id' => $session->id,
        'amount' => $order->grand_total,
        'status' => 'pending',
    ]);

    return redirect($session->url);
}
    public function success()
    {
        return view('web.pages.payment-success');
    }

    /**
     * PRIVATE: SAME AS CART CONTROLLER
     */
    private function getCart()
    {
        if (auth()->check()) {
            return Cart::firstOrCreate([
                'user_id' => auth()->id()
            ]);
        }

        return Cart::firstOrCreate([
            'session_id' => session()->getId()
        ]);
    }
}