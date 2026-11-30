<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <title>@yield('title', 'Admin') — {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        eco: {
                            50: '#f0fdf4', 100: '#dcfce7', 500: '#22c55e',
                            600: '#16a34a', 700: '#15803d', 900: '#14532d'
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
<div class="min-h-screen lg:flex">
    <aside class="hidden w-64 shrink-0 flex-col bg-eco-900 text-eco-50 lg:flex">
        <div class="flex items-center gap-3 px-6 py-5">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10">
                <img src="{{ asset('images/logo-mark.png') }}" alt="" class="h-6 w-6">
            </span>
            <span class="text-lg font-semibold tracking-wide">EcoCycle Admin</span>
        </div>
        <nav class="flex-1 space-y-1 px-3 pb-6 text-sm">
            @php
                $links = [
                    ['admin.dashboard', 'Dashboard', 'M3 12h18M3 6h18M3 18h18'],
                    ['admin.users.index', 'Pengguna', 'M4 7h16M4 12h16M4 17h16'],
                    ['admin.waste-categories.index', 'Kategori Sampah', 'M4 6h16v12H4z'],
                    ['admin.waste-types.index', 'Jenis Sampah', 'M4 4h16v16H4z'],
                    ['admin.processing-methods.index', 'Metode Pengolahan', 'M5 12h14M12 5v14'],
                    ['admin.processing-guides.index', 'Panduan', 'M6 4h12v16H6z'],
                    ['admin.waste-processing-rules.index', 'Aturan Rekomendasi', 'M4 7h16v10H4z'],
                    ['admin.scans.index', 'Riwayat Scan', 'M4 12h16M12 4v16'],
                ];
            @endphp
            @foreach ($links as [$route, $label, $path])
                <a href="{{ route($route) }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 transition {{ request()->routeIs($route) ? 'bg-eco-600 text-white' : 'hover:bg-eco-700/70' }}">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/></svg>
                    {{ $label }}
                </a>
            @endforeach
        </nav>
        <div class="border-t border-white/10 px-6 py-4 text-xs text-eco-100/80">
            {{ auth()->user()->name }}<br>
            <form method="POST" action="{{ route('admin.logout') }}" class="mt-2">
                @csrf
                <button class="text-eco-100 underline hover:text-white">Keluar</button>
            </form>
        </div>
    </aside>

    <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 py-3 lg:px-8">
            <div>
                <div class="flex items-center gap-2">
                    <img src="{{ asset('images/logo-circle.png') }}" alt="" class="h-5 w-5">
                    <p class="text-xs uppercase tracking-widest text-slate-400">EcoCycle</p>
                </div>
                <h1 class="text-lg font-semibold">@yield('title', 'Dashboard Admin')</h1>
            </div>
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <span class="hidden sm:inline">{{ now()->translatedFormat('d M Y H:i') }}</span>
                <a href="{{ route('admin.dashboard') }}" class="rounded-md bg-eco-50 px-3 py-1.5 text-eco-700">Panel</a>
            </div>
        </header>

        <main class="flex-1 p-4 lg:p-8">
            @if (session('success'))
                <div class="mb-4 rounded-lg border border-eco-200 bg-eco-50 px-4 py-3 text-sm text-eco-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
