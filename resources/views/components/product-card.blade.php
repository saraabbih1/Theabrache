@props(['product'])
<article class="group">
    <a href="{{ route('products.show', $product) }}" class="relative block aspect-[4/5] overflow-hidden bg-cream">
        @if($product->image_url)<img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">@else<div class="flex h-full items-center justify-center text-5xl text-gold/50">✦</div>@endif
        @if($product->is_featured)<span class="absolute left-3 top-3 bg-white px-3 py-1 text-[9px] uppercase tracking-widest">Signature</span>@endif
    </a>
    <div class="pt-4"><p class="text-[10px] uppercase tracking-[.18em] text-stone-500">{{ $product->category?->name }}</p><div class="mt-1 flex items-start justify-between gap-3"><h3 class="text-xl"><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3><span class="whitespace-nowrap text-sm">{{ number_format($product->price, 2) }} MAD</span></div></div>
</article>
