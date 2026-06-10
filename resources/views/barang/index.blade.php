<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Gudang - Kopijo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-900 text-stone-100 min-h-screen flex flex-col md:flex-row">

    <aside class="w-full md:w-64 bg-stone-950 border-r border-stone-800 p-6 flex flex-col justify-between">
        <div>
            <div class="mb-8 text-center md:text-left">
                <h1 class="text-2xl font-bold tracking-wider text-amber-500">KOPIJO</h1>
                <p class="text-stone-500 text-xs">Panel Kasir Modern</p>
            </div>
            <nav class="space-y-2">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-4 py-3 text-stone-400 hover:bg-stone-900 hover:text-stone-200 rounded-xl font-medium transition">
                    <span>☕</span> <span>Order / Kasir</span>
                </a>
                <a href="{{ route('menu.index') }}" class="flex items-center space-x-3 px-4 py-3 text-stone-400 hover:bg-stone-900 hover:text-stone-200 rounded-xl font-medium transition">
                    <span>📋</span> <span>Daftar Menu</span>
                </a>
                <a href="{{ route('barang.index') }}" class="flex items-center space-x-3 px-4 py-3 bg-amber-600/10 text-amber-500 rounded-xl font-medium transition">
                    <span>📦</span> <span>Stok Gudang</span>
                </a>
                <a href="{{ route('transaksi.index') }}" class="flex items-center space-x-3 px-4 py-3 text-stone-400 hover:bg-stone-900 hover:text-stone-200 rounded-xl font-medium transition">
                    <span>📊</span> <span>Riwayat Transaksi</span>
                </a>
            </nav>
        </div>
        <div class="pt-6 border-t border-stone-800 flex items-center justify-between mt-6 md:mt-0">
            <div>
                <p class="text-sm font-semibold text-stone-300">Asyraf Kasir</p>
                <p class="text-xs text-amber-600 font-medium">Role: Kasir</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-stone-500 hover:text-red-400 transition" title="Log Out">🚪</button>
            </form>
        </div>
    </aside>

    <main class="flex-1 p-6 md:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-bold text-stone-200">Stok Logistik & Gudang</h2>
                <p class="text-stone-500 text-sm mt-0.5">Pantau dan kelola persediaan stok bahan baku Kopijo.</p>
            </div>
            <a href="#" class="inline-block px-5 py-2.5 bg-amber-600 hover:bg-amber-500 text-stone-950 font-bold rounded-xl transition duration-200 text-sm">
                + Tambah Stok Barang
            </a>
        </div>

        <div class="bg-stone-950/40 border border-stone-800 rounded-2xl overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-stone-950 border-b border-stone-800 text-stone-400 text-xs font-semibold uppercase tracking-wider">
                            <th class="p-4">Nama Barang</th>
                            <th class="p-4">Kode Barang</th>
                            <th class="p-4">Jumlah Stok</th>
                            <th class="p-4">Satuan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-800/60 text-sm">
                        @forelse($barangs as $barang)
                        <tr class="hover:bg-stone-900/30 transition">
                            <td class="p-4 font-medium text-stone-200">{{ $barang->nama_barang ?? $barang->nama }}</td>
                            <td class="p-4 text-stone-500">{{ $barang->kode_barang ?? '-' }}</td>
                            <td class="p-4 font-semibold {{ ($barang->stok ?? 0) < 10 ? 'text-red-400' : 'text-emerald-400' }}">
                                {{ $barang->stok ?? 0 }}
                            </td>
                            <td class="p-4 text-stone-400">{{ $barang->satuan ?? 'Pcs' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-12 text-stone-500">
                                <p class="font-medium">Gudang kosong atau belum ada data logistik.</p>
                                <p class="text-xs text-stone-600 mt-1">Gunakan form tambah untuk memasukkan item inventaris.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>