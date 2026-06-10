<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kopijo - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-stone-950 text-stone-200">
    <div x-data="{ sidebarOpen: true }" class="flex min-h-screen">
        
        <aside x-show="sidebarOpen" class="w-64 bg-stone-900 border-r border-stone-800 p-6 flex flex-col transition-all">
            <h1 class="text-amber-500 font-bold text-xl mb-10">KOPIJO</h1>
            <nav class="space-y-4 flex-1">
                <a href="{{ route('dashboard') }}" class="block p-2 hover:bg-stone-800 rounded">Dashboard</a>
                <a href="{{ route('transaksi.riwayat') }}" class="block p-2 hover:bg-stone-800 rounded">Riwayat Transaksi</a>
                <a href="{{ route('stok.gudang') }}" class="block p-2 hover:bg-stone-800 rounded">Stok Gudang</a>
                <a href="{{ route('order.kasir') }}" class="block p-2 hover:bg-stone-800 rounded">Order Kasir</a>
            </nav>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-red-400 text-sm hover:text-red-300">Logout</button>
            </form>
        </aside>

        <main class="flex-1 p-8">
            <button @click="sidebarOpen = !sidebarOpen" class="mb-6 bg-stone-800 px-3 py-1 rounded text-xs text-stone-400 hover:text-white">
                ☰ Toggle Sidebar
            </button>
            @yield('content')
        </main>
    </div>
</body>
</html>