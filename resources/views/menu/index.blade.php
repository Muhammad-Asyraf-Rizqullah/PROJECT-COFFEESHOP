@extends('layouts.app')

@section('content')
    <div class="mb-8 flex justify-between items-end">
        <div>
            <h1 class="text-2xl font-bold text-amber-500">Manajemen Menu</h1>
            <p class="text-sm text-stone-400 mt-1">Kelola menu yang tampil di kasir dan dashboard pelanggan.</p>
        </div>
        <button onclick="document.getElementById('modal-tambah').classList.remove('hidden')" class="bg-amber-600 hover:bg-amber-700 text-stone-950 font-bold py-2 px-4 rounded-xl text-sm transition">+ Tambah Menu Baru</button>
    </div>

    @if(session('success'))
        <div class="bg-emerald-950 border border-emerald-800 text-emerald-400 p-4 rounded-xl text-sm mb-6">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
        @forelse($menus as $menu)
            <div class="bg-stone-900 border border-stone-800 hover:border-amber-500/50 rounded-2xl overflow-hidden transition group">
                <div class="h-32 bg-stone-800 overflow-hidden flex items-center justify-center">
                    @if($menu->gambar)
                        <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    @else
                        <span class="text-4xl text-stone-600">☕</span>
                    @endif
                </div>
                <div class="p-3">
                    <span class="text-[10px] text-stone-500 uppercase tracking-wider">{{ $menu->kategori }}</span>
                    <h3 class="font-bold text-sm text-stone-200 mt-0.5 line-clamp-1">{{ $menu->nama }}</h3>
                    <p class="text-amber-400 font-bold text-sm mt-1">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                    <div class="mt-1">
                        @if($menu->stok > 0)
                            <span class="text-[10px] text-emerald-400 bg-emerald-950 border border-emerald-800 px-2 py-0.5 rounded-full font-bold">Stok: {{ $menu->stok }}</span>
                        @else
                            <span class="text-[10px] text-red-400 bg-red-950 border border-red-800 px-2 py-0.5 rounded-full font-bold">Habis</span>
                        @endif
                    </div>
                    <div class="flex gap-1 mt-3">
                        <a href="{{ route('menu.edit', $menu->id) }}" class="flex-1 text-center bg-blue-900/40 hover:bg-blue-900/70 text-blue-400 py-1.5 rounded-lg text-xs font-bold transition">Edit</a>
                        <form action="{{ route('menu.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Hapus menu ini?')" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-900/40 hover:bg-red-900/70 text-red-400 py-1.5 rounded-lg text-xs font-bold transition">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center text-stone-600 border border-dashed border-stone-800 rounded-2xl">
                <p class="text-3xl mb-3">☕</p>
                <p>Belum ada menu. Klik "+ Tambah Menu Baru" untuk mulai.</p>
            </div>
        @endforelse
    </div>

    <div id="modal-tambah" class="hidden fixed inset-0 bg-black/70 z-50 flex items-center justify-center p-4">
        <div class="bg-stone-900 border border-stone-700 rounded-2xl w-full max-w-lg p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-bold text-amber-500">Tambah Menu Baru</h2>
                <button onclick="document.getElementById('modal-tambah').classList.add('hidden')" class="text-stone-500 hover:text-white text-xl">&times;</button>
            </div>
            <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-stone-400 uppercase mb-2">Gambar Menu</label>
                    <input type="file" name="gambar" accept="image/*" class="w-full bg-stone-950 border border-stone-800 rounded-lg p-3 text-sm text-stone-400 file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-amber-600 file:text-stone-950 hover:file:bg-amber-700 transition">
                    <p class="text-xs text-stone-600 mt-1">JPG/PNG, maks 2MB</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-400 uppercase mb-2">Nama Menu</label>
                    <input type="text" name="nama" required placeholder="Contoh: Kopi Susu Gula Aren" class="w-full bg-stone-950 border border-stone-800 focus:border-amber-600 rounded-lg p-3 text-sm text-white placeholder-stone-600 outline-none transition">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-stone-400 uppercase mb-2">Kategori</label>
                        <select name="kategori" required class="w-full bg-stone-950 border border-stone-800 focus:border-amber-600 rounded-lg p-3 text-sm text-white outline-none transition">
                            <option value="" disabled selected>Pilih...</option>
                            <option value="Coffee">Coffee</option>
                            <option value="Non Coffee">Non Coffee</option>
                            <option value="Snack">Snack</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-stone-400 uppercase mb-2">Harga (Rp)</label>
                        <input type="number" name="harga" required placeholder="25000" min="0" class="w-full bg-stone-950 border border-stone-800 focus:border-amber-600 rounded-lg p-3 text-sm text-white outline-none transition">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-400 uppercase mb-2">Stok Awal</label>
                    <input type="number" name="stok" required placeholder="50" min="0" class="w-full bg-stone-950 border border-stone-800 focus:border-amber-600 rounded-lg p-3 text-sm text-white outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-400 uppercase mb-2">Deskripsi <span class="text-stone-600 normal-case font-normal">(opsional)</span></label>
                    <textarea name="deskripsi" rows="2" placeholder="Deskripsi singkat menu..." class="w-full bg-stone-950 border border-stone-800 focus:border-amber-600 rounded-lg p-3 text-sm text-white placeholder-stone-600 outline-none transition resize-none"></textarea>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('modal-tambah').classList.add('hidden')" class="flex-1 bg-stone-800 hover:bg-stone-700 text-stone-300 font-bold py-2.5 rounded-xl text-sm transition">Batal</button>
                    <button type="submit" class="flex-1 bg-amber-600 hover:bg-amber-700 text-stone-950 font-bold py-2.5 rounded-xl text-sm transition">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>
@endsection