@php
    $subtotal = collect($cartItems)->sum(fn ($i) => $i['product']['price'] * $i['qty']);
    $shipping = $subtotal >= 3000 ? 0 : 120;
    $total = $subtotal + $shipping;
@endphp

<x-layouts.shop :title="$title">

    <section class="border-b border-zinc-200 bg-zinc-50">
        <div class="container-shop py-10">
            <nav class="flex items-center gap-1.5 text-xs text-zinc-500">
                <a href="{{ route('home') }}" class="hover:text-zinc-900">Home</a>
                <span>/</span>
                <span class="text-zinc-900">Cart</span>
            </nav>
            <h1 class="mt-3 font-display text-3xl font-medium text-zinc-900 sm:text-4xl">Your Cart</h1>
        </div>
    </section>

    <div class="container-shop py-10">
        @if(count($cartItems))
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-[1fr_380px]">

                {{-- Cart items --}}
                <div>
                    <div class="hidden grid-cols-[2fr_auto_auto_auto] gap-6 border-b border-zinc-200 pb-4 text-xs font-medium tracking-wide text-zinc-500 uppercase sm:grid">
                        <span>Product</span>
                        <span class="w-32 text-center">Quantity</span>
                        <span class="w-24 text-right">Total</span>
                        <span class="w-8"></span>
                    </div>

                    <ul class="divide-y divide-zinc-200">
                        @foreach($cartItems as $item)
                            <li class="grid grid-cols-[1fr_auto] items-center gap-5 py-6 sm:grid-cols-[2fr_auto_auto_auto]">
                                <form action="{{ route('cart.update') }}" method="POST" x-data="{ qty: {{ $item['qty'] }} }" class="contents">
                                    @csrf
                                    <input type="hidden" name="key" value="{{ $item['key'] }}" />
                                    <input type="hidden" name="qty" :value="qty" />

                                    <div class="flex items-center gap-4">
                                        <a href="{{ route('shop.show', $item['product']['slug']) }}" class="h-24 w-20 shrink-0 overflow-hidden rounded-xl bg-zinc-100">
                                            <img src="{{ $item['product']['image'] }}" alt="{{ $item['product']['name'] }}" class="h-full w-full object-cover" />
                                        </a>
                                        <div>
                                            <a href="{{ route('shop.show', $item['product']['slug']) }}" class="text-sm font-medium text-zinc-900 hover:underline">{{ $item['product']['name'] }}</a>
                                            <p class="mt-1 text-xs text-zinc-500">Color: {{ $item['color'] }} &middot; Size: {{ $item['size'] }}</p>
                                            <p class="mt-1 text-sm font-medium text-zinc-900 sm:hidden">৳{{ number_format($item['product']['price']) }}</p>
                                            <button type="submit" formaction="{{ route('cart.remove') }}" class="mt-2 text-xs font-medium text-rose-600 hover:underline sm:hidden">Remove</button>
                                        </div>
                                    </div>

                                    <div class="row-start-2 flex h-11 w-32 items-center justify-self-start rounded-full border border-zinc-300 sm:row-start-auto sm:justify-self-center">
                                        <button type="button" @click="qty = Math.max(1, qty - 1); $nextTick(() => $el.closest('form').requestSubmit())" class="flex h-full w-10 items-center justify-center text-zinc-600 hover:text-zinc-900">&minus;</button>
                                        <span class="w-6 text-center text-sm font-medium" x-text="qty"></span>
                                        <button type="button" @click="qty++; $nextTick(() => $el.closest('form').requestSubmit())" class="flex h-full w-10 items-center justify-center text-zinc-600 hover:text-zinc-900">+</button>
                                    </div>

                                    <span class="hidden w-24 text-right text-sm font-semibold text-zinc-900 sm:block">৳{{ number_format($item['product']['price'] * $item['qty']) }}</span>

                                    <button type="submit" formaction="{{ route('cart.remove') }}" class="hidden h-8 w-8 items-center justify-center rounded-full text-zinc-400 hover:bg-zinc-100 hover:text-rose-600 sm:flex" aria-label="Remove item">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M6 6h12M9.5 6V4.5a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1V6M7 6l.7 12.4a2 2 0 0 0 2 1.9h4.6a2 2 0 0 0 2-1.9L17 6" /></svg>
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-8 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                        <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-zinc-700 hover:text-zinc-900">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" /></svg>
                            Continue Shopping
                        </a>
                        <div class="flex w-full gap-2 sm:w-auto">
                            <input type="text" placeholder="Coupon code" class="input-field !py-2.5" />
                            <button type="button" class="btn btn-outline shrink-0 !py-2.5">Apply</button>
                        </div>
                    </div>
                </div>

                {{-- Order summary --}}
                <div class="h-fit rounded-2xl border border-zinc-200 bg-zinc-50 p-6">
                    <h2 class="font-display text-xl font-medium text-zinc-900">Order Summary</h2>
                    <div class="mt-5 space-y-3 text-sm">
                        <div class="flex justify-between text-zinc-600">
                            <span>Subtotal</span>
                            <span class="font-medium text-zinc-900">৳{{ number_format($subtotal) }}</span>
                        </div>
                        <div class="flex justify-between text-zinc-600">
                            <span>Shipping</span>
                            <span class="font-medium text-zinc-900">{{ $shipping === 0 ? 'Free' : '৳'.number_format($shipping) }}</span>
                        </div>
                        <div class="flex justify-between text-zinc-600">
                            <span>Estimated Tax</span>
                            <span class="font-medium text-zinc-900">Calculated at checkout</span>
                        </div>
                    </div>
                    <div class="mt-5 flex justify-between border-t border-zinc-200 pt-5">
                        <span class="text-base font-semibold text-zinc-900">Total</span>
                        <span class="font-display text-xl font-semibold text-zinc-900">৳{{ number_format($total) }}</span>
                    </div>
                    <a href="{{ route('checkout.shipping') }}" class="btn btn-primary mt-6 w-full">
                        Proceed to Checkout
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m0 0-6-6m6 6-6 6" /></svg>
                    </a>
                    <div class="mt-5 flex items-center justify-center gap-1.5 text-xs text-zinc-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4.5" y="10.5" width="15" height="9.5" rx="2" /><path stroke-linecap="round" d="M7.5 10.5V7a4.5 4.5 0 1 1 9 0v3.5" /></svg>
                        Secure checkout &middot; SSL encrypted
                    </div>
                </div>
            </div>
        @else
            {{-- Empty cart state --}}
            <div class="flex flex-col items-center justify-center py-24 text-center">
                <div class="flex h-20 w-20 items-center justify-center rounded-full bg-zinc-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-zinc-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6h2.1l.66 12.1a2 2 0 0 0 2 1.9h8.5a2 2 0 0 0 2-1.86L20 8H7.05" /><path stroke-linecap="round" d="M9 10.5V7a3 3 0 1 1 6 0v3.5" /></svg>
                </div>
                <h2 class="mt-6 font-display text-2xl font-medium text-zinc-900">Your cart is empty</h2>
                <p class="mt-2 max-w-sm text-sm text-zinc-500">Looks like you haven't added anything yet. Explore our collection and find something you love.</p>
                <a href="{{ route('shop.index') }}" class="btn btn-primary mt-8">Start Shopping</a>
            </div>
        @endif
    </div>

</x-layouts.shop>
