@extends('layouts.store')
@section('title', $category->name)
@section('content')
<header class="bg-cream py-16 text-center"><p class="text-xs uppercase tracking-[.25em] text-gold">Collection</p><h1 class="mt-3 text-6xl">{{ $category->name }}</h1>@if($category->description)<p class="mx-auto mt-4 max-w-xl text-sm leading-7 text-stone-600">{{ $category->description }}</p>@endif</header>
<section class="container-site py-14"><div class="grid grid-cols-2 gap-x-5 gap-y-12 lg:grid-cols-4">@forelse($products as $product)<x-product-card :product="$product" />@empty<p class="col-span-full py-20 text-center text-stone-500">This collection is being prepared.</p>@endforelse</div><div class="mt-14">{{ $products->links() }}</div></section>
@endsection
