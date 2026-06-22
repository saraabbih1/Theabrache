<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index() { return view('admin.customers.index', ['customers' => Customer::withCount('orders')->latest()->paginate(20)]); }
    public function show(Customer $customer) { return view('admin.customers.show', ['customer' => $customer->load(['orders' => fn ($q) => $q->latest()])]); }
    public function destroy(Customer $customer)
    {
        if ($customer->orders()->exists()) return back()->withErrors(['customer' => 'Customers with orders cannot be deleted.']);
        $customer->delete(); return redirect()->route('admin.customers.index')->with('success', 'Customer deleted.');
    }
}
