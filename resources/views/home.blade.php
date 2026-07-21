<x-layouts.shop :title="$title">

    {{-- Hero --}}
    <section class="relative overflow-hidden bg-zinc-100">
        <div class="container-shop grid min-h-[560px] grid-cols-1 items-center gap-10 py-16 lg:grid-cols-2 lg:py-0">
            <div class="animate-fade-up order-2 lg:order-1">
                <span class="section-eyebrow">Autumn Collection 2026</span>
                <h1 class="mt-4 font-display text-4xl leading-[1.1] font-medium text-zinc-900 sm:text-5xl lg:text-6xl">
                    Wardrobe staples, <br class="hidden sm:block" /> made to last.
                </h1>
                <p class="mt-5 max-w-md text-base leading-relaxed text-zinc-600">
                    Thoughtfully designed essentials in natural fibers &mdash; tailored for everyday wear, built with intention.
                </p>
                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a href="{{ route('shop.index') }}" class="btn btn-primary">Shop the Collection</a>
                    <a href="{{ route('shop.index', ['category' => 'women']) }}" class="btn btn-outline">Explore Women</a>
                </div>

                <div class="mt-12 grid grid-cols-3 gap-6 border-t border-zinc-300 pt-6">
                    <div>
                        <p class="font-display text-2xl font-semibold text-zinc-900">120+</p>
                        <p class="text-xs text-zinc-500">Curated pieces</p>
                    </div>
                    <div>
                        <p class="font-display text-2xl font-semibold text-zinc-900">40k+</p>
                        <p class="text-xs text-zinc-500">Happy customers</p>
                    </div>
                    <div>
                        <p class="font-display text-2xl font-semibold text-zinc-900">4.8/5</p>
                        <p class="text-xs text-zinc-500">Average rating</p>
                    </div>
                </div>
            </div>

            <div class="relative order-1 aspect-[4/5] lg:order-2 lg:aspect-auto lg:h-[640px]">
                <img src="https://picsum.photos/seed/aurelia-hero/1000/1250" alt="Autumn collection lookbook" class="h-full w-full rounded-3xl object-cover shadow-2xl lg:rounded-none lg:rounded-bl-[3rem]" />
                <div class="absolute -bottom-6 -left-6 hidden w-48 rounded-2xl bg-white p-4 shadow-xl sm:block">
                    <div class="flex items-center gap-3">
                        <img src="https://picsum.photos/seed/aurelia-2/80/80" alt="" class="h-11 w-11 rounded-full object-cover" />
                        <div>
                            <p class="text-xs font-semibold text-zinc-900">Silk Slip Dress</p>
                            <p class="text-xs text-zinc-500">৳4,200</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Trust badges --}}
    <section class="border-y border-zinc-200 bg-white">
        <div class="container-shop grid grid-cols-2 gap-6 py-8 text-center sm:grid-cols-4">
            <div class="flex flex-col items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-zinc-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.5 8.5 12 4l8.5 4.5M3.5 8.5v7L12 20l8.5-4.5v-7M3.5 8.5 12 13l8.5-4.5" /></svg>
                <p class="text-xs font-medium text-zinc-700">Free Shipping over ৳3,000</p>
            </div>
            <div class="flex flex-col items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-zinc-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 1 1-3.5-7.1M21 4v5h-5" /></svg>
                <p class="text-xs font-medium text-zinc-700">30-Day Easy Returns</p>
            </div>
            <div class="flex flex-col items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-zinc-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="4.5" y="10.5" width="15" height="9.5" rx="2" /><path stroke-linecap="round" d="M7.5 10.5V7a4.5 4.5 0 1 1 9 0v3.5" /></svg>
                <p class="text-xs font-medium text-zinc-700">Secure Payments</p>
            </div>
            <div class="flex flex-col items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-zinc-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v3m0 12v3m9-9h-3M6 12H3m14.5-6.5-2 2m-9 9-2 2m0-13 2 2m9 9 2 2" /></svg>
                <p class="text-xs font-medium text-zinc-700">24/7 Customer Care</p>
            </div>
        </div>
    </section>

    {{-- Shop by category --}}
    <section class="container-shop py-16 sm:py-20">
        <div class="mb-10 flex items-end justify-between">
            <div>
                <span class="section-eyebrow">Categories</span>
                <h2 class="mt-2 font-display text-3xl font-medium text-zinc-900">Shop by Edit</h2>
            </div>
            <a href="{{ route('shop.index') }}" class="hidden text-sm font-medium text-zinc-700 hover:underline sm:inline-flex">View all &rarr;</a>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
            @foreach($categories as $category)
                <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="group relative aspect-[3/4] overflow-hidden rounded-2xl">
                    <img src="{{ $category->image_url }}" alt="{{ $category->name }} collection" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105" />
                    <div class="absolute inset-0 bg-gradient-to-t from-zinc-900/70 via-zinc-900/0"></div>
                    <div class="absolute bottom-6 left-6">
                        <p class="font-display text-2xl font-semibold text-white">{{ $category->name }}</p>
                        <span class="mt-1 inline-block text-xs font-medium text-white/80 underline underline-offset-4">Shop Now</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Featured products --}}
    <section class="container-shop py-4 sm:py-8">
        <div class="mb-10 flex items-end justify-between">
            <div>
                <span class="section-eyebrow">Handpicked</span>
                <h2 class="mt-2 font-display text-3xl font-medium text-zinc-900">Featured Products</h2>
            </div>
            <a href="{{ route('shop.index') }}" class="hidden text-sm font-medium text-zinc-700 hover:underline sm:inline-flex">View all &rarr;</a>
        </div>

        <div class="grid grid-cols-2 gap-x-5 gap-y-10 sm:grid-cols-3 lg:grid-cols-4">
            @foreach($featured as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    {{-- Promo banner --}}
    <section class="container-shop py-16 sm:py-20">
        <div class="relative overflow-hidden rounded-3xl bg-zinc-900">
            <img src="https://picsum.photos/seed/aurelia-promo/1600/700" alt="" class="absolute inset-0 h-full w-full object-cover opacity-40" />
            <div class="relative flex flex-col items-center gap-5 px-6 py-20 text-center">
                <span class="rounded-full bg-white/10 px-4 py-1.5 text-xs font-semibold tracking-wide text-white uppercase">Limited Time</span>
                <h3 class="max-w-lg font-display text-3xl font-medium text-white sm:text-4xl">End of Season Sale &mdash; up to 30% off</h3>
                <p class="max-w-md text-sm text-zinc-300">Refresh your wardrobe with select styles before they're gone.</p>
                <a href="{{ route('shop.index') }}" class="btn btn-light mt-2">Shop the Sale</a>
            </div>
        </div>
    </section>

    {{-- New arrivals --}}
    <section class="container-shop py-4 pb-20 sm:py-8 sm:pb-24">
        <div class="mb-10 flex items-end justify-between">
            <div>
                <span class="section-eyebrow">Just Landed</span>
                <h2 class="mt-2 font-display text-3xl font-medium text-zinc-900">New Arrivals</h2>
            </div>
            <a href="{{ route('shop.index') }}" class="hidden text-sm font-medium text-zinc-700 hover:underline sm:inline-flex">View all &rarr;</a>
        </div>

        <div class="grid grid-cols-2 gap-x-5 gap-y-10 sm:grid-cols-4">
            @foreach($newArrivals as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="bg-zinc-50 py-16 sm:py-20">
        <div class="container-shop">
            <div class="mb-10 text-center">
                <span class="section-eyebrow">Testimonials</span>
                <h2 class="mt-2 font-display text-3xl font-medium text-zinc-900">Loved by our customers</h2>
            </div>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach([
                    ['name' => 'Nusrat Jahan', 'role' => 'Verified Buyer', 'quote' => 'The quality is outstanding for the price. My overcoat still looks brand new after months of wear.'],
                    ['name' => 'Rafiul Islam', 'role' => 'Verified Buyer', 'quote' => 'Fast delivery and the fit was exactly as described. Aurelia is now my go-to for basics.'],
                    ['name' => 'Farhana Akter', 'role' => 'Verified Buyer', 'quote' => 'Beautiful packaging, beautiful clothes. The customer support team was super helpful with sizing.'],
                ] as $t)
                    <div class="rounded-2xl bg-white p-7 shadow-sm ring-1 ring-zinc-100">
                        <div class="flex gap-1 text-amber-400">
                            @for($i = 0; $i < 5; $i++)
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5l2.6 5.6 6 .7-4.5 4.1 1.2 6-5.3-3-5.3 3 1.2-6-4.5-4.1 6-.7L10 1.5Z" /></svg>
                            @endfor
                        </div>
                        <p class="mt-4 text-sm leading-relaxed text-zinc-600">&ldquo;{{ $t['quote'] }}&rdquo;</p>
                        <p class="mt-5 text-sm font-semibold text-zinc-900">{{ $t['name'] }}</p>
                        <p class="text-xs text-zinc-400">{{ $t['role'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

</x-layouts.shop>
