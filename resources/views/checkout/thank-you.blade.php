<x-layouts.checkout :title="$title" :step="4">

    <div class="container-shop py-14 sm:py-20">
        <div class="mx-auto max-w-lg text-center">
            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-emerald-50 animate-fade-up">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7" /></svg>
            </div>
            <h1 class="mt-6 font-display text-3xl font-medium text-zinc-900 sm:text-4xl">Thank you for your order!</h1>
            <p class="mt-3 text-sm leading-relaxed text-zinc-500">
                Your order has been placed successfully. We've sent a confirmation email with your order details and tracking information.
            </p>

            <div class="mt-8 inline-flex items-center gap-2 rounded-full border border-zinc-200 bg-zinc-50 px-5 py-2.5">
                <span class="text-xs text-zinc-500">Order Number</span>
                <span class="text-sm font-semibold text-zinc-900">#{{ $order->order_number }}</span>
            </div>
        </div>

        <div class="mx-auto mt-12 grid max-w-3xl grid-cols-1 gap-5 sm:grid-cols-3">
            <div class="rounded-2xl border border-zinc-200 p-5 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-6 w-6 text-zinc-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="15" rx="2" /><path stroke-linecap="round" d="M3 10h18M8 3v4M16 3v4" /></svg>
                <p class="mt-3 text-xs text-zinc-500">Order Date</p>
                <p class="text-sm font-semibold text-zinc-900">{{ $order->created_at->format('d M, Y') }}</p>
            </div>
            <div class="rounded-2xl border border-zinc-200 p-5 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-6 w-6 text-zinc-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7h11v9H3zM14 10h4l3 3v3h-7zM6.5 19.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3ZM17.5 19.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Z" /></svg>
                <p class="mt-3 text-xs text-zinc-500">Estimated Delivery</p>
                <p class="text-sm font-semibold text-zinc-900">{{ $order->created_at->addDays($order->shipping_method === 'express' ? 2 : 5)->format('d M, Y') }}</p>
            </div>
            <div class="rounded-2xl border border-zinc-200 p-5 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-6 w-6 text-zinc-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="4.5" y="10.5" width="15" height="9.5" rx="2" /><path stroke-linecap="round" d="M7.5 10.5V7a4.5 4.5 0 1 1 9 0v3.5" /></svg>
                <p class="mt-3 text-xs text-zinc-500">Payment</p>
                <p class="text-sm font-semibold text-zinc-900">৳{{ number_format($order->total) }} &middot; {{ strtoupper($order->payment_method) }}</p>
            </div>
        </div>

        <div class="mx-auto mt-10 max-w-3xl rounded-2xl border border-zinc-200 bg-white p-6">
            <h2 class="font-display text-xl font-medium text-zinc-900">Order Summary</h2>

            <ul class="mt-5 divide-y divide-zinc-200">
                @foreach($order->items as $item)
                    <li class="flex items-center gap-4 py-4 first:pt-0 last:pb-0">
                        <div class="relative h-16 w-14 shrink-0 overflow-hidden rounded-lg bg-zinc-100">
                            <img src="{{ $item->product_image }}" alt="{{ $item->product_name }}" class="h-full w-full object-cover" />
                            <span class="absolute -top-1.5 -right-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-zinc-900 text-[10px] font-semibold text-white">{{ $item->qty }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-zinc-900">{{ $item->product_name }}</p>
                            <p class="text-xs text-zinc-500">{{ $item->color }} &middot; {{ $item->size }}</p>
                        </div>
                        <span class="shrink-0 text-sm font-medium text-zinc-900">৳{{ number_format($item->price * $item->qty) }}</span>
                    </li>
                @endforeach
            </ul>

            <div class="mt-5 space-y-3 border-t border-zinc-200 pt-5 text-sm">
                <div class="flex justify-between text-zinc-600">
                    <span>Subtotal</span>
                    <span class="font-medium text-zinc-900">৳{{ number_format($order->subtotal) }}</span>
                </div>
                <div class="flex justify-between text-zinc-600">
                    <span>Shipping</span>
                    <span class="font-medium text-zinc-900">{{ $order->shipping_cost === 0 ? 'Free' : '৳'.number_format($order->shipping_cost) }}</span>
                </div>
            </div>
            <div class="mt-5 flex justify-between border-t border-zinc-200 pt-5">
                <span class="text-base font-semibold text-zinc-900">Total</span>
                <span class="font-display text-xl font-semibold text-zinc-900">৳{{ number_format($order->total) }}</span>
            </div>

            <div class="mt-5 border-t border-zinc-200 pt-5 text-sm text-zinc-600">
                <p class="font-medium text-zinc-900">Shipping to</p>
                <p class="mt-1">{{ $order->customer_name }} &middot; {{ $order->phone }}</p>
                <p>{{ $order->address }}, {{ $order->city }}, {{ $order->district }} {{ $order->postal_code }}</p>
            </div>
        </div>

        <div class="mt-10 flex flex-col items-center justify-center gap-3 sm:flex-row">
            <a href="{{ route('shop.index') }}" class="btn btn-primary">Continue Shopping</a>
            <a href="{{ route('home') }}" class="btn btn-outline">Back to Home</a>
        </div>
    </div>

</x-layouts.checkout>
