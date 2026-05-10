<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Order;

class OrderPolicy
{
    /**
     * View all orders (index page)
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('view_orders');
    }

    /**
     * View single order
     */
    public function view(User $user, Order $order): bool
    {
        return $user->hasPermission('view_orders');
    }

    /**
     * Update order status
     */
    public function update(User $user, Order $order): bool
    {
        return $user->hasPermission('update_orders');
    }

    /**
     * Update payment manually (admin override)
     */
    public function updatePayment(User $user, Order $order): bool
    {
        return $user->hasPermission('update_orders');
    }

    /**
     * Delete order (optional - usually false in production)
     */
    public function delete(User $user, Order $order): bool
    {
        return $user->hasRole(['super_admin']);
    }
}