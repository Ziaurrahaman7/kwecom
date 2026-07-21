@props(['product'])

<div class="group relative">
    <div class="relative aspect-[4/5] overflow-hidden rounded-2xl bg-zinc-100">
        <a href="{{ route('shop.show', $product['slug']) }}" class="absolute inset-0 z-10" aria-label="{{ $product['name'] }}"></a>

        <img
            src="{{ $product['image'] }}"
            alt="{{ $product['name'] }}"
            loading="lazy"
            class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
        />

        @if(!empty($product['image_hover']))
            <img
                src="{{ $product['image_hover'] }}"
                alt=""
                loading="lazy"
                class="absolute inset-0 h-full w-full object-cover opacity-0 transition-opacity duration-500 group-hover:opacity-100"
            />
        @endif

        @if(!empty($product['badge']))
            <span @class([
                'absolute left-3 top-3 rounded-full px-3 py-1 text-[11px] font-semibold tracking-wide text-white',
                'bg-rose-600' => $product['badge'] === 'Sale',
                'bg-zinc-900' => $product['badge'] === 'New',
                'bg-amber-700' => !in_array($product['badge'], ['Sale', 'New']),
            ])>{{ $product['badge'] }}</span>
        @endif

        <button type="button" class="absolute right-3 top-3 z-20 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-zinc-700 opacity-0 shadow-sm transition-all duration-300 group-hover:opacity-100 hover:text-rose-600" aria-label="Add to wishlist">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25s-7.5-4.6-9.75-9.13C.83 7.7 2.3 4.5 5.6 4.06c1.94-.26 3.6.66 4.9 2.24 1.3-1.58 2.96-2.5 4.9-2.24 3.3.44 4.77 3.64 3.35 7.06C19.5 15.65 12 20.25 12 20.25Z" /></svg>
        </button>

        <form action="{{ route('cart.add') }}" method="POST" class="absolute inset-x-3 bottom-3 z-20 translate-y-2 opacity-0 transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product['id'] }}" />
            <input type="hidden" name="size" value="{{ $product['sizes'][0] ?? 'One Size' }}" />
            <input type="hidden" name="color" value="{{ $product['colors'][0] ?? 'Default' }}" />
            <button type="submit" class="btn btn-light w-full !py-2.5 text-xs shadow-lg">Quick Add</button>
        </form>
    </div>

    <div class="mt-3.5 space-y-1">
        <p class="text-[11px] font-medium tracking-wide text-zinc-400 uppercase">{{ $product['category'] }}</p>
        <a href="{{ route('shop.show', $product['slug']) }}" class="block text-sm font-medium text-zinc-900 hover:underline">{{ $product['name'] }}</a>

        <div class="flex items-center gap-1 pt-0.5">
            @for($i = 1; $i <= 5; $i++)
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 {{ $i <= round($product['rating']) ? 'text-amber-400' : 'text-zinc-200' }}" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5l2.6 5.6 6 .7-4.5 4.1 1.2 6-5.3-3-5.3 3 1.2-6-4.5-4.1 6-.7L10 1.5Z" /></svg>
            @endfor
            <span class="ml-1 text-[11px] text-zinc-400">({{ $product['reviews'] }})</span>
        </div>

        <div class="flex items-center gap-2 pt-0.5">
            <span class="text-sm font-semibold text-zinc-900">৳{{ number_format($product['price']) }}</span>
            @if(!empty($product['old_price']))
                <span class="text-xs text-zinc-400 line-through">৳{{ number_format($product['old_price']) }}</span>
            @endif
        </div>
    </div>
</div>
