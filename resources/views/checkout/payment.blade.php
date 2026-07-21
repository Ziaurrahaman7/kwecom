<x-layouts.checkout :title="$title" :step="3">

    <div class="container-shop py-10">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-[1fr_380px]">

            <div x-data="{ method: 'card', sameAsShipping: true }">
                <h1 class="font-display text-2xl font-medium text-zinc-900 sm:text-3xl">Payment</h1>
                <p class="mt-1.5 text-sm text-zinc-500">All transactions are secure and encrypted.</p>

                <form action="{{ route('checkout.payment.store') }}" method="POST" class="mt-8 space-y-8">
                    @csrf

                    {{-- Payment method --}}
                    <div class="rounded-2xl border border-zinc-200 bg-white p-6">
                        <h2 class="text-sm font-semibold text-zinc-900">Payment Method</h2>

                        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                            <label class="flex cursor-pointer flex-col items-center gap-2 rounded-xl border p-4 text-center transition" :class="method === 'card' ? 'border-zinc-900 ring-1 ring-zinc-900' : 'border-zinc-200'">
                                <input type="radio" name="payment_method" value="card" x-model="method" class="sr-only" />
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-zinc-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="2.5" y="5.5" width="19" height="13" rx="2.2" /><path stroke-linecap="round" d="M2.5 9.5h19" /></svg>
                                <span class="text-xs font-medium text-zinc-800">Card</span>
                            </label>
                            <label class="flex cursor-pointer flex-col items-center gap-2 rounded-xl border p-4 text-center transition" :class="method === 'bkash' ? 'border-zinc-900 ring-1 ring-zinc-900' : 'border-zinc-200'">
                                <input type="radio" name="payment_method" value="bkash" x-model="method" class="sr-only" />
                                <span class="flex h-6 w-6 items-center justify-center rounded bg-pink-600 text-[10px] font-bold text-white">bK</span>
                                <span class="text-xs font-medium text-zinc-800">bKash</span>
                            </label>
                            <label class="flex cursor-pointer flex-col items-center gap-2 rounded-xl border p-4 text-center transition" :class="method === 'nagad' ? 'border-zinc-900 ring-1 ring-zinc-900' : 'border-zinc-200'">
                                <input type="radio" name="payment_method" value="nagad" x-model="method" class="sr-only" />
                                <span class="flex h-6 w-6 items-center justify-center rounded bg-orange-600 text-[10px] font-bold text-white">N</span>
                                <span class="text-xs font-medium text-zinc-800">Nagad</span>
                            </label>
                            <label class="flex cursor-pointer flex-col items-center gap-2 rounded-xl border p-4 text-center transition" :class="method === 'cod' ? 'border-zinc-900 ring-1 ring-zinc-900' : 'border-zinc-200'">
                                <input type="radio" name="payment_method" value="cod" x-model="method" class="sr-only" />
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-zinc-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="9" /><path stroke-linecap="round" d="M9 12h6M12 9v6" /></svg>
                                <span class="text-xs font-medium text-zinc-800">Cash</span>
                            </label>
                        </div>

                        {{-- Card fields --}}
                        <div x-show="method === 'card'" x-collapse class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label class="label-field">Card Number</label>
                                <input type="text" placeholder="1234 5678 9012 3456" class="input-field" />
                            </div>
                            <div class="sm:col-span-2">
                                <label class="label-field">Name on Card</label>
                                <input type="text" placeholder="Ziaur Rahman" class="input-field" />
                            </div>
                            <div>
                                <label class="label-field">Expiry Date</label>
                                <input type="text" placeholder="MM/YY" class="input-field" />
                            </div>
                            <div>
                                <label class="label-field">CVV</label>
                                <input type="text" placeholder="123" class="input-field" />
                            </div>
                        </div>

                        <div x-show="method === 'bkash' || method === 'nagad'" x-collapse class="mt-5">
                            <label class="label-field">Wallet Number</label>
                            <input type="tel" placeholder="01XXXXXXXXX" class="input-field" />
                            <p class="mt-2 text-xs text-zinc-500">You'll receive a payment confirmation prompt on your phone after placing the order.</p>
                        </div>

                        <div x-show="method === 'cod'" x-collapse class="mt-5 rounded-xl bg-zinc-50 p-4 text-sm text-zinc-600">
                            Pay with cash upon delivery. A small COD handling fee may apply.
                        </div>
                    </div>

                    {{-- Billing address --}}
                    <div class="rounded-2xl border border-zinc-200 bg-white p-6">
                        <h2 class="text-sm font-semibold text-zinc-900">Billing Address</h2>
                        <label class="mt-4 flex items-center gap-2.5 text-sm text-zinc-600">
                            <input type="checkbox" x-model="sameAsShipping" class="h-4 w-4 rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900" />
                            Same as shipping address
                        </label>

                        <div x-show="!sameAsShipping" x-collapse class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label class="label-field">Street Address</label>
                                <input type="text" class="input-field" />
                            </div>
                            <div>
                                <label class="label-field">City</label>
                                <input type="text" class="input-field" />
                            </div>
                            <div>
                                <label class="label-field">Postal Code</label>
                                <input type="text" class="input-field" />
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-between">
                        <a href="{{ route('checkout.shipping') }}" class="btn btn-outline">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" /></svg>
                            Back to Shipping
                        </a>
                        <button type="submit" class="btn btn-primary">
                            Place Order
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7" /></svg>
                        </button>
                    </div>
                </form>
            </div>

            <div class="h-fit">
                <x-checkout.order-summary :cart-items="$cartItems" shipping-label="Standard" :shipping-cost="0" />
            </div>
        </div>
    </div>

</x-layouts.checkout>
