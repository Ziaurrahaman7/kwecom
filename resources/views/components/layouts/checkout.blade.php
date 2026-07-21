<!doctype html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $title ?? 'Checkout' }} &mdash; Aurelia</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22><text y=%2218%22 font-size=%2218%22>🛍️</text></svg>" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-zinc-50 font-sans text-zinc-900 antialiased">
    <header class="border-b border-zinc-200 bg-white">
        <div class="container-shop flex h-18 items-center justify-between py-4">
            <a href="{{ route('home') }}" class="font-display text-xl font-semibold tracking-tight text-zinc-900">AURELIA</a>

            <div class="hidden items-center gap-2 sm:flex" aria-label="Checkout progress">
                @php($step = $step ?? 1)
                @foreach(['Cart', 'Shipping', 'Payment', 'Done'] as $i => $label)
                    <div class="flex items-center gap-2">
                        <div class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-semibold {{ ($i + 1) <= $step ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-400' }}">
                            @if(($i + 1) < $step)
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7" /></svg>
                            @else
                                {{ $i + 1 }}
                            @endif
                        </div>
                        <span class="text-xs font-medium {{ ($i + 1) <= $step ? 'text-zinc-900' : 'text-zinc-400' }}">{{ $label }}</span>
                        @if(!$loop->last)
                            <div class="mx-1 h-px w-8 bg-zinc-200"></div>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="flex items-center gap-1.5 text-xs font-medium text-zinc-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4.5" y="10.5" width="15" height="9.5" rx="2" /><path stroke-linecap="round" d="M7.5 10.5V7a4.5 4.5 0 1 1 9 0v3.5" /></svg>
                Secure Checkout
            </div>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="border-t border-zinc-200 py-6">
        <p class="text-center text-xs text-zinc-400">&copy; {{ date('Y') }} Aurelia. All rights reserved.</p>
    </footer>
</body>
</html>
