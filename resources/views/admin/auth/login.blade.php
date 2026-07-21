<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Login &mdash; Aurelia</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22><text y=%2218%22 font-size=%2218%22>🛠️</text></svg>" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-zinc-950 px-4 font-sans antialiased">
    <div class="w-full max-w-sm">
        <div class="mb-8 text-center">
            <span class="font-display text-3xl font-semibold text-white">AURELIA</span>
            <p class="mt-1.5 text-sm text-zinc-400">Admin Panel</p>
        </div>

        <div class="rounded-2xl bg-white p-8 shadow-2xl">
            <h1 class="text-lg font-semibold text-zinc-900">Sign in to your account</h1>
            <p class="mt-1 text-sm text-zinc-500">Enter your admin credentials to continue.</p>

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.attempt') }}" method="POST" class="mt-6 space-y-5">
                @csrf
                <div>
                    <label class="label-field">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@aurelia.test" class="input-field" />
                </div>
                <div>
                    <label class="label-field">Password</label>
                    <input type="password" name="password" required placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;" class="input-field" />
                </div>
                <label class="flex items-center gap-2.5 text-sm text-zinc-600">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900" />
                    Remember me
                </label>
                <button type="submit" class="btn btn-primary w-full">Sign In</button>
            </form>

            <div class="mt-6 rounded-xl bg-zinc-50 p-4 text-xs text-zinc-500">
                <p class="font-medium text-zinc-700">Demo credentials</p>
                <p class="mt-1">admin@aurelia.test &middot; password</p>
            </div>
        </div>

        <p class="mt-6 text-center text-xs text-zinc-500">
            <a href="{{ route('home') }}" class="hover:text-zinc-300">&larr; Back to storefront</a>
        </p>
    </div>
</body>
</html>
