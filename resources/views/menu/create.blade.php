<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu Baru - Kopijo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-900 text-stone-100 min-h-screen flex flex-col md:flex-row">

    <aside class="w-full md:w-64 bg-stone-950 border-r border-stone-800 p-6 flex flex-col justify-between">
        </aside>

    <main class="flex-1 p-6 md:p-8 max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('menu.index') }}" class="text-amber-500 text-sm hover:underline">← Kembali ke Daftar Menu</a>
            <h2 class="text-2xl font-bold text-stone-200 mt-2">Tambah Menu Produk Baru</h2>
            <p class="text-stone-500 text-sm">Masukkan detail produk kopi atau makanan ringan Kopijo.</p>
        </div>

        <div class="bg-stone-950/40 border border-stone-800 rounded-2xl p-6 shadow-xl">
            <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-stone-400 mb-1">Nama Menu / Produk</label>
                    <input type="text" name="nama_menu" required placeholder="Contoh: Es Kopi Susu Gula Aren" 
                           class="w-full bg-stone-900 border border-stone-800 rounded-xl px-4 py-2.5 text-stone-200 placeholder-stone-600 focus:outline-none focus:border-amber-500 transition text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-400 mb-1">Foto Produk</label>
                    <input type="file" name="foto" accept="image/*" 
                           class="w-full bg-stone-900 border border-stone-800 rounded-xl px-4 py-2.5 text-stone-200 placeholder-stone-600 focus:outline-none focus:border-amber-500 transition text-sm file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-stone-800 file:text-stone-300 hover:file:bg-stone-700">
                    <p class="text-stone-600 text-xs mt-1">Format: JPG, PNG, WEBP (Max 2MB)</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-stone-400 mb-1">Harga (Rp)</label>
                        <input type="number" name="harga" required placeholder="18000" 
                               class="w-full bg-stone-900 border border-stone-800 rounded-xl px-4 py-2.5 text-stone-200 placeholder-stone-600 focus:outline-none focus:border-amber-500 transition text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-stone-400 mb-1">Stok Awal</label>
                        <input type="number" name="stok" required placeholder="50" 
                               class="w-full bg-stone-900 border border-stone-800 rounded-xl px-4 py-2.5 text-stone-200 placeholder-stone-600 focus:outline-none focus:border-amber-500 transition text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-400 mb-1">Kategori Menu</label>
                    <select name="kategori" required 
                            class="w-full bg-stone-900 border border-stone-800 rounded-xl px-4 py-2.5 text-stone-300 focus:outline-none focus:border-amber-500 transition text-sm">
                        <option value="coffee">Coffee</option>
                        <option value="non-coffee">Non-Coffee</option>
                        <option value="snack">Snack</option>
                    </select>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3 bg-amber-600 hover:bg-amber-500 text-stone-950 font-bold rounded-xl transition duration-200 shadow-lg shadow-amber-600/10">
                        Simpan Produk ke Database
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>