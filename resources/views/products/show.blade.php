@extends('layouts.store')
@section('title', $product->name)
@section('content')
<section class="container-site grid gap-12 py-12 md:grid-cols-2 lg:gap-20">
    <div class="aspect-[4/5] bg-cream">@if($product->image_url)<img class="h-full w-full object-cover" src="{{ $product->image_url }}" alt="{{ $product->name }}">@else<div class="flex h-full items-center justify-center text-8xl text-gold/40">✦</div>@endif</div>
    <div class="py-4 md:sticky md:top-28 md:self-start"><a href="{{ route('categories.show', $product->category) }}" class="text-xs uppercase tracking-[.22em] text-gold">{{ $product->category->name }}</a><h1 class="mt-4 text-6xl leading-none">{{ $product->name }}</h1><p class="mt-5 text-xl">{{ number_format($product->price, 2) }} MAD</p><div class="my-8 h-px bg-stone-200"></div><p class="text-sm leading-8 text-stone-600">{{ $product->description ?: 'A timeless piece, shaped and finished by hand in our studio.' }}</p>
        <form action="{{ route('cart.store', $product) }}" method="POST" class="mt-9 flex gap-3">@csrf<select name="quantity" class="input w-24">@for($i=1;$i<=min($product->stock, 10);$i++)<option>{{ $i }}</option>@endfor</select><button class="btn-primary flex-1" @disabled($product->stock < 1)>{{ $product->stock ? 'Add to bag' : 'Sold out' }}</button></form>
        <div class="mt-9 grid gap-4 border-t border-stone-200 pt-7 text-xs text-stone-600"><p>✦ Handmade in small batches</p><p>♢ Carefully packaged and ready to gift</p><p>↟ Delivery throughout Morocco</p></div>
    </div>
</section>
@if($related->isNotEmpty())<section class="container-site py-16"><h2 class="mb-9 text-4xl">You may also love</h2><div class="grid grid-cols-2 gap-5 lg:grid-cols-4">@foreach($related as $item)<x-product-card :product="$item" />@endforeach</div></section>@endif
@endsection
