<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin login — theabrache</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream">
    <main class="grid min-h-screen lg:grid-cols-2">
        <section class="hidden bg-ink p-12 text-white lg:flex lg:flex-col lg:justify-between">
            <a href="{{ route('home') }}" class="font-serif text-4xl">theabrache<span class="text-gold">.</span></a>
            <div><p class="text-xs uppercase tracking-[.25em] text-gold">Private administration</p><h1 class="mt-5 max-w-lg text-7xl leading-[.9]">Your collection,<br>in one place.</h1></div>
            <p class="text-xs text-stone-500">Products · Orders · Customers</p>
        </section>
        <section class="flex items-center justify-center p-6 sm:p-12">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="font-serif text-3xl lg:hidden">theabrache<span class="text-gold">.</span></a>
                <p class="mt-10 text-xs uppercase tracking-[.22em] text-gold lg:mt-0">Welcome back</p>
                <h2 class="mt-3 text-5xl">Admin login</h2>
                <p class="mt-3 text-sm text-stone-500">Sign in to manage your store.</p>
                @if($errors->any())<div class="mt-6 border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif
                <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8">@csrf
                    <div><label class="label">Email address</label><input class="input" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus></div>
                    <div class="mt-5"><label class="label">Password</label><input class="input" type="password" name="password" autocomplete="current-password" required></div>
                    <label class="mt-5 flex items-center gap-2 text-sm text-stone-600"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
                    <button class="btn-primary mt-7 w-full">Sign in</button>
                </form>
                <a href="{{ route('home') }}" class="mt-6 block text-center text-xs text-stone-500 underline">← Back to the store</a>
            </div>
        </section>
    </main>
</body>
</html>
