@php
    $statusStyles = [
        'pending' => 'bg-amber-50 text-amber-700',
        'processing' => 'bg-blue-50 text-blue-700',
        'shipped' => 'bg-indigo-50 text-indigo-700',
        'delivered' => 'bg-emerald-50 text-emerald-700',
        'cancelled' => 'bg-rose-50 text-rose-700',
    ];
    $statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
@endphp

<x-layouts.admin title="Orders">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.orders.index') }}" class="rounded-full px-3.5 py-1.5 text-xs font-medium {{ ! request('status') ? 'bg-zinc-900 text-white' : 'bg-white text-zinc-600 ring-1 ring-zinc-200' }}">
                All ({{ $statusCounts->sum() }})
            </a>
            @foreach($statuses as $status)
                <a href="{{ route('admin.orders.index', ['status' => $status]) }}" class="rounded-full px-3.5 py-1.5 text-xs font-medium capitalize {{ request('status') === $status ? 'bg-zinc-900 text-white' : 'bg-white text-zinc-600 ring-1 ring-zinc-200' }}">
                    {{ $status }} ({{ $statusCounts[$status] ?? 0 }})
                </a>
            @endforeach
        </div>
        <form method="GET" class="flex gap-2">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}" />
            @endif
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search order # or customer..." class="input-field !py-2.5 text-sm sm:w-64" />
            <button type="submit" class="btn btn-outline shrink-0 !py-2.5 text-sm">Search</button>
        </form>
    </div>

    <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-zinc-200 text-xs font-medium tracking-wide text-zinc-400 uppercase">
                        <th class="px-6 py-3">Order</th>
                        <th class="px-6 py-3">Customer</th>
                        <th class="px-6 py-3">Items</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Total</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-zinc-50">
                            <td class="px-6 py-3.5">
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-medium text-zinc-900 hover:underline">#{{ $order->order_number }}</a>
                                <p class="text-xs text-zinc-400">{{ $order->created_at->format('d M, Y') }}</p>
                            </td>
                            <td class="px-6 py-3.5">
                                <p class="text-zinc-900">{{ $order->customer_name }}</p>
                                <p class="text-xs text-zinc-400">{{ $order->email }}</p>
                            </td>
                            <td class="px-6 py-3.5 text-zinc-600">{{ $order->items->sum('qty') }} items</td>
                            <td class="px-6 py-3.5">
                                <span class="rounded-full px-2.5 py-1 text-xs font-medium capitalize {{ $statusStyles[$order->status] }}">{{ $order->status }}</span>
                            </td>
                            <td class="px-6 py-3.5 text-right font-medium text-zinc-900">৳{{ number_format($order->total) }}</td>
                            <td class="px-6 py-3.5 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-medium text-zinc-600 hover:text-zinc-900">View &rarr;</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-10 text-center text-zinc-400">No orders found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="border-t border-zinc-200 px-6 py-4">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

</x-layouts.admin>
