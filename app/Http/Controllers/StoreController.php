<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function home()
    {
        return view('home', [
            'featuredProducts' => Product::with('category')->where('is_active', true)->where('is_featured', true)->latest()->take(8)->get(),
            'categories' => Category::where('is_active', true)
                ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
                ->orderByRaw("CASE slug WHEN 'bracelets' THEN 1 WHEN 'earrings' THEN 2 WHEN 'necklaces' THEN 3 WHEN 'rings' THEN 4 ELSE 5 END")
                ->take(4)->get(),
        ]);
    }

    public function products(Request $request)
    {
        $products = Product::with('category')->where('is_active', true)
            ->when($request->filled('search'), fn ($q) => $q->where(fn ($q) => $q->where('name', 'like', '%'.$request->search.'%')->orWhere('description', 'like', '%'.$request->search.'%')))
            ->when($request->filled('category'), fn ($q) => $q->whereHas('category', fn ($q) => $q->where('slug', $request->category)))
            ->when($request->sort === 'price_asc', fn ($q) => $q->orderBy('price'))
            ->when($request->sort === 'price_desc', fn ($q) => $q->orderByDesc('price'))
            ->when(! in_array($request->sort, ['price_asc', 'price_desc']), fn ($q) => $q->latest())
            ->paginate(12)->withQueryString();

        return view('products.index', ['products' => $products, 'categories' => Category::where('is_active', true)->get()]);
    }

    public function product(Product $product)
    {
        abort_unless($product->is_active, 404);
        $related = Product::where('category_id', $product->category_id)->where('id', '!=', $product->id)->where('is_active', true)->take(4)->get();
        return view('products.show', compact('product', 'related'));
    }

    public function category(Category $category)
    {
        abort_unless($category->is_active, 404);
        $products = $category->products()->where('is_active', true)->latest()->paginate(12);
        return view('categories.show', compact('category', 'products'));
    }
}
