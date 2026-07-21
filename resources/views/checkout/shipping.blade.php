<x-layouts.checkout :title="$title" :step="2">

    <div class="container-shop py-10">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-[1fr_380px]">

            <div>
                <h1 class="font-display text-2xl font-medium text-zinc-900 sm:text-3xl">Shipping Information</h1>
                <p class="mt-1.5 text-sm text-zinc-500">Enter your delivery details to continue.</p>

                @if ($errors->any())
                    <div class="mt-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                        <p class="font-medium">Please fix the following:</p>
                        <ul class="mt-1.5 list-inside list-disc space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('checkout.shipping.store') }}" method="POST" class="mt-8 space-y-8">
                    @csrf

                    {{-- Contact --}}
                    <div class="rounded-2xl border border-zinc-200 bg-white p-6">
                        <h2 class="text-sm font-semibold text-zinc-900">Contact Information</h2>
                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="label-field">Full Name</label>
                                <input type="text" name="customer_name" value="{{ old('customer_name', $old['customer_name'] ?? '') }}" required placeholder="Ziaur Rahman" class="input-field" />
                            </div>
                            <div>
                                <label class="label-field">Phone Number</label>
                                <input type="tel" name="phone" value="{{ old('phone', $old['phone'] ?? '') }}" required placeholder="01XXXXXXXXX" class="input-field" />
                            </div>
                            <div class="sm:col-span-2">
                                <label class="label-field">Email Address</label>
                                <input type="email" name="email" value="{{ old('email', $old['email'] ?? '') }}" required placeholder="you@example.com" class="input-field" />
                            </div>
                        </div>
                    </div>

                    {{-- Address --}}
                    <div class="rounded-2xl border border-zinc-200 bg-white p-6">
                        <h2 class="text-sm font-semibold text-zinc-900">Delivery Address</h2>
                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label class="label-field">Street Address</label>
                                <input type="text" name="address" value="{{ old('address', $old['address'] ?? '') }}" required placeholder="House, Road, Area" class="input-field" />
                            </div>
                            <div>
                                <label class="label-field">City</label>
                                <input type="text" name="city" value="{{ old('city', $old['city'] ?? '') }}" required placeholder="Dhaka" class="input-field" />
                            </div>
                            <div>
                                <label class="label-field">District</label>
                                <select name="district" required class="input-field">
                                    <option value="">Select District</option>
                                    @foreach(['Dhaka', 'Chattogram', 'Khulna', 'Rajshahi', 'Sylhet'] as $district)
                                        <option {{ old('district', $old['district'] ?? '') === $district ? 'selected' : '' }}>{{ $district }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="label-field">Postal Code</label>
                                <input type="text" name="postal_code" value="{{ old('postal_code', $old['postal_code'] ?? '') }}" required placeholder="1207" class="input-field" />
                            </div>
                            <div>
                                <label class="label-field">Country</label>
                                <select class="input-field">
                                    <option>Bangladesh</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Shipping method --}}
                    <div class="rounded-2xl border border-zinc-200 bg-white p-6" x-data="{ method: '{{ old('shipping_method', $old['shipping_method'] ?? 'standard') }}' }">
                        <h2 class="text-sm font-semibold text-zinc-900">Shipping Method</h2>
                        <div class="mt-4 space-y-3">
                            <label class="flex cursor-pointer items-center justify-between rounded-xl border p-4 transition" :class="method === 'standard' ? 'border-zinc-900 ring-1 ring-zinc-900' : 'border-zinc-200'">
                                <span class="flex items-center gap-3">
                                    <input type="radio" name="shipping_method" value="standard" x-model="method" class="h-4 w-4 text-zinc-900 focus:ring-zinc-900" />
                                    <span>
                                        <span class="block text-sm font-medium text-zinc-900">Standard Delivery</span>
                                        <span class="block text-xs text-zinc-500">3-5 business days</span>
                                    </span>
                                </span>
                                <span class="text-sm font-semibold text-zinc-900">Free</span>
                            </label>
                            <label class="flex cursor-pointer items-center justify-between rounded-xl border p-4 transition" :class="method === 'express' ? 'border-zinc-900 ring-1 ring-zinc-900' : 'border-zinc-200'">
                                <span class="flex items-center gap-3">
                                    <input type="radio" name="shipping_method" value="express" x-model="method" class="h-4 w-4 text-zinc-900 focus:ring-zinc-900" />
                                    <span>
                                        <span class="block text-sm font-medium text-zinc-900">Express Delivery</span>
                                        <span class="block text-xs text-zinc-500">1-2 business days</span>
                                    </span>
                                </span>
                                <span class="text-sm font-semibold text-zinc-900">৳250</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-between">
                        <a href="{{ route('cart') }}" class="btn btn-outline">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" /></svg>
                            Back to Cart
                        </a>
                        <button type="submit" class="btn btn-primary">
                            Continue to Payment
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m0 0-6-6m6 6-6 6" /></svg>
                        </button>
                    </div>
                </form>
            </div>

            <div class="h-fit">
                <x-checkout.order-summary :cart-items="$cartItems" />
            </div>
        </div>
    </div>

</x-layouts.checkout>
