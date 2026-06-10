<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kopijo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #44403c; border-radius: 99px; }
        .nav-link { position: relative; }
        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0; top: 50%;
            transform: translateY(-50%);
            width: 3px; height: 60%;
            background: #f59e0b;
            border-radius: 0 3px 3px 0;
        }
        .grain {
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="bg-[#0c0a09] text-stone-200 antialiased">
<div x-data="{ open: true }" class="flex min-h-screen">

    {{-- Sidebar --}}
    <aside
        x-show="open"
        x-transition:enter="transition-all duration-200"
        x-transition:enter-start="-translate-x-full opacity-0"
        x-transition:enter-end="translate-x-0 opacity-100"
        x-transition:leave="transition-all duration-150"
        x-transition:leave-end="-translate-x-full opacity-0"
        class="fixed lg:static inset-y-0 left-0 z-40 w-60 flex flex-col bg-[#111110] border-r border-stone-800/60 shrink-0"
    >
        {{-- Logo --}}
        <div class="px-6 py-6 border-b border-stone-800/60">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 bg-amber-500 rounded-lg flex items-center justify-center text-stone-950 font-black text-sm">K</div>
                <span class="font-black text-lg tracking-tight text-white">KOPIJO</span>
            </div>
            <p class="text-[10px] text-stone-600 mt-1 tracking-widest uppercase">Point of Sale</p>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 py-5 space-y-0.5 overflow-y-auto">
            @php $r = request()->routeIs(...); @endphp

            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active bg-stone-800/60 text-white' : 'text-stone-400 hover:text-stone-200 hover:bg-stone-800/40' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>

            <a href="{{ route('order.kasir') }}"
               class="nav-link {{ request()->routeIs('order.kasir') ? 'active bg-stone-800/60 text-white' : 'text-stone-400 hover:text-stone-200 hover:bg-stone-800/40' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Order Kasir
            </a>

            <a href="{{ route('menu.index') }}"
               class="nav-link {{ request()->routeIs('menu.*') ? 'active bg-stone-800/60 text-white' : 'text-stone-400 hover:text-stone-200 hover:bg-stone-800/40' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                Kelola Menu
            </a>

            <a href="{{ route('transaksi.riwayat') }}"
               class="nav-link {{ request()->routeIs('transaksi.*') ? 'active bg-stone-800/60 text-white' : 'text-stone-400 hover:text-stone-200 hover:bg-stone-800/40' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Riwayat Transaksi
            </a>

            <a href="{{ route('stok.gudang') }}"
               class="nav-link {{ request()->routeIs('stok.*') ? 'active bg-stone-800/60 text-white' : 'text-stone-400 hover:text-stone-200 hover:bg-stone-800/40' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                Stok Gudang
            </a>
        </nav>

        {{-- User & Logout --}}
        <div class="px-3 py-4 border-t border-stone-800/60">
            <div class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-stone-800/40 mb-2">
                <div class="w-7 h-7 rounded-full bg-amber-500/20 border border-amber-500/30 flex items-center justify-center text-amber-400 text-xs font-bold shrink-0">
                    {{ strtoupper(substr(Auth::user()->name ?? 'K', 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-stone-200 truncate">{{ Auth::user()->name ?? 'Kasir' }}</p>
                    <p class="text-[10px] text-stone-500 truncate">{{ Auth::user()->email ?? '' }}</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-red-400 hover:text-red-300 hover:bg-red-900/20 transition font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Overlay mobile --}}
    <div x-show="open" @click="open = false" class="lg:hidden fixed inset-0 bg-black/50 z-30 backdrop-blur-sm"></div>

    {{-- Main --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Topbar --}}
        <header class="sticky top-0 z-20 flex items-center justify-between px-6 py-3.5 bg-[#0c0a09]/80 backdrop-blur border-b border-stone-800/50">
            <button @click="open = !open"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-stone-400 hover:text-white hover:bg-stone-800 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <div class="flex items-center gap-2">
                <span class="text-xs text-stone-500">{{ now()->isoFormat('dddd, D MMMM Y') }}</span>
            </div>
        </header>

        <main class="flex-1 p-6 lg:p-8 overflow-y-auto">
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>