<footer class="border-t border-zinc-200 bg-zinc-50">
    {{-- Newsletter --}}
    <div class="border-b border-zinc-200 bg-zinc-900">
        <div class="container-shop flex flex-col items-center justify-between gap-6 py-12 text-center lg:flex-row lg:text-left">
            <div>
                <h3 class="font-display text-2xl font-semibold text-white">Join the Aurelia list</h3>
                <p class="mt-1.5 text-sm text-zinc-400">Get early access to new arrivals, private sales &amp; styling edits.</p>
            </div>
            <form class="flex w-full max-w-md gap-2">
                <input type="email" required placeholder="Enter your email" class="w-full rounded-full border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm text-white placeholder-zinc-400 outline-none focus:border-zinc-400" />
                <button type="submit" class="btn btn-light shrink-0">Subscribe</button>
            </form>
        </div>
    </div>

    <div class="container-shop grid grid-cols-2 gap-10 py-14 sm:grid-cols-3 lg:grid-cols-6">
        <div class="col-span-2 sm:col-span-3 lg:col-span-2">
            <span class="font-display text-2xl font-semibold text-zinc-900">AURELIA</span>
            <p class="mt-3 max-w-xs text-sm leading-relaxed text-zinc-500">Thoughtfully designed essentials, made to last. Crafted with sustainable materials for the modern wardrobe.</p>
            <div class="mt-5 flex items-center gap-3">
                <a href="#" class="flex h-9 w-9 items-center justify-center rounded-full border border-zinc-300 text-zinc-600 transition hover:border-zinc-900 hover:text-zinc-900" aria-label="Facebook">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M13.5 21v-7.5h2.5l.5-3h-3V8.5c0-.87.24-1.46 1.5-1.46H16.5V4.36C16.24 4.32 15.34 4.25 14.3 4.25c-2.17 0-3.66 1.32-3.66 3.75V10.5H8v3h2.64V21h2.86Z" /></svg>
                </a>
                <a href="#" class="flex h-9 w-9 items-center justify-center rounded-full border border-zinc-300 text-zinc-600 transition hover:border-zinc-900 hover:text-zinc-900" aria-label="Instagram">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3.5" y="3.5" width="17" height="17" rx="4.5" /><circle cx="12" cy="12" r="3.7" /><circle cx="17" cy="7" r="0.6" fill="currentColor" /></svg>
                </a>
                <a href="#" class="flex h-9 w-9 items-center justify-center rounded-full border border-zinc-300 text-zinc-600 transition hover:border-zinc-900 hover:text-zinc-900" aria-label="X">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M4 4l7.2 9.5L4.3 20H6l6.1-5.7L16.5 20H20l-7.5-9.9L19.4 4H17.6l-5.6 5.3L8 4H4Z" /></svg>
                </a>
            </div>
        </div>

        <div>
            <h4 class="text-sm font-semibold text-zinc-900">Shop</h4>
            <ul class="mt-4 space-y-2.5 text-sm text-zinc-500">
                <li><a href="{{ route('shop.index', ['category' => 'women']) }}" class="transition hover:text-zinc-900">Women</a></li>
                <li><a href="{{ route('shop.index', ['category' => 'men']) }}" class="transition hover:text-zinc-900">Men</a></li>
                <li><a href="{{ route('shop.index', ['category' => 'accessories']) }}" class="transition hover:text-zinc-900">Accessories</a></li>
                <li><a href="{{ route('shop.index') }}" class="transition hover:text-zinc-900">New Arrivals</a></li>
                <li><a href="{{ route('shop.index') }}" class="transition hover:text-zinc-900">Best Sellers</a></li>
            </ul>
        </div>

        <div>
            <h4 class="text-sm font-semibold text-zinc-900">Help</h4>
            <ul class="mt-4 space-y-2.5 text-sm text-zinc-500">
                <li><a href="#" class="transition hover:text-zinc-900">Track Order</a></li>
                <li><a href="#" class="transition hover:text-zinc-900">Shipping &amp; Delivery</a></li>
                <li><a href="#" class="transition hover:text-zinc-900">Returns &amp; Exchanges</a></li>
                <li><a href="#" class="transition hover:text-zinc-900">Size Guide</a></li>
                <li><a href="#" class="transition hover:text-zinc-900">FAQs</a></li>
            </ul>
        </div>

        <div>
            <h4 class="text-sm font-semibold text-zinc-900">Company</h4>
            <ul class="mt-4 space-y-2.5 text-sm text-zinc-500">
                <li><a href="#" class="transition hover:text-zinc-900">About Us</a></li>
                <li><a href="#" class="transition hover:text-zinc-900">Sustainability</a></li>
                <li><a href="#" class="transition hover:text-zinc-900">Careers</a></li>
                <li><a href="#" class="transition hover:text-zinc-900">Journal</a></li>
                <li><a href="#" class="transition hover:text-zinc-900">Contact</a></li>
            </ul>
        </div>

        <div>
            <h4 class="text-sm font-semibold text-zinc-900">Legal</h4>
            <ul class="mt-4 space-y-2.5 text-sm text-zinc-500">
                <li><a href="#" class="transition hover:text-zinc-900">Privacy Policy</a></li>
                <li><a href="#" class="transition hover:text-zinc-900">Terms of Service</a></li>
                <li><a href="#" class="transition hover:text-zinc-900">Cookie Policy</a></li>
            </ul>
        </div>
    </div>

    <div class="border-t border-zinc-200">
        <div class="container-shop flex flex-col items-center justify-between gap-4 py-6 text-xs text-zinc-500 sm:flex-row">
            <p>&copy; {{ date('Y') }} Aurelia. All rights reserved.</p>
            <div class="flex items-center gap-2 text-zinc-400">
                <span class="rounded border border-zinc-300 px-2 py-1 font-medium">VISA</span>
                <span class="rounded border border-zinc-300 px-2 py-1 font-medium">Mastercard</span>
                <span class="rounded border border-zinc-300 px-2 py-1 font-medium">bKash</span>
                <span class="rounded border border-zinc-300 px-2 py-1 font-medium">Nagad</span>
            </div>
        </div>
    </div>
</footer>
