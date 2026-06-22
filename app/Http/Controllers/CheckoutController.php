<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function create()
    {
        abort_if(empty(session('cart', [])), 404);
        return view('checkout.create', ['cart' => session('cart')]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'], 'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'], 'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'], 'country' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'], 'payment_method' => ['required', 'in:cash_on_delivery,bank_transfer'],
        ]);
        $cart = session('cart', []);
        if (empty($cart)) return redirect()->route('cart.index');

        $order = DB::transaction(function () use ($data, $cart) {
            $products = Product::whereIn('id', array_keys($cart))->lockForUpdate()->get()->keyBy('id');
            $subtotal = 0;
            foreach ($cart as $item) {
                $product = $products->get($item['id']);
                if (! $product || ! $product->is_active || $product->stock < $item['quantity']) {
                    throw ValidationException::withMessages(['cart' => "{$item['name']} is no longer available in the requested quantity."]);
                }
                $subtotal += (float) $product->price * $item['quantity'];
            }
            $shipping = $subtotal >= 1000 ? 0 : 49;
            $customer = Customer::updateOrCreate(['email' => $data['email']], collect($data)->only(['name', 'phone', 'address', 'city', 'country'])->all());
            $order = Order::create(['order_number' => 'ABR-'.now()->format('ymd').'-'.strtoupper(Str::random(6)), 'customer_id' => $customer->id, 'subtotal' => $subtotal, 'shipping' => $shipping, 'total' => $subtotal + $shipping, 'status' => 'pending', 'payment_method' => $data['payment_method'], 'notes' => $data['notes'] ?? null]);
            foreach ($cart as $item) {
                $product = $products[$item['id']];
                $order->items()->create(['product_id' => $product->id, 'product_name' => $product->name, 'price' => $product->price, 'quantity' => $item['quantity'], 'total' => (float) $product->price * $item['quantity']]);
                $product->decrement('stock', $item['quantity']);
            }
            return $order;
        });
        session()->forget('cart');
        return redirect()->route('checkout.success', $order);
    }

    public function success(Order $order) { return view('checkout.success', compact('order')); }
}
