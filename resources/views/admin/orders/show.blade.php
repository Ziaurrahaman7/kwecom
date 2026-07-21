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

<x-layouts.admin :title="'Order #'.$order->order_number">

    <a href="{{ route('admin.orders.index') }}" class="mb-6 inline-flex items-center gap-1.5 text-sm font-medium text-zinc-600 hover:text-zinc-900">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" /></svg>
        Back to Orders
    </a>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            {{-- Items --}}
            <div class="rounded-2xl border border-zinc-200 bg-white p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold text-zinc-900">Order #{{ $order->order_number }}</h2>
                    <span class="rounded-full px-3 py-1 text-xs font-medium capitalize {{ $statusStyles[$order->status] }}">{{ $order->status }}</span>
                </div>
                <p class="mt-1 text-xs text-zinc-400">Placed on {{ $order->created_at->format('d M, Y \a\t g:i A') }}</p>

                <ul class="mt-5 divide-y divide-zinc-100">
                    @foreach($order->items as $item)
                        <li class="flex items-center gap-4 py-4 first:pt-0">
                            <img src="{{ $item->product_image }}" alt="{{ $item->product_name }}" class="h-16 w-14 shrink-0 rounded-lg object-cover" />
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-zinc-900">{{ $item->product_name }}</p>
                                <p class="text-xs text-zinc-500">{{ $item->color }} &middot; {{ $item->size }} &middot; Qty {{ $item->qty }}</p>
                            </div>
                            <span class="text-sm font-medium text-zinc-900">৳{{ number_format($item->price * $item->qty) }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-5 space-y-2.5 border-t border-zinc-200 pt-5 text-sm">
                    <div class="flex justify-between text-zinc-600">
                        <span>Subtotal</span>
                        <span class="font-medium text-zinc-900">৳{{ number_format($order->subtotal) }}</span>
                    </div>
                    <div class="flex justify-between text-zinc-600">
                        <span>Shipping ({{ ucfirst($order->shipping_method) }})</span>
                        <span class="font-medium text-zinc-900">{{ $order->shipping_cost === 0 ? 'Free' : '৳'.number_format($order->shipping_cost) }}</span>
                    </div>
                    <div class="flex justify-between border-t border-zinc-200 pt-2.5 text-base font-semibold text-zinc-900">
                        <span>Total</span>
                        <span>৳{{ number_format($order->total) }}</span>
                    </div>
                </div>
            </div>

            {{-- Customer & shipping --}}
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div class="rounded-2xl border border-zinc-200 bg-white p-6">
                    <h3 class="text-sm font-semibold text-zinc-900">Customer</h3>
                    <div class="mt-3 space-y-1.5 text-sm text-zinc-600">
                        <p class="font-medium text-zinc-900">{{ $order->customer_name }}</p>
                        <p>{{ $order->email }}</p>
                        <p>{{ $order->phone }}</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-zinc-200 bg-white p-6">
                    <h3 class="text-sm font-semibold text-zinc-900">Shipping Address</h3>
                    <div class="mt-3 space-y-1.5 text-sm text-zinc-600">
                        <p>{{ $order->address }}</p>
                        <p>{{ $order->city }}, {{ $order->district }} {{ $order->postal_code }}</p>
                        <p class="capitalize">Payment: {{ $order->payment_method }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Status update --}}
        <div class="h-fit rounded-2xl border border-zinc-200 bg-white p-6">
            <h3 class="text-sm font-semibold text-zinc-900">Update Status</h3>
            <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="mt-4 space-y-3">
                @csrf
                @method('PATCH')
                <select name="status" class="input-field">
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary w-full !py-2.5 text-sm">Update Status</button>
            </form>

            <div class="mt-6 border-t border-zinc-200 pt-5">
                <h4 class="text-xs font-medium tracking-wide text-zinc-400 uppercase">Timeline</h4>
                <div class="mt-3 space-y-3">
                    @foreach($statuses as $status)
                        @php
                            $reached = array_search($order->status, $statuses) >= array_search($status, $statuses) && $order->status !== 'cancelled';
                        @endphp
                        <div class="flex items-center gap-2.5 text-sm {{ $reached ? 'text-zinc-900' : 'text-zinc-300' }}">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full {{ $reached ? 'bg-zinc-900 text-white' : 'bg-zinc-100' }}">
                                @if($reached)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7" /></svg>
                                @endif
                            </span>
                            <span class="capitalize">{{ $status }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

</x-layouts.admin>
