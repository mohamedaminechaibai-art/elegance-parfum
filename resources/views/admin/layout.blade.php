<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — Élysée</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-[#f7f6f4] antialiased">
    <header class="border-b border-black/10 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-6 px-6 py-4">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="font-display text-xl tracking-[0.26em]">ÉLYSÉE <span class="text-[10px] uppercase tracking-[0.2em] text-black/40">Admin</span></a>

                @auth
                    <nav class="flex items-center gap-6 text-[10px] uppercase tracking-[0.22em] text-black/45">
                        <a href="{{ route('admin.dashboard') }}"
                           class="transition-colors hover:text-black {{ request()->routeIs('admin.dashboard') ? 'text-black' : '' }}">Orders and products</a>
                        <a href="{{ route('admin.statistics') }}"
                           class="transition-colors hover:text-black {{ request()->routeIs('admin.statistics') ? 'text-black' : '' }}">Statistics</a>
                    </nav>
                @endauth
            </div>

            @auth
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="rounded-full border border-black/20 px-5 py-2 text-[10px] uppercase tracking-[0.22em] transition-colors hover:border-black/50">
                        Log out
                    </button>
                </form>
            @endauth
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-6 py-10">
        @if (session('error'))
            <p class="mb-6 rounded-sm border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</p>
        @endif

        @if (session('success'))
            <p class="mb-6 rounded-sm border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-sm border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-disc pl-4">
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
