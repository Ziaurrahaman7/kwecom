@props(['cartCount' => null])

@php
    $cartCount ??= \App\Support\Cart::count();
@endphp

<header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-zinc-200/80">
    {{-- Announcement bar --}}
    <div class="bg-zinc-900 text-zinc-100">
        <div class="container-shop flex items-center justify-center py-2.5 text-center text-xs tracking-wide">
            <span>Free shipping on all orders over ৳3,000 &middot; New Autumn collection is live</span>
        </div>
    </div>

    <div class="container-shop">
        <div class="flex h-20 items-center justify-between gap-6">
            {{-- Mobile menu button --}}
            <button type="button" x-data @click="$dispatch('toggle-mobile-nav')" class="-ml-2 flex h-10 w-10 items-center justify-center rounded-full text-zinc-700 hover:bg-zinc-100 lg:hidden" aria-label="Open menu">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" /></svg>
            </button>

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="font-display text-2xl font-semibold tracking-tight text-zinc-900">AURELIA</span>
            </a>

            {{-- Desktop nav --}}
            <nav class="hidden items-center gap-9 lg:flex">
                <a href="{{ route('home') }}" class="text-sm font-medium text-zinc-700 transition hover:text-zinc-900 {{ request()->routeIs('home') ? 'text-zinc-900' : '' }}">Home</a>
                <a href="{{ route('shop.index') }}" class="text-sm font-medium text-zinc-700 transition hover:text-zinc-900 {{ request()->routeIs('shop.*') ? 'text-zinc-900' : '' }}">Shop</a>
                <a href="{{ route('shop.index', ['category' => 'women']) }}" class="text-sm font-medium text-zinc-700 transition hover:text-zinc-900">Women</a>
                <a href="{{ route('shop.index', ['category' => 'men']) }}" class="text-sm font-medium text-zinc-700 transition hover:text-zinc-900">Men</a>
                <a href="{{ route('shop.index', ['category' => 'accessories']) }}" class="text-sm font-medium text-zinc-700 transition hover:text-zinc-900">Accessories</a>
                <a href="#" class="text-sm font-medium text-zinc-700 transition hover:text-zinc-900">Journal</a>
            </nav>

            {{-- Icons --}}
            <div class="flex items-center gap-1 sm:gap-2">
                <button type="button" class="hidden h-10 w-10 items-center justify-center rounded-full text-zinc-700 hover:bg-zinc-100 sm:flex" aria-label="Search">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7" /><path stroke-linecap="round" d="m21 21-4.3-4.3" /></svg>
                </button>
                <button type="button" class="hidden h-10 w-10 items-center justify-center rounded-full text-zinc-700 hover:bg-zinc-100 sm:flex" aria-label="Account">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="3.5" /><path stroke-linecap="round" d="M4.5 20c1.6-3.6 4.4-5.5 7.5-5.5s5.9 1.9 7.5 5.5" /></svg>
                </button>
                <button type="button" class="hidden h-10 w-10 items-center justify-center rounded-full text-zinc-700 hover:bg-zinc-100 sm:flex" aria-label="Wishlist">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25s-7.5-4.6-9.75-9.13C.83 7.7 2.3 4.5 5.6 4.06c1.94-.26 3.6.66 4.9 2.24 1.3-1.58 2.96-2.5 4.9-2.24 3.3.44 4.77 3.64 3.35 7.06C19.5 15.65 12 20.25 12 20.25Z" /></svg>
                </button>
                <a href="{{ route('cart') }}" class="relative flex h-10 w-10 items-center justify-center rounded-full text-zinc-700 hover:bg-zinc-100" aria-label="Cart">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6h2.1l.66 12.1a2 2 0 0 0 2 1.9h8.5a2 2 0 0 0 2-1.86L20 8H7.05" /><path stroke-linecap="round" d="M9 10.5V7a3 3 0 1 1 6 0v3.5" /></svg>
                    @if($cartCount > 0)
                        <span class="absolute -top-0.5 -right-0.5 flex h-4.5 w-4.5 items-center justify-center rounded-full bg-amber-700 text-[10px] font-semibold text-white">{{ $cartCount }}</span>
                    @endif
                </a>
            </div>
        </div>
    </div>
</header>

{{-- Mobile nav drawer (kept outside <header> so its fixed positioning isn't
     confined by the header's backdrop-blur, which creates a containing block
     for fixed-position descendants) --}}
<div x-data="{ open: false }" @toggle-mobile-nav.window="open = true">
    <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-50 bg-zinc-900/50 lg:hidden" @click="open = false"></div>
    <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="fixed inset-y-0 left-0 z-50 w-72 bg-white p-6 shadow-xl lg:hidden">
        <div class="mb-8 flex items-center justify-between">
            <span class="font-display text-xl font-semibold text-zinc-900">AURELIA</span>
            <button @click="open = false" class="flex h-8 w-8 items-center justify-center rounded-full hover:bg-zinc-100" aria-label="Close menu">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18" /></svg>
            </button>
        </div>
        <nav class="flex flex-col gap-1">
            <a href="{{ route('home') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-zinc-800 hover:bg-zinc-100">Home</a>
            <a href="{{ route('shop.index') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-zinc-800 hover:bg-zinc-100">Shop</a>
            <a href="{{ route('shop.index', ['category' => 'women']) }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-zinc-800 hover:bg-zinc-100">Women</a>
            <a href="{{ route('shop.index', ['category' => 'men']) }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-zinc-800 hover:bg-zinc-100">Men</a>
            <a href="{{ route('shop.index', ['category' => 'accessories']) }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-zinc-800 hover:bg-zinc-100">Accessories</a>
            <a href="#" class="rounded-lg px-3 py-2.5 text-sm font-medium text-zinc-800 hover:bg-zinc-100">Journal</a>
        </nav>
    </div>
</div>
