<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Address;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
 
    /**
     * DASHBOARD INDEX
     */
    public function index()
    {
        $user = auth()->user();

        // Total orders
        $totalOrders = Order::where('user_id', $user->id)->count();

        // Total spent
        $totalSpent = Order::where('user_id', $user->id)
            ->where('payment_status', 'paid')
            ->sum('grand_total');

        // Pending orders (not yet paid or processing)
        $pendingOrders = Order::where('user_id', $user->id)
            ->whereIn('payment_status', ['pending', 'processing'])
            ->count();

        // Completed orders (delivered)
        $completedOrders = Order::where('user_id', $user->id)
            ->where('status', 'delivered')
            ->count();

        // Recent orders (last 5)
        $recentOrders = Order::with(['items.variant.product', 'address'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        // All orders paginated (for orders page)
        $orders = Order::with(['items.variant.product', 'address'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        // Orders by status breakdown
        $ordersByStatus = Order::where('user_id', $user->id)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status')
            ->toArray();

        // Orders by payment status breakdown
        $ordersByPayment = Order::where('user_id', $user->id)
            ->selectRaw('payment_status, COUNT(*) as count')
            ->groupBy('payment_status')
            ->get()
            ->pluck('count', 'payment_status')
            ->toArray();

        // Monthly spending (last 6 months)
        $monthlySpendings = Order::where('user_id', $user->id)
            ->where('payment_status', 'paid')
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(grand_total) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month');

        // Addresses
        $addresses = Address::where('user_id', $user->id)
            ->orderBy('is_default', 'desc')
            ->get();

        return view('user.dashboard', compact(
            'totalOrders',
            'totalSpent',
            'pendingOrders',
            'completedOrders',
            'recentOrders',
            'orders',
            'ordersByStatus',
            'ordersByPayment',
            'monthlySpendings',
            'addresses',
            'user'
        ));
    }

    /**
     * ORDER DETAIL
     */
    public function orderDetail($orderId)
    {
        $user = auth()->user();

        $order = Order::with(['items.variant.product', 'address', 'payment'])
            ->where('id', $orderId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return view('web.order-detail', compact('order'));
    }

    /**
     * MANAGE ADDRESSES
     */
    public function addresses()
    {
        $user = auth()->user();

        $addresses = Address::where('user_id', $user->id)
            ->orderBy('is_default', 'desc')
            ->paginate(10);

        return view('web.addresses', compact('addresses'));
    }

    /**
     * ADD ADDRESS
     */
    public function addAddress(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'is_default' => 'nullable|boolean',
        ]);

        $validated['user_id'] = auth()->id();

        // If marking as default, unset other defaults
        if ($validated['is_default'] ?? false) {
            Address::where('user_id', auth()->id())->update(['is_default' => false]);
        }

        Address::create($validated);

        return redirect()->back()->with('success', 'Address added successfully!');
    }

    /**
     * UPDATE ADDRESS
     */
    public function updateAddress(Request $request, $addressId)
    {
        $user = auth()->user();

        $address = Address::where('id', $addressId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'is_default' => 'nullable|boolean',
        ]);

        // If marking as default, unset other defaults
        if ($validated['is_default'] ?? false) {
            Address::where('user_id', $user->id)
                ->where('id', '!=', $addressId)
                ->update(['is_default' => false]);
        }

        $address->update($validated);

        return redirect()->back()->with('success', 'Address updated successfully!');
    }

    /**
     * DELETE ADDRESS
     */
    public function deleteAddress($addressId)
    {
        $user = auth()->user();

        $address = Address::where('id', $addressId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $address->delete();

        return redirect()->back()->with('success', 'Address deleted successfully!');
    }

    /**
     * EDIT PROFILE
     */
    public function editProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update($validated);

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    /**
     * CHANGE PASSWORD
     */
    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        auth()->user()->update([
            'password' => bcrypt($validated['password']),
        ]);

        return redirect()->back()->with('success', 'Password changed successfully!');
    }

    /**
     * WISHLIST
     */
    public function wishlist()
    {
        $user = auth()->user();

        // You'll need to create a Wishlist model if you don't have one
        // For now, returning empty for demo

        return view('web.wishlist');
    }
}