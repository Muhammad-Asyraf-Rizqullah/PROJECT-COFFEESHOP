@extends('layouts.app')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-amber-500">Tambah Barang Baru</h1>
        <p class="text-sm text-stone-400 mt-1">Masukkan detail inventaris baru ke dalam sistem.</p>
    </div>

    <div class="bg-stone-900 rounded-xl border border-stone-800 p-6 max-w-2xl">
        <form action="{{ route('stok.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            
            <div>
                <label class="block text-xs font-bold text-stone-400 uppercase mb-2">Upload Gambar Barang</label>
                <input type="file" name="gambar" accept="image/*" class="w-full bg-stone-950 border border-stone-800 rounded-lg p-3 text-sm text-white focus:outline-none focus:border-amber-600 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-amber-600 file:text-stone-950 hover:file:bg-amber-700 transition">
                <p class="text-xs text-stone-500 mt-2">*Format: JPG, PNG. Maksimal 2MB.</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-400 uppercase mb-2">Nama Barang</label>
                <input type="text" name="nama_barang" required placeholder="Contoh: Kopi Arabica Gayo" class="w-full bg-stone-950 border border-stone-800 rounded-lg p-3 text-sm text-white focus:outline-none focus:border-amber-600 placeholder-stone-600">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-stone-400 uppercase mb-2">Harga Barang (Rp)</label>
                    <input type="number" name="harga" required placeholder="Contoh: 50000" class="w-full bg-stone-950 border border-stone-800 rounded-lg p-3 text-sm text-white focus:outline-none focus:border-amber-600 placeholder-stone-600">
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-400 uppercase mb-2">Kategori Barang</label>
                    <select name="kategori" required class="w-full bg-stone-950 border border-stone-800 rounded-lg p-3 text-sm text-white focus:outline-none focus:border-amber-600">
                        <option value="" disabled selected>Pilih Kategori...</option>
                        <option value="Biji Kopi">Biji Kopi</option>
                        <option value="Susu & Sirup">Susu & Sirup</option>
                        <option value="Kemasan">Kemasan</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-400 uppercase mb-2">Jumlah Stok Awal</label>
                <input type="number" name="stok" required placeholder="Contoh: 10" class="w-full bg-stone-950 border border-stone-800 rounded-lg p-3 text-sm text-white focus:outline-none focus:border-amber-600 placeholder-stone-600">
            </div>

            <div class="pt-4 flex justify-end space-x-3">
                <a href="{{ route('stok.gudang') }}" class="bg-stone-800 hover:bg-stone-700 text-stone-300 font-bold py-2.5 px-5 rounded-lg text-sm transition">Batal</a>
                <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-stone-950 font-bold py-2.5 px-5 rounded-lg text-sm transition">
                    Simpan Barang
                </button>
            </div>
        </form>
    </div>
@endsection