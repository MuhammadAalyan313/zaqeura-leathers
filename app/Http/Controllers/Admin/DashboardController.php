<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\Payment;


class DashboardController extends Controller
{
    public function index()
    {
        $users = User::all();
        $user = auth()->user();

        $canViewOrders = $user->hasPermission('view_orders');
        $canViewProducts = $user->hasPermission('view_products');

        return view('admin.dashboard', [
            'users'=> $users,
            // 📦 Total Orders
            'totalOrders' => $canViewOrders
                ? Order::count()
                : 0,

            // 💰 REAL REVENUE (IMPORTANT FIX)
            'totalRevenue' => $canViewOrders
                ? Payment::where('status', 'paid')->sum('amount')
                : 0,

            // 👤 Users
            'totalUsers' => $user->hasRole('super_admin')
                ? User::count()
                : 0,

            // 📦 Products
            'totalProducts' => $canViewProducts
                ? Product::count()
                : 0,

            // 🧾 Recent Orders (with payment relation)
            'recentOrders' => $canViewOrders
                ? Order::with(['user', 'payments'])
                    ->latest()
                    ->take(5)
                    ->get()
                : collect(),

            // 💳 Paid Orders Count
            'paidOrders' => $canViewOrders
                ? Order::whereHas('payments', function ($q) {
                    $q->where('status', 'paid');
                })->count()
                : 0,

            // ⏳ Pending Payments
            'pendingPayments' => $canViewOrders
                ? Order::whereHas('payments', function ($q) {
                    $q->where('status', 'pending');
                })->count()
                : 0,
        ]);
    }
    public function userDelete(User $user){
        $user->delete();
        return redirect()->back()->with('success', 'User deleted successfully..!');
    }
}
