<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Theabrache — timeless handmade jewelry, made with intention.">
    <title>@yield('title', 'Handmade Jewelry') — theabrache</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="bg-ink px-4 py-2 text-center text-[10px] uppercase tracking-[.22em] text-white">Complimentary delivery on orders over 1,000 MAD</div>
    <header class="sticky top-0 z-40 border-b border-stone-200/70 bg-[#fdfcf9]/95 backdrop-blur">
        <div class="container-site flex h-20 items-center justify-between">
            <a href="{{ route('home') }}" class="font-serif text-3xl font-semibold tracking-tight">theabrache<span class="text-gold">.</span></a>
            <nav class="hidden items-center gap-8 text-xs uppercase tracking-[.16em] md:flex">
                <a class="hover:text-gold" href="{{ route('products.index') }}">Shop</a><a class="hover:text-gold" href="{{ route('about') }}">Our Story</a><a class="hover:text-gold" href="{{ route('contact') }}">Contact</a>
            </nav>
            <div class="flex items-center gap-4">
                <a href="{{ route('products.index') }}" aria-label="Search" class="text-lg">⌕</a>
                <a href="{{ route('cart.index') }}" class="relative text-xs uppercase tracking-widest">Bag <span class="ml-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-ink px-1 text-[10px] text-white">{{ collect(session('cart', []))->sum('quantity') }}</span></a>
            </div>
        </div>
    </header>
    @if(session('success'))<div class="container-site mt-5"><div class="border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div></div>@endif
    @if($errors->any())<div class="container-site mt-5"><div class="border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div></div>@endif
    <main>@yield('content')</main>
    <footer class="mt-24 bg-ink text-stone-300">
        <div class="container-site grid gap-12 py-16 md:grid-cols-4">
            <div class="md:col-span-2"><div class="font-serif text-3xl text-white">theabrache<span class="text-gold">.</span></div><p class="mt-4 max-w-sm text-sm leading-7 text-stone-400">Small-batch jewelry shaped by hand, created to become part of your everyday ritual.</p></div>
            <div><h3 class="font-sans text-xs uppercase tracking-[.2em] text-white">Explore</h3><div class="mt-5 grid gap-3 text-sm"><a href="{{ route('products.index') }}">Shop all</a><a href="{{ route('about') }}">Our story</a><a href="{{ route('contact') }}">Contact</a></div></div>
            <div><h3 class="font-sans text-xs uppercase tracking-[.2em] text-white">Visit</h3><p class="mt-5 text-sm leading-7">Marrakech, Morocco<br>hello@theabrache.com<br>+212 600 000 000</p></div>
        </div><div class="border-t border-white/10 py-5 text-center text-[10px] uppercase tracking-widest text-stone-500">© {{ date('Y') }} theabrache. Handmade with care.</div>
    </footer>
</body>
</html>
