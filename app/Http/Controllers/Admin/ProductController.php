<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.$request->search.'%'))->latest()->paginate(15)->withQueryString();
        return view('admin.products.index', compact('products'));
    }
    public function create() { return view('admin.products.form', ['product' => new Product, 'categories' => Category::orderBy('name')->get()]); }
    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('image')) $data['image'] = $request->file('image')->store('products', 'public');
        Product::create($data);
        return redirect()->route('admin.products.index')->with('success', 'Product created.');
    }
    public function edit(Product $product) { return view('admin.products.form', ['product' => $product, 'categories' => Category::orderBy('name')->get()]); }
    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request, $product);
        if ($request->hasFile('image')) {
            $oldImage = $product->getRawOriginal('image');
            if ($oldImage && ! Str::startsWith($oldImage, ['http://', 'https://'])) Storage::disk('public')->delete($oldImage);
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        $product->update($data);
        return redirect()->route('admin.products.index')->with('success', 'Product updated.');
    }
    public function destroy(Product $product)
    {
        $image = $product->getRawOriginal('image');
        if ($image && ! Str::startsWith($image, ['http://', 'https://'])) Storage::disk('public')->delete($image);
        $product->delete();
        return back()->with('success', 'Product deleted.');
    }
    private function validated(Request $request, ?Product $product = null): array
    {
        $data = $request->validate(['category_id' => ['required', 'exists:categories,id'], 'name' => ['required', 'max:150'], 'slug' => ['nullable', 'max:170', Rule::unique('products')->ignore($product)], 'description' => ['nullable', 'max:3000'], 'price' => ['required', 'numeric', 'min:0'], 'stock' => ['required', 'integer', 'min:0'], 'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:5120'], 'is_featured' => ['nullable', 'boolean'], 'is_active' => ['nullable', 'boolean']]);
        $data['slug'] = Str::slug($data['slug'] ?: $data['name']); $data['is_featured'] = $request->boolean('is_featured'); $data['is_active'] = $request->boolean('is_active'); return $data;
    }
}
