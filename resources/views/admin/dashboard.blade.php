@php
    $statusStyles = [
        'pending' => 'bg-amber-50 text-amber-700',
        'processing' => 'bg-blue-50 text-blue-700',
        'shipped' => 'bg-indigo-50 text-indigo-700',
        'delivered' => 'bg-emerald-50 text-emerald-700',
        'cancelled' => 'bg-rose-50 text-rose-700',
    ];
@endphp

<x-layouts.admin title="Dashboard">

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-zinc-200 bg-white p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-zinc-500">Total Revenue</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M12 3v18M17 7.5c0-1.7-2.2-3-5-3s-5 1.3-5 3 2.2 3 5 3 5 1.3 5 3-2.2 3-5 3-5-1.3-5-3" /></svg>
                </span>
            </div>
            <p class="mt-4 font-display text-2xl font-semibold text-zinc-900">৳{{ number_format($stats['revenue']) }}</p>
        </div>
        <div class="rounded-2xl border border-zinc-200 bg-white p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-zinc-500">Orders</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-amber-50 text-amber-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6h2.1l.66 12.1a2 2 0 0 0 2 1.9h8.5a2 2 0 0 0 2-1.86L20 8H7.05" /><path stroke-linecap="round" d="M9 10.5V7a3 3 0 1 1 6 0v3.5" /></svg>
                </span>
            </div>
            <p class="mt-4 font-display text-2xl font-semibold text-zinc-900">{{ $stats['orders'] }}</p>
            <p class="mt-1 text-xs text-zinc-500">{{ $stats['pendingOrders'] }} pending</p>
        </div>
        <div class="rounded-2xl border border-zinc-200 bg-white p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-zinc-500">Products</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-50 text-indigo-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.5 8 12 4l8.5 4-8.5 4-8.5-4Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M3.5 8v8L12 20l8.5-4V8" /></svg>
                </span>
            </div>
            <p class="mt-4 font-display text-2xl font-semibold text-zinc-900">{{ $stats['products'] }}</p>
            <p class="mt-1 text-xs text-zinc-500">{{ $stats['lowStock'] }} low on stock</p>
        </div>
        <div class="rounded-2xl border border-zinc-200 bg-white p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-zinc-500">Categories</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-rose-50 text-rose-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11.5 4h6a2 2 0 0 1 2 2v6a2 2 0 0 1-.6 1.4l-8 8a2 2 0 0 1-2.8 0l-6-6a2 2 0 0 1 0-2.8l8-8A2 2 0 0 1 11.5 4Z" /></svg>
                </span>
            </div>
            <p class="mt-4 font-display text-2xl font-semibold text-zinc-900">{{ $stats['categories'] }}</p>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Recent orders --}}
        <div class="rounded-2xl border border-zinc-200 bg-white lg:col-span-2">
            <div class="flex items-center justify-between border-b border-zinc-200 p-6">
                <h2 class="text-base font-semibold text-zinc-900">Recent Orders</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium text-zinc-600 hover:text-zinc-900">View all &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="text-xs font-medium tracking-wide text-zinc-400 uppercase">
                            <th class="px-6 py-3">Order</th>
                            <th class="px-6 py-3">Customer</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @forelse($recentOrders as $order)
                            <tr class="hover:bg-zinc-50">
                                <td class="px-6 py-3.5">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="font-medium text-zinc-900 hover:underline">#{{ $order->order_number }}</a>
                                    <p class="text-xs text-zinc-400">{{ $order->created_at->format('d M, Y') }}</p>
                                </td>
                                <td class="px-6 py-3.5 text-zinc-600">{{ $order->customer_name }}</td>
                                <td class="px-6 py-3.5">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-medium capitalize {{ $statusStyles[$order->status] }}">{{ $order->status }}</span>
                                </td>
                                <td class="px-6 py-3.5 text-right font-medium text-zinc-900">৳{{ number_format($order->total) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-8 text-center text-zinc-400">No orders yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Low stock --}}
        <div class="rounded-2xl border border-zinc-200 bg-white">
            <div class="border-b border-zinc-200 p-6">
                <h2 class="text-base font-semibold text-zinc-900">Low Stock</h2>
            </div>
            <ul class="divide-y divide-zinc-100">
                @forelse($lowStockProducts as $product)
                    <li class="flex items-center gap-3 px-6 py-3.5">
                        <img src="{{ $product->image_url }}" alt="" class="h-11 w-9 shrink-0 rounded-lg object-cover" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-zinc-900">{{ $product->name }}</p>
                            <p class="text-xs text-zinc-400">{{ $product->category->name }}</p>
                        </div>
                        <span class="shrink-0 rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700">{{ $product->stock }} left</span>
                    </li>
                @empty
                    <li class="px-6 py-8 text-center text-sm text-zinc-400">All products well stocked.</li>
                @endforelse
            </ul>
        </div>
    </div>

</x-layouts.admin>
