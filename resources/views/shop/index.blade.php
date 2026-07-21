<x-layouts.shop :title="$title">

    {{-- Page header --}}
    <section class="border-b border-zinc-200 bg-zinc-50">
        <div class="container-shop py-10">
            <nav class="flex items-center gap-1.5 text-xs text-zinc-500">
                <a href="{{ route('home') }}" class="hover:text-zinc-900">Home</a>
                <span>/</span>
                <span class="text-zinc-900">Shop</span>
                @if($activeCategory)
                    <span>/</span>
                    <span class="text-zinc-900 capitalize">{{ $activeCategory }}</span>
                @endif
            </nav>
            <h1 class="mt-3 font-display text-3xl font-medium text-zinc-900 capitalize sm:text-4xl">
                {{ $activeCategory ? $activeCategory.'\'s Collection' : 'All Products' }}
            </h1>
            <p class="mt-2 text-sm text-zinc-500">{{ $total }} products found</p>
        </div>
    </section>

    <div class="container-shop py-10" x-data="{ filtersOpen: false }">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-[260px_1fr]">

            {{-- Sidebar filters --}}
            <aside class="hidden lg:block">
                <div class="sticky top-28 space-y-8">
                    <div>
                        <h3 class="mb-4 text-sm font-semibold text-zinc-900">Category</h3>
                        <ul class="space-y-2.5 text-sm">
                            <li><a href="{{ route('shop.index') }}" class="flex items-center justify-between {{ !$activeCategory ? 'font-semibold text-zinc-900' : 'text-zinc-600 hover:text-zinc-900' }}">All Products</a></li>
                            <li><a href="{{ route('shop.index', ['category' => 'women']) }}" class="flex items-center justify-between {{ $activeCategory === 'women' ? 'font-semibold text-zinc-900' : 'text-zinc-600 hover:text-zinc-900' }}">Women</a></li>
                            <li><a href="{{ route('shop.index', ['category' => 'men']) }}" class="flex items-center justify-between {{ $activeCategory === 'men' ? 'font-semibold text-zinc-900' : 'text-zinc-600 hover:text-zinc-900' }}">Men</a></li>
                            <li><a href="{{ route('shop.index', ['category' => 'accessories']) }}" class="flex items-center justify-between {{ $activeCategory === 'accessories' ? 'font-semibold text-zinc-900' : 'text-zinc-600 hover:text-zinc-900' }}">Accessories</a></li>
                        </ul>
                    </div>

                    <div class="border-t border-zinc-200 pt-8">
                        <h3 class="mb-4 text-sm font-semibold text-zinc-900">Price Range</h3>
                        <input type="range" min="0" max="12000" value="8000" class="w-full accent-zinc-900" />
                        <div class="mt-2 flex justify-between text-xs text-zinc-500">
                            <span>৳0</span>
                            <span>৳12,000</span>
                        </div>
                    </div>

                    <div class="border-t border-zinc-200 pt-8">
                        <h3 class="mb-4 text-sm font-semibold text-zinc-900">Size</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach(['XS', 'S', 'M', 'L', 'XL', 'XXL'] as $size)
                                <button type="button" class="flex h-9 min-w-9 items-center justify-center rounded-lg border border-zinc-300 px-2 text-xs font-medium text-zinc-700 transition hover:border-zinc-900 hover:text-zinc-900">{{ $size }}</button>
                            @endforeach
                        </div>
                    </div>

                    <div class="border-t border-zinc-200 pt-8">
                        <h3 class="mb-4 text-sm font-semibold text-zinc-900">Color</h3>
                        <div class="flex flex-wrap gap-2.5">
                            @foreach(['bg-zinc-900', 'bg-white ring-1 ring-zinc-300', 'bg-amber-700', 'bg-rose-800', 'bg-emerald-800', 'bg-zinc-400'] as $color)
                                <button type="button" class="h-7 w-7 rounded-full {{ $color }} transition hover:scale-110"></button>
                            @endforeach
                        </div>
                    </div>

                    <div class="border-t border-zinc-200 pt-8">
                        <h3 class="mb-4 text-sm font-semibold text-zinc-900">Availability</h3>
                        <label class="flex items-center gap-2.5 text-sm text-zinc-600">
                            <input type="checkbox" checked class="h-4 w-4 rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900" />
                            In Stock Only
                        </label>
                    </div>
                </div>
            </aside>

            {{-- Products --}}
            <div>
                {{-- Toolbar --}}
                <div class="mb-6 flex items-center justify-between gap-4 border-b border-zinc-200 pb-5">
                    <button type="button" @click="filtersOpen = true" class="flex items-center gap-2 text-sm font-medium text-zinc-700 lg:hidden">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M4 6h16M7 12h10M10 18h4" /></svg>
                        Filters
                    </button>
                    <span class="hidden text-sm text-zinc-500 lg:inline">Showing {{ min($total, 16) }} of {{ $total }} results</span>
                    <div class="relative ml-auto">
                        <select class="input-field !w-auto cursor-pointer appearance-none !py-2.5 pr-9 text-sm">
                            <option>Sort by: Featured</option>
                            <option>Price: Low to High</option>
                            <option>Price: High to Low</option>
                            <option>Newest</option>
                            <option>Top Rated</option>
                        </select>
                        <svg xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute top-1/2 right-3 h-3.5 w-3.5 -translate-y-1/2 text-zinc-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" /></svg>
                    </div>
                </div>

                @if(count($products))
                    <div class="grid grid-cols-2 gap-x-5 gap-y-10 sm:grid-cols-3">
                        @foreach($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-14 flex items-center justify-center gap-2">
                        <button type="button" class="flex h-9 w-9 items-center justify-center rounded-full border border-zinc-200 text-zinc-400" disabled>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" /></svg>
                        </button>
                        <button type="button" class="flex h-9 w-9 items-center justify-center rounded-full bg-zinc-900 text-sm font-medium text-white">1</button>
                        <button type="button" class="flex h-9 w-9 items-center justify-center rounded-full text-sm font-medium text-zinc-600 hover:bg-zinc-100">2</button>
                        <button type="button" class="flex h-9 w-9 items-center justify-center rounded-full text-sm font-medium text-zinc-600 hover:bg-zinc-100">3</button>
                        <button type="button" class="flex h-9 w-9 items-center justify-center rounded-full border border-zinc-200 text-zinc-600 hover:bg-zinc-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" /></svg>
                        </button>
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-zinc-300 py-24 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-zinc-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="7" /><path stroke-linecap="round" d="m21 21-4.3-4.3" /></svg>
                        <p class="mt-4 text-sm font-medium text-zinc-700">No products found</p>
                        <p class="mt-1 text-sm text-zinc-500">Try adjusting your filters or search terms.</p>
                        <a href="{{ route('shop.index') }}" class="btn btn-outline mt-6">Clear Filters</a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Mobile filters drawer --}}
        <div x-show="filtersOpen" x-cloak x-transition.opacity class="fixed inset-0 z-50 bg-zinc-900/50 lg:hidden" @click="filtersOpen = false"></div>
        <div x-show="filtersOpen" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="fixed inset-y-0 right-0 z-50 w-80 overflow-y-auto bg-white p-6 shadow-xl lg:hidden">
            <div class="mb-6 flex items-center justify-between">
                <h3 class="text-base font-semibold text-zinc-900">Filters</h3>
                <button @click="filtersOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full hover:bg-zinc-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18" /></svg>
                </button>
            </div>
            <div class="space-y-8">
                <div>
                    <h4 class="mb-4 text-sm font-semibold text-zinc-900">Category</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('shop.index') }}" class="text-zinc-600">All Products</a></li>
                        <li><a href="{{ route('shop.index', ['category' => 'women']) }}" class="text-zinc-600">Women</a></li>
                        <li><a href="{{ route('shop.index', ['category' => 'men']) }}" class="text-zinc-600">Men</a></li>
                        <li><a href="{{ route('shop.index', ['category' => 'accessories']) }}" class="text-zinc-600">Accessories</a></li>
                    </ul>
                </div>
                <div class="border-t border-zinc-200 pt-8">
                    <h4 class="mb-4 text-sm font-semibold text-zinc-900">Size</h4>
                    <div class="flex flex-wrap gap-2">
                        @foreach(['XS', 'S', 'M', 'L', 'XL', 'XXL'] as $size)
                            <button type="button" class="flex h-9 min-w-9 items-center justify-center rounded-lg border border-zinc-300 px-2 text-xs font-medium text-zinc-700">{{ $size }}</button>
                        @endforeach
                    </div>
                </div>
            </div>
            <button @click="filtersOpen = false" class="btn btn-primary mt-8 w-full">Apply Filters</button>
        </div>
    </div>

</x-layouts.shop>
