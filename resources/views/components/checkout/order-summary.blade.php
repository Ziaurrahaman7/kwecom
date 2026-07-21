@props(['cartItems', 'shippingLabel' => null, 'shippingCost' => null])

@php
    $subtotal = collect($cartItems)->sum(fn ($i) => $i['product']['price'] * $i['qty']);
    $shipping = $shippingCost ?? ($subtotal >= 3000 ? 0 : 120);
    $total = $subtotal + $shipping;
@endphp

<div class="rounded-2xl border border-zinc-200 bg-white p-6">
    <h2 class="font-display text-xl font-medium text-zinc-900">Order Summary</h2>

    <ul class="mt-5 space-y-4">
        @foreach($cartItems as $item)
            <li class="flex items-center gap-4">
                <div class="relative h-16 w-14 shrink-0 overflow-hidden rounded-lg bg-zinc-100">
                    <img src="{{ $item['product']['image'] }}" alt="{{ $item['product']['name'] }}" class="h-full w-full object-cover" />
                    <span class="absolute -top-1.5 -right-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-zinc-900 text-[10px] font-semibold text-white">{{ $item['qty'] }}</span>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium text-zinc-900">{{ $item['product']['name'] }}</p>
                    <p class="text-xs text-zinc-500">{{ $item['color'] }} &middot; {{ $item['size'] }}</p>
                </div>
                <span class="shrink-0 text-sm font-medium text-zinc-900">৳{{ number_format($item['product']['price'] * $item['qty']) }}</span>
            </li>
        @endforeach
    </ul>

    <div class="mt-6 flex gap-2 border-t border-zinc-200 pt-5">
        <input type="text" placeholder="Coupon code" class="input-field !py-2.5 text-sm" />
        <button type="button" class="btn btn-outline shrink-0 !py-2.5 text-sm">Apply</button>
    </div>

    <div class="mt-5 space-y-3 border-t border-zinc-200 pt-5 text-sm">
        <div class="flex justify-between text-zinc-600">
            <span>Subtotal</span>
            <span class="font-medium text-zinc-900">৳{{ number_format($subtotal) }}</span>
        </div>
        <div class="flex justify-between text-zinc-600">
            <span>Shipping{{ $shippingLabel ? " ($shippingLabel)" : '' }}</span>
            <span class="font-medium text-zinc-900">{{ $shipping === 0 ? 'Free' : '৳'.number_format($shipping) }}</span>
        </div>
    </div>

    <div class="mt-5 flex justify-between border-t border-zinc-200 pt-5">
        <span class="text-base font-semibold text-zinc-900">Total</span>
        <span class="font-display text-xl font-semibold text-zinc-900">৳{{ number_format($total) }}</span>
    </div>

    <div class="mt-5 flex items-center justify-center gap-1.5 text-xs text-zinc-500">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4.5" y="10.5" width="15" height="9.5" rx="2" /><path stroke-linecap="round" d="M7.5 10.5V7a4.5 4.5 0 1 1 9 0v3.5" /></svg>
        Secure checkout &middot; SSL encrypted
    </div>
</div>
