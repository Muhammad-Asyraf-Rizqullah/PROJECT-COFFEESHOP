@extends('layouts.app')

@section('content')
    <div class="mb-8 flex justify-between items-end">
        <div>
            <h1 class="text-2xl font-bold text-amber-500">Stok Gudang</h1>
            <p class="text-sm text-stone-400 mt-1">Pantau ketersediaan bahan baku dan barang Kopijo.</p>
        </div>
        <a href="{{ route('stok.create') }}" class="bg-amber-600 hover:bg-amber-700 text-stone-950 font-bold py-2 px-4 rounded-xl text-sm transition shadow-lg shadow-amber-900/20 inline-block">
            + Tambah Barang Baru
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-950 border border-emerald-800 text-emerald-400 p-4 rounded-xl text-sm mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-stone-900 rounded-xl border border-stone-800 p-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead>
                    <tr class="text-stone-500 border-b border-stone-800 uppercase text-xs tracking-wider">
                        <th class="pb-4 px-3 font-semibold">No</th>
                        <th class="pb-4 px-3 font-semibold">Gambar</th>
                        <th class="pb-4 px-3 font-semibold">Nama Barang</th>
                        <th class="pb-4 px-3 font-semibold">Kategori</th>
                        <th class="pb-4 px-3 font-semibold">Sisa Stok</th>
                        <th class="pb-4 px-3 font-semibold">Status</th>
                        <th class="pb-4 px-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-stone-300">
                    @forelse($barangs ?? [] as $index => $barang)
                        <tr class="border-b border-stone-800 hover:bg-stone-800/50 transition">
                            <td class="py-4 px-3">{{ $index + 1 }}</td>
                            <td class="py-4 px-3">
                                @if($barang->gambar)
                                    <img src="{{ asset('storage/' . $barang->gambar) }}"
                                         alt="{{ $barang->nama }}"
                                         class="w-12 h-12 object-cover rounded-lg border border-stone-700">
                                @else
                                    <div class="w-12 h-12 rounded-lg bg-stone-800 border border-stone-700 flex items-center justify-center text-stone-600 text-xs">
                                        N/A
                                    </div>
                                @endif
                            </td>
                            {{-- FIX: pakai $barang->nama bukan $barang->nama_barang --}}
                            <td class="py-4 px-3 font-bold text-stone-200">{{ $barang->nama }}</td>
                            <td class="py-4 px-3 text-stone-400">{{ $barang->kategori ?? '-' }}</td>
                            <td class="py-4 px-3 font-medium">{{ $barang->stok }}</td>
                            <td class="py-4 px-3">
                                @if($barang->stok <= ($barang->stok_minimum ?? 5))
                                    <span class="px-3 py-1 text-xs rounded-full font-bold bg-red-950 text-red-400 border border-red-800/50">
                                        Menipis
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs rounded-full font-bold bg-emerald-950 text-emerald-400 border border-emerald-800/50">
                                        Aman
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-3 text-right flex justify-end space-x-2">
                                <a href="{{ route('stok.edit', $barang->id) }}" class="bg-blue-900/40 hover:bg-blue-900/70 text-blue-400 px-3 py-1.5 rounded-lg text-xs font-bold transition">
                                    Edit
                                </a>
                                <form action="{{ route('stok.destroy', $barang->id) }}" method="POST" onsubmit="return confirm('Hapus barang ini?');" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-900/40 hover:bg-red-900/70 text-red-400 px-3 py-1.5 rounded-lg text-xs font-bold transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-stone-500">
                                <div class="flex flex-col items-center justify-center space-y-2">
                                    <span class="text-3xl">📦</span>
                                    <p>Data inventaris stok belum ditambahkan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection