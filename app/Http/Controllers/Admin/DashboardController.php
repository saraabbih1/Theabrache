<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'productCount' => Product::count(), 'orderCount' => Order::count(), 'customerCount' => Customer::count(),
            'revenue' => Order::whereNotIn('status', ['cancelled'])->sum('total'),
            'recentOrders' => Order::with('customer')->latest()->take(8)->get(),
        ]);
    }
}
