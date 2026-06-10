@extends('layouts.app')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-amber-500">Edit Menu</h1>
        <p class="text-sm text-stone-400 mt-1">Perbarui informasi menu.</p>
    </div>

    @if($errors->any())
        <div class="bg-red-950 border border-red-800 text-red-400 p-4 rounded-xl text-sm mb-6">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div class="bg-stone-900 rounded-xl border border-stone-800 p-6 max-w-lg">
        <form action="{{ route('menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Gambar saat ini --}}
            @if($menu->gambar)
                <div>
                    <label class="block text-xs font-bold text-stone-400 uppercase mb-2">Gambar Saat Ini</label>
                    <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama }}"
                         class="w-28 h-28 object-cover rounded-xl border border-stone-700">
                </div>
            @endif

            <div>
                <label class="block text-xs font-bold text-stone-400 uppercase mb-2">{{ $menu->gambar ? 'Ganti Gambar' : 'Upload Gambar' }}</label>
                <input type="file" name="gambar" accept="image/*"
                       class="w-full bg-stone-950 border border-stone-800 rounded-lg p-3 text-sm text-stone-400
                              file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0
                              file:text-xs file:font-bold file:bg-amber-600 file:text-stone-950 hover:file:bg-amber-700 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-400 uppercase mb-2">Nama Menu</label>
                <input type="text" name="nama" value="{{ old('nama', $menu->nama) }}" required
                       class="w-full bg-stone-950 border border-stone-800 focus:border-amber-600 rounded-lg p-3 text-sm text-white outline-none transition">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-stone-400 uppercase mb-2">Kategori</label>
                    <select name="kategori" required
                            class="w-full bg-stone-950 border border-stone-800 focus:border-amber-600 rounded-lg p-3 text-sm text-white outline-none transition">
                        @foreach(['Coffee', 'Non Coffee', 'Snack'] as $kat)
                            <option value="{{ $kat }}" {{ old('kategori', $menu->kategori) == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-400 uppercase mb-2">Harga (Rp)</label>
                    <input type="number" name="harga" value="{{ old('harga', $menu->harga) }}" required min="0"
                           class="w-full bg-stone-950 border border-stone-800 focus:border-amber-600 rounded-lg p-3 text-sm text-white outline-none transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-400 uppercase mb-2">Stok</label>
                <input type="number" name="stok" value="{{ old('stok', $menu->stok) }}" required min="0"
                       class="w-full bg-stone-950 border border-stone-800 focus:border-amber-600 rounded-lg p-3 text-sm text-white outline-none transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-400 uppercase mb-2">Deskripsi <span class="text-stone-600 normal-case font-normal">(opsional)</span></label>
                <textarea name="deskripsi" rows="2"
                          class="w-full bg-stone-950 border border-stone-800 focus:border-amber-600 rounded-lg p-3 text-sm text-white outline-none transition resize-none">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('menu.index') }}"
                   class="flex-1 text-center bg-stone-800 hover:bg-stone-700 text-stone-300 font-bold py-2.5 rounded-xl text-sm transition">
                    Batal
                </a>
                <button type="submit"
                        class="flex-1 bg-amber-600 hover:bg-amber-700 text-stone-950 font-bold py-2.5 rounded-xl text-sm transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection