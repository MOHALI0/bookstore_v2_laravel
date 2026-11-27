<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;

/**
 * ====================================================================
 * 315 COMP - Web Programming | Mini Project 2: Online Bookstore
 * College of Engineering & Computer Science - Jazan University
 * ====================================================================
 * Controller: ManagerController
 * Provides Manager-only administrative reports:
 *   - users()  : View registered/seeded users & roles
 *   - orders() : View all customer orders, items, and total sales revenue
 * ====================================================================
 */
class ManagerController extends Controller
{
    /**
     * Display all registered system users (Managers and Customers).
     */
    public function users()
    {
        $users = User::orderBy('id', 'asc')->get();
        $managerCount = $users->where('role', 'manager')->count();
        $customerCount = $users->where('role', '!=', 'manager')->count();

        return view('manager.users', [
            'users' => $users,
            'managerCount' => $managerCount,
            'customerCount' => $customerCount,
        ]);
    }

    /**
     * Display all customer orders with itemized breakdown and total revenue.
     */
    public function orders()
    {
        $orders = Order::with(['user', 'items'])
            ->orderByDesc('id')
            ->get();

        $totalRevenue = $orders->sum(fn (Order $order) => (float) $order->total_amount);

        return view('manager.orders', [
            'orders' => $orders,
            'totalRevenue' => $totalRevenue,
        ]);
    }
}
