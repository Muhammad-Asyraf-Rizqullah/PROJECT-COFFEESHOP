<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        // Semua transaksi untuk tabel
        $transaksis = Order::with('items')->latest()->get();

        // Stats ringkasan
        $totalPendapatanHariIni = Order::whereDate('created_at', Carbon::today())
            ->where('status', 'selesai')->sum('total_harga');

        $totalOrderHariIni = Order::whereDate('created_at', Carbon::today())->count();

        $totalPendapatanBulanIni = Order::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->where('status', 'selesai')->sum('total_harga');

        $totalOrderSelesai = Order::where('status', 'selesai')->count();

        // Menu terlaris top 5
        $menuTerlaris = OrderItem::select('nama_menu', DB::raw('SUM(qty) as total_terjual'))
            ->groupBy('nama_menu')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        // Per kategori
        $perKategori = OrderItem::join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->select('menus.kategori', DB::raw('SUM(order_items.subtotal) as total'))
            ->groupBy('menus.kategori')
            ->get();

        return view('transaksi.riwayat', compact(
            'transaksis',
            'totalPendapatanHariIni',
            'totalOrderHariIni',
            'totalPendapatanBulanIni',
            'totalOrderSelesai',
            'menuTerlaris',
            'perKategori'
        ));
    }
}