@php
    $navItems = [
        ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'grid'],
        ['route' => 'admin.products.index', 'label' => 'Products', 'icon' => 'box'],
        ['route' => 'admin.categories.index', 'label' => 'Categories', 'icon' => 'tag'],
        ['route' => 'admin.orders.index', 'label' => 'Orders', 'icon' => 'cart'],
    ];

    $icons = [
        'grid' => '<rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/>',
        'box' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.5 8 12 4l8.5 4-8.5 4-8.5-4Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3.5 8v8L12 20l8.5-4V8"/><path stroke-linecap="round" d="M12 12v8"/>',
        'tag' => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.5 4h6a2 2 0 0 1 2 2v6a2 2 0 0 1-.6 1.4l-8 8a2 2 0 0 1-2.8 0l-6-6a2 2 0 0 1 0-2.8l8-8A2 2 0 0 1 11.5 4Z"/><circle cx="15" cy="9" r="1.3"/>',
        'cart' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6h2.1l.66 12.1a2 2 0 0 0 2 1.9h8.5a2 2 0 0 0 2-1.86L20 8H7.05"/><path stroke-linecap="round" d="M9 10.5V7a3 3 0 1 1 6 0v3.5"/>',
    ];
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $title ?? 'Admin' }} &mdash; Aurelia Admin</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22><text y=%2218%22 font-size=%2218%22>🛠️</text></svg>" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-zinc-100 font-sans text-zinc-900 antialiased">
    <div x-data="{ sidebarOpen: false }" class="flex min-h-screen">

        {{-- Sidebar --}}
        <div x-show="sidebarOpen" x-cloak x-transition.opacity class="fixed inset-0 z-40 bg-zinc-900/50 lg:hidden" @click="sidebarOpen = false"></div>

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" class="fixed inset-y-0 left-0 z-50 flex w-64 shrink-0 flex-col bg-zinc-900 transition-transform duration-300 lg:static lg:translate-x-0">
            <div class="flex h-20 items-center gap-2 px-6">
                <span class="font-display text-xl font-semibold text-white">AURELIA</span>
                <span class="rounded-full bg-white/10 px-2 py-0.5 text-[10px] font-semibold tracking-wide text-zinc-300 uppercase">Admin</span>
            </div>

            <nav class="flex-1 space-y-1 px-4">
                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs(str_replace('.index', '', $item['route']).'*') || request()->routeIs($item['route']) ? 'bg-white text-zinc-900' : 'text-zinc-400 hover:bg-white/5 hover:text-white' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">{!! $icons[$item['icon']] !!}</svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-white/10 p-4">
                <div class="flex items-center gap-3 rounded-xl bg-white/5 px-3.5 py-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-amber-700 text-sm font-semibold text-white">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-semibold text-white">{{ auth()->user()->name ?? 'Admin' }}</p>
                        <p class="truncate text-[11px] text-zinc-400">{{ auth()->user()->email ?? '' }}</p>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="flex h-7 w-7 items-center justify-center rounded-full text-zinc-400 hover:bg-white/10 hover:text-white" aria-label="Logout">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15.5v1.5A2.5 2.5 0 0 0 11.5 19.5h4A2.5 2.5 0 0 0 18 17V7a2.5 2.5 0 0 0-2.5-2.5h-4A2.5 2.5 0 0 0 9 7v1.5" /><path stroke-linecap="round" stroke-linejoin="round" d="M13 12H3.5m0 0 3-3m-3 3 3 3" /></svg>
                        </button>
                    </form>
                </div>
                <a href="{{ route('home') }}" target="_blank" class="mt-3 flex items-center justify-center gap-1.5 rounded-xl px-3 py-2 text-xs font-medium text-zinc-400 hover:bg-white/5 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-4M14 4h6v6M20 4l-9 9" /></svg>
                    View Storefront
                </a>
            </div>
        </aside>

        {{-- Main --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex h-16 items-center gap-4 border-b border-zinc-200 bg-white px-5 lg:px-8">
                <button type="button" @click="sidebarOpen = true" class="flex h-9 w-9 items-center justify-center rounded-lg text-zinc-600 hover:bg-zinc-100 lg:hidden" aria-label="Open sidebar">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" /></svg>
                </button>
                <h1 class="text-base font-semibold text-zinc-900">{{ $heading ?? $title ?? 'Dashboard' }}</h1>
            </header>

            <main class="flex-1 px-5 py-6 lg:px-8 lg:py-8">
                @if (session('success'))
                    <div class="mb-6 flex items-center gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7" /></svg>
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-6 flex items-center gap-2.5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9" /><path stroke-linecap="round" d="M12 8v5M12 16h.01" /></svg>
                        {{ session('error') }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
