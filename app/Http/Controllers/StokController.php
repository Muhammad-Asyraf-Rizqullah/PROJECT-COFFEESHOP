<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class StokController extends Controller
{
    // Tampilan Utama Tabel Stok
    public function index()
    {
        $barangs = Barang::all();
        return view('stok.gudang', compact('barangs'));
    }

    // Tampilan Form Tambah Barang
    public function create()
    {
        return view('stok.create');
    }

    // Proses Simpan Data Barang Baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok'        => 'required|integer|min:0',
            'harga'       => 'required|numeric|min:0',
            'kategori'    => 'required|string',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('gambar')) {
            $imagePath = $request->file('gambar')->store('stok_gambar', 'public');
        }

        Barang::create([
            'nama'         => $request->nama_barang, // Disesuaikan dengan kolom 'nama' di database
            'stok'         => $request->stok,
            'harga'        => $request->harga,
            'kategori'     => $request->kategori,
            'gambar'       => $imagePath,
            'stok_minimum' => $request->stok_minimum ?? 5,
        ]);

        return redirect()->route('stok.gudang')->with('success', 'Barang berhasil ditambahkan!');
    }

    // Tampilan Form Edit Barang
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('stok.edit', compact('barang'));
    }

    // Proses Update Data Barang
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok'        => 'required|integer|min:0',
            'harga'       => 'required|numeric|min:0',
            'kategori'    => 'required|string',
        ]);

        $barang = Barang::findOrFail($id);
        
        $data = [
            'nama'         => $request->nama_barang,
            'stok'         => $request->stok,
            'harga'        => $request->harga,
            'kategori'     => $request->kategori,
            'stok_minimum' => $request->stok_minimum ?? 5,
        ];

        // Update gambar jika ada file baru
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('stok_gambar', 'public');
        }

        $barang->update($data);

        return redirect()->route('stok.gudang')->with('success', 'Data stok berhasil diperbarui!');
    }

    // Proses Hapus Data Barang
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('stok.gudang')->with('success', 'Barang berhasil dihapus!');
    }
}