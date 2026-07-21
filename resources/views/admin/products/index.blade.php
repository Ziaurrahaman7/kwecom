<x-layouts.admin title="Products">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" class="flex flex-1 gap-2 sm:max-w-md">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by name or SKU..." class="input-field !py-2.5 text-sm" />
            <select name="category" class="input-field !w-auto !py-2.5 text-sm" onchange="this.form.submit()">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline shrink-0 !py-2.5 text-sm">Search</button>
        </form>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary shrink-0 !py-2.5 text-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M12 5v14M5 12h14" /></svg>
            Add Product
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-zinc-200 text-xs font-medium tracking-wide text-zinc-400 uppercase">
                        <th class="px-6 py-3">Product</th>
                        <th class="px-6 py-3">Category</th>
                        <th class="px-6 py-3">Price</th>
                        <th class="px-6 py-3">Stock</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse($products as $product)
                        <tr class="hover:bg-zinc-50">
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $product->image_url }}" alt="" class="h-12 w-10 shrink-0 rounded-lg object-cover" />
                                    <div class="min-w-0">
                                        <p class="truncate font-medium text-zinc-900">{{ $product->name }}</p>
                                        <p class="text-xs text-zinc-400">{{ $product->sku }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3.5 text-zinc-600">{{ $product->category->name }}</td>
                            <td class="px-6 py-3.5 text-zinc-900">
                                ৳{{ number_format($product->price) }}
                                @if($product->old_price)
                                    <span class="ml-1 text-xs text-zinc-400 line-through">৳{{ number_format($product->old_price) }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="{{ $product->stock < 15 ? 'text-rose-600 font-medium' : 'text-zinc-600' }}">{{ $product->stock }}</span>
                            </td>
                            <td class="px-6 py-3.5">
                                @if($product->is_active)
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">Active</span>
                                @else
                                    <span class="rounded-full bg-zinc-100 px-2.5 py-1 text-xs font-medium text-zinc-500">Hidden</span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('shop.show', $product->slug) }}" target="_blank" class="flex h-8 w-8 items-center justify-center rounded-lg text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900" aria-label="View on storefront">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z" /><circle cx="12" cy="12" r="3" /></svg>
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="flex h-8 w-8 items-center justify-center rounded-lg text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900" aria-label="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 4.5a2.1 2.1 0 0 1 3 3L7 20 3 21l1-4Z" /></svg>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-lg text-zinc-500 hover:bg-rose-50 hover:text-rose-600" aria-label="Delete">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M6 6h12M9.5 6V4.5a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1V6M7 6l.7 12.4a2 2 0 0 0 2 1.9h4.6a2 2 0 0 0 2-1.9L17 6" /></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-10 text-center text-zinc-400">No products found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="border-t border-zinc-200 px-6 py-4">
                {{ $products->links() }}
            </div>
        @endif
    </div>

</x-layouts.admin>
