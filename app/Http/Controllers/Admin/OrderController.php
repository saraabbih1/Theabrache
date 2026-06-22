<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('customer')->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))->latest()->paginate(20)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }
    public function show(Order $order) { return view('admin.orders.show', ['order' => $order->load('customer', 'items')]); }
    public function update(Request $request, Order $order)
    {
        $data = $request->validate(['status' => ['required', Rule::in(Order::STATUSES)]]); $order->update($data);
        return back()->with('success', 'Order status updated.');
    }
}
