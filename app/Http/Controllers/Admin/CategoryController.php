<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index() { return view('admin.categories.index', ['categories' => Category::withCount('products')->latest()->paginate(15)]); }
    public function create() { return view('admin.categories.form', ['category' => new Category]); }
    public function store(Request $request)
    {
        Category::create($this->validated($request));
        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }
    public function edit(Category $category) { return view('admin.categories.form', compact('category')); }
    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request, $category));
        return redirect()->route('admin.categories.index')->with('success', 'Category updated.');
    }
    public function destroy(Category $category)
    {
        if ($category->products()->exists()) return back()->withErrors(['category' => 'Move or delete this category’s products first.']);
        $category->delete(); return back()->with('success', 'Category deleted.');
    }
    private function validated(Request $request, ?Category $category = null): array
    {
        $data = $request->validate(['name' => ['required', 'max:100'], 'slug' => ['nullable', 'max:120', Rule::unique('categories')->ignore($category)], 'description' => ['nullable', 'max:1000'], 'image' => ['nullable', 'url', 'max:500'], 'is_active' => ['nullable', 'boolean']]);
        $data['slug'] = Str::slug($data['slug'] ?: $data['name']); $data['is_active'] = $request->boolean('is_active'); return $data;
    }
}
