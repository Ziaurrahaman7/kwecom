<x-layouts.admin title="Categories">

    <div class="mb-6 flex items-center justify-between">
        <p class="text-sm text-zinc-500">{{ $categories->count() }} categories</p>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary !py-2.5 text-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M12 5v14M5 12h14" /></svg>
            Add Category
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-zinc-200 text-xs font-medium tracking-wide text-zinc-400 uppercase">
                        <th class="px-6 py-3">Category</th>
                        <th class="px-6 py-3">Slug</th>
                        <th class="px-6 py-3">Products</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse($categories as $category)
                        <tr class="hover:bg-zinc-50">
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $category->image_url }}" alt="" class="h-11 w-11 shrink-0 rounded-lg object-cover" />
                                    <span class="font-medium text-zinc-900">{{ $category->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-3.5 text-zinc-500">{{ $category->slug }}</td>
                            <td class="px-6 py-3.5 text-zinc-600">{{ $category->products_count }}</td>
                            <td class="px-6 py-3.5">
                                @if($category->is_active)
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">Active</span>
                                @else
                                    <span class="rounded-full bg-zinc-100 px-2.5 py-1 text-xs font-medium text-zinc-500">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="flex h-8 w-8 items-center justify-center rounded-lg text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900" aria-label="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 4.5a2.1 2.1 0 0 1 3 3L7 20 3 21l1-4Z" /></svg>
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this category?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-lg text-zinc-500 hover:bg-rose-50 hover:text-rose-600" aria-label="Delete">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M6 6h12M9.5 6V4.5a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1V6M7 6l.7 12.4a2 2 0 0 0 2 1.9h4.6a2 2 0 0 0 2-1.9L17 6" /></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-10 text-center text-zinc-400">No categories yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</x-layouts.admin>
