<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Payment;
use Stripe\Stripe;

class StripeWebhookController extends Controller
{
    public function __invoke(Request $request)
    {
        $event = \Stripe\Webhook::constructEvent(
            $request->getContent(),
            $request->header('Stripe-Signature'),
            config('services.stripe.webhook_secret')
        );

        if ($event->type === 'checkout.session.completed') {

            $session = $event->data->object;

            DB::transaction(function () use ($session) {

                $payment = Payment::where('transaction_id', $session->id)->first();

                if ($payment->status === 'paid') return;

                $order = $payment->order;

                $payment->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                    'json_response_payload' => json_encode($session),
                ]);

                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'confirmed',
                ]);
            });
        }

        return response()->json(['ok']);
    }
}