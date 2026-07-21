<x-layouts.shop :title="$title">

    <div class="container-shop py-8">
        <nav class="flex flex-wrap items-center gap-1.5 text-xs text-zinc-500">
            <a href="{{ route('home') }}" class="hover:text-zinc-900">Home</a>
            <span>/</span>
            <a href="{{ route('shop.index') }}" class="hover:text-zinc-900">Shop</a>
            <span>/</span>
            <a href="{{ route('shop.index', ['category' => strtolower($product['category'])]) }}" class="hover:text-zinc-900">{{ $product['category'] }}</a>
            <span>/</span>
            <span class="text-zinc-900">{{ $product['name'] }}</span>
        </nav>
    </div>

    <div class="container-shop pb-16" x-data="{
        activeImage: '{{ $product['gallery'][0] }}',
        selectedColor: '{{ $product['colors'][0] }}',
        selectedSize: '{{ $product['sizes'][count($product['sizes']) > 2 ? 2 : 0] }}',
        qty: 1,
        openPanel: 'details',
    }">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-2 lg:gap-14">

            {{-- Gallery --}}
            <div>
                <div class="aspect-[4/5] overflow-hidden rounded-2xl bg-zinc-100">
                    <img :src="activeImage" alt="{{ $product['name'] }}" class="h-full w-full object-cover transition-opacity duration-300" />
                </div>
                <div class="mt-4 grid grid-cols-4 gap-4">
                    @foreach($product['gallery'] as $image)
                        <button
                            type="button"
                            @click="activeImage = '{{ $image }}'"
                            class="aspect-[4/5] overflow-hidden rounded-xl bg-zinc-100 ring-2 ring-offset-2 transition"
                            :class="activeImage === '{{ $image }}' ? 'ring-zinc-900' : 'ring-transparent'"
                        >
                            <img src="{{ $image }}" alt="" class="h-full w-full object-cover" />
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Info --}}
            <div>
                <p class="text-xs font-medium tracking-wide text-zinc-400 uppercase">{{ $product['category'] }}</p>
                <h1 class="mt-2 font-display text-3xl font-medium text-zinc-900 sm:text-4xl">{{ $product['name'] }}</h1>

                <div class="mt-3 flex items-center gap-3">
                    <div class="flex items-center gap-1 text-amber-400">
                        @for($i = 1; $i <= 5; $i++)
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 {{ $i <= round($product['rating']) ? '' : 'text-zinc-200' }}" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5l2.6 5.6 6 .7-4.5 4.1 1.2 6-5.3-3-5.3 3 1.2-6-4.5-4.1 6-.7L10 1.5Z" /></svg>
                        @endfor
                    </div>
                    <span class="text-sm text-zinc-500">{{ $product['rating'] }} &middot; {{ $product['reviews'] }} reviews</span>
                    <span class="text-zinc-300">|</span>
                    <span class="text-sm font-medium text-emerald-700">In Stock</span>
                </div>

                <div class="mt-5 flex items-baseline gap-3">
                    <span class="font-display text-3xl font-semibold text-zinc-900">৳{{ number_format($product['price']) }}</span>
                    @if(!empty($product['old_price']))
                        <span class="text-lg text-zinc-400 line-through">৳{{ number_format($product['old_price']) }}</span>
                        <span class="rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700">
                            -{{ round((($product['old_price'] - $product['price']) / $product['old_price']) * 100) }}%
                        </span>
                    @endif
                </div>

                <p class="mt-5 max-w-md text-sm leading-relaxed text-zinc-600">{{ $product['description'] }}</p>

                {{-- Color --}}
                <div class="mt-7">
                    <p class="text-sm font-medium text-zinc-900">Color: <span x-text="selectedColor" class="font-normal text-zinc-500"></span></p>
                    <div class="mt-3 flex flex-wrap gap-2.5">
                        @foreach($product['colors'] as $color)
                            <button
                                type="button"
                                @click="selectedColor = '{{ $color }}'"
                                class="rounded-full border px-4 py-2 text-xs font-medium transition"
                                :class="selectedColor === '{{ $color }}' ? 'border-zinc-900 bg-zinc-900 text-white' : 'border-zinc-300 text-zinc-700 hover:border-zinc-900'"
                            >{{ $color }}</button>
                        @endforeach
                    </div>
                </div>

                {{-- Size --}}
                <div class="mt-6">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-zinc-900">Size: <span x-text="selectedSize" class="font-normal text-zinc-500"></span></p>
                        <button type="button" class="text-xs font-medium text-zinc-500 underline underline-offset-2 hover:text-zinc-900">Size Guide</button>
                    </div>
                    <div class="mt-3 flex flex-wrap gap-2.5">
                        @foreach($product['sizes'] as $size)
                            <button
                                type="button"
                                @click="selectedSize = '{{ $size }}'"
                                class="flex h-11 min-w-11 items-center justify-center rounded-lg border px-3 text-sm font-medium transition"
                                :class="selectedSize === '{{ $size }}' ? 'border-zinc-900 bg-zinc-900 text-white' : 'border-zinc-300 text-zinc-700 hover:border-zinc-900'"
                            >{{ $size }}</button>
                        @endforeach
                    </div>
                </div>

                {{-- Qty + Add to cart --}}
                <form action="{{ route('cart.add') }}" method="POST" class="mt-8 flex flex-col gap-3 sm:flex-row">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product['id'] }}" />
                    <input type="hidden" name="size" :value="selectedSize" />
                    <input type="hidden" name="color" :value="selectedColor" />
                    <input type="hidden" name="qty" :value="qty" />

                    <div class="flex h-13 items-center rounded-full border border-zinc-300">
                        <button type="button" @click="qty = Math.max(1, qty - 1)" class="flex h-full w-11 items-center justify-center text-zinc-600 hover:text-zinc-900" aria-label="Decrease quantity">&minus;</button>
                        <span class="w-8 text-center text-sm font-medium" x-text="qty"></span>
                        <button type="button" @click="qty++" class="flex h-full w-11 items-center justify-center text-zinc-600 hover:text-zinc-900" aria-label="Increase quantity">+</button>
                    </div>
                    <button type="submit" class="btn btn-primary h-13 flex-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6h2.1l.66 12.1a2 2 0 0 0 2 1.9h8.5a2 2 0 0 0 2-1.86L20 8H7.05" /><path stroke-linecap="round" d="M9 10.5V7a3 3 0 1 1 6 0v3.5" /></svg>
                        Add to Cart
                    </button>
                    <button type="button" class="flex h-13 w-13 shrink-0 items-center justify-center rounded-full border border-zinc-300 text-zinc-600 transition hover:border-rose-600 hover:text-rose-600" aria-label="Add to wishlist">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25s-7.5-4.6-9.75-9.13C.83 7.7 2.3 4.5 5.6 4.06c1.94-.26 3.6.66 4.9 2.24 1.3-1.58 2.96-2.5 4.9-2.24 3.3.44 4.77 3.64 3.35 7.06C19.5 15.65 12 20.25 12 20.25Z" /></svg>
                    </button>
                </form>

                <div class="mt-6 flex items-center gap-2 text-xs text-zinc-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.5 8.5 12 4l8.5 4.5M3.5 8.5v7L12 20l8.5-4.5v-7M3.5 8.5 12 13l8.5-4.5" /></svg>
                    Free shipping on orders over ৳3,000 &middot; SKU: {{ $product['sku'] }}
                </div>

                {{-- Accordion --}}
                <div class="mt-10 divide-y divide-zinc-200 border-t border-b border-zinc-200">
                    @foreach([
                        'details' => ['label' => 'Product Details', 'content' => 'Composition: 80% Wool, 20% Nylon. Model is 5\'9" and wears size S. Designed in-house, ethically manufactured in small batches.'],
                        'shipping' => ['label' => 'Shipping & Returns', 'content' => 'Orders are processed within 1-2 business days. Standard delivery takes 3-5 business days nationwide. Free returns within 30 days of delivery.'],
                        'reviews' => ['label' => 'Reviews ('.$product['reviews'].')', 'content' => 'Customers love the fit and fabric quality. Read verified reviews from customers who purchased this item.'],
                    ] as $key => $panel)
                        <div>
                            <button type="button" @click="openPanel = (openPanel === '{{ $key }}' ? null : '{{ $key }}')" class="flex w-full items-center justify-between py-4 text-left text-sm font-medium text-zinc-900">
                                {{ $panel['label'] }}
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 transition-transform" :class="openPanel === '{{ $key }}' ? 'rotate-45' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M12 5v14M5 12h14" /></svg>
                            </button>
                            <div x-show="openPanel === '{{ $key }}'" x-collapse x-cloak>
                                <p class="pb-5 text-sm leading-relaxed text-zinc-600">{{ $panel['content'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Related products --}}
        @if(count($related))
            <div class="mt-20">
                <div class="mb-10 flex items-end justify-between">
                    <h2 class="font-display text-2xl font-medium text-zinc-900">You may also like</h2>
                    <a href="{{ route('shop.index', ['category' => strtolower($product['category'])]) }}" class="hidden text-sm font-medium text-zinc-700 hover:underline sm:inline-flex">View all &rarr;</a>
                </div>
                <div class="grid grid-cols-2 gap-x-5 gap-y-10 sm:grid-cols-4">
                    @foreach($related as $item)
                        <x-product-card :product="$item" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>

</x-layouts.shop>
