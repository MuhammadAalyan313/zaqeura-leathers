<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    // 📦 LIST (ALL ORDERS)
    public function index()
    {
        $orders = Order::with([
                'user',
                'payments'
            ])
            ->latest()
            ->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    // 🔍 SINGLE ORDER DETAIL
    public function show(Order $order)
    {
        $order->load([
            'user',
            'items',
            'payments',
            'address'
        ]);

        return view('admin.orders.show', compact('order'));
    }

    // ✏️ STATUS UPDATE (shipping etc.)
    public function update(Order $order)
    {
        $order->update([
            'status' => request('status')
        ]);

        return back()->with('success', 'Order updated successfully');
    }
}
