@extends('layouts.store')
@section('title', 'Shop')
@section('content')
<header class="bg-cream py-16 text-center"><p class="text-xs uppercase tracking-[.25em] text-gold">The collection</p><h1 class="mt-3 text-6xl">Jewelry with attitude</h1><p class="mx-auto mt-4 max-w-lg text-sm leading-7 text-stone-600">Chunky, playful and made to be noticed. Mix, layer and wear it your way.</p></header>
<section class="container-site py-12">
    <form method="GET" class="mb-10 grid gap-3 border-b border-stone-200 pb-8 md:grid-cols-[1fr_220px_180px_auto]">
        <input class="input" name="search" value="{{ request('search') }}" placeholder="Search the collection...">
        <select class="input" name="category"><option value="">All collections</option>@foreach($categories as $category)<option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>@endforeach</select>
        <select class="input" name="sort"><option value="">Newest first</option><option value="price_asc" @selected(request('sort') === 'price_asc')>Price: low to high</option><option value="price_desc" @selected(request('sort') === 'price_desc')>Price: high to low</option></select>
        <button class="btn-primary">Filter</button>
    </form>
    <div class="mb-6 text-xs uppercase tracking-widest text-stone-500">{{ $products->total() }} pieces</div><div class="grid grid-cols-2 gap-x-5 gap-y-12 lg:grid-cols-4">@forelse($products as $product)<x-product-card :product="$product" />@empty<p class="col-span-full py-20 text-center text-stone-500">No pieces match your search.</p>@endforelse</div><div class="mt-14">{{ $products->links() }}</div>
</section>
@endsection
