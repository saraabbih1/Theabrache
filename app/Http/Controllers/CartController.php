<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index() { return view('cart.index', ['cart' => session('cart', [])]); }

    public function store(Request $request, Product $product)
    {
        abort_unless($product->is_active && $product->stock > 0, 404);
        $quantity = min(max((int) $request->input('quantity', 1), 1), $product->stock);
        $cart = session('cart', []);
        $existing = $cart[$product->id]['quantity'] ?? 0;
        $cart[$product->id] = ['id' => $product->id, 'slug' => $product->slug, 'name' => $product->name, 'price' => (float) $product->price, 'image' => $product->image_url, 'quantity' => min($existing + $quantity, $product->stock), 'stock' => $product->stock];
        session(['cart' => $cart]);
        return back()->with('success', 'Product added to your cart.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:'.$product->stock]]);
        $cart = session('cart', []);
        if (isset($cart[$product->id])) { $cart[$product->id]['quantity'] = $data['quantity']; session(['cart' => $cart]); }
        return back()->with('success', 'Cart updated.');
    }

    public function destroy(Product $product)
    {
        $cart = session('cart', []); unset($cart[$product->id]); session(['cart' => $cart]);
        return back()->with('success', 'Product removed.');
    }
}
