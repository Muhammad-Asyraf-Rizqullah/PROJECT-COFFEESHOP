@extends('layouts.app')

@section('content')

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-amber-500">Riwayat Transaksi</h1>
        <p class="text-sm text-stone-400 mt-1">Analitik penjualan dan rekap transaksi Kopijo.</p>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-stone-900 border border-stone-800 rounded-2xl p-5">
            <p class="text-xs text-stone-500 uppercase tracking-wider mb-2">Pendapatan Hari Ini</p>
            <p class="text-2xl font-black text-amber-400">Rp {{ number_format($totalPendapatanHariIni, 0, ',', '.') }}</p>
        </div>
        <div class="bg-stone-900 border border-stone-800 rounded-2xl p-5">
            <p class="text-xs text-stone-500 uppercase tracking-wider mb-2">Order Hari Ini</p>
            <p class="text-2xl font-black text-stone-200">{{ $totalOrderHariIni }}</p>
        </div>
        <div class="bg-stone-900 border border-stone-800 rounded-2xl p-5">
            <p class="text-xs text-stone-500 uppercase tracking-wider mb-2">Pendapatan Bulan Ini</p>
            <p class="text-2xl font-black text-emerald-400">Rp {{ number_format($totalPendapatanBulanIni, 0, ',', '.') }}</p>
        </div>
        <div class="bg-stone-900 border border-stone-800 rounded-2xl p-5">
            <p class="text-xs text-stone-500 uppercase tracking-wider mb-2">Total Order Selesai</p>
            <p class="text-2xl font-black text-stone-200">{{ $totalOrderSelesai }}</p>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

        {{-- Chart Menu Terlaris --}}
        <div class="lg:col-span-2 bg-stone-900 border border-stone-800 rounded-2xl p-6">
            <h2 class="font-bold text-stone-200 mb-1">Menu Terlaris</h2>
            <p class="text-xs text-stone-500 mb-4">Top 5 menu berdasarkan jumlah terjual</p>
            <div class="relative h-52">
                <canvas id="chartTerlaris"></canvas>
            </div>
        </div>

        {{-- Chart Per Kategori --}}
        <div class="bg-stone-900 border border-stone-800 rounded-2xl p-6">
            <h2 class="font-bold text-stone-200 mb-1">Per Kategori</h2>
            <p class="text-xs text-stone-500 mb-4">Berdasarkan total nilai penjualan</p>
            <div class="relative h-52 flex items-center justify-center">
                <canvas id="chartKategori"></canvas>
            </div>
        </div>

    </div>

    {{-- Tabel Riwayat --}}
    <div class="bg-stone-900 border border-stone-800 rounded-2xl p-6">
        <h2 class="font-bold text-stone-200 mb-4">Daftar Transaksi</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead>
                    <tr class="text-stone-500 border-b border-stone-800 uppercase text-xs tracking-wider">
                        <th class="pb-4 px-3 font-semibold">No</th>
                        <th class="pb-4 px-3 font-semibold">Kode Order</th>
                        <th class="pb-4 px-3 font-semibold">Waktu</th>
                        <th class="pb-4 px-3 font-semibold">Item</th>
                        <th class="pb-4 px-3 font-semibold">Total</th>
                        <th class="pb-4 px-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="text-stone-300">
                    @forelse($transaksis as $index => $transaksi)
                        <tr class="border-b border-stone-800 hover:bg-stone-800/50 transition">
                            <td class="py-4 px-3 text-stone-500">{{ $index + 1 }}</td>
                            <td class="py-4 px-3 font-bold text-amber-500">{{ $transaksi->kode_order }}</td>
                            <td class="py-4 px-3 text-stone-400">
                                {{ \Carbon\Carbon::parse($transaksi->created_at)->format('d M Y, H:i') }}
                            </td>
                            <td class="py-4 px-3 text-stone-400">{{ $transaksi->items->count() }} item</td>
                            <td class="py-4 px-3 font-bold text-stone-200">
                                Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-3">
                                @if($transaksi->status == 'selesai')
                                    <span class="px-3 py-1 text-xs rounded-full font-bold bg-emerald-950 text-emerald-400 border border-emerald-800/50">Selesai</span>
                                @elseif($transaksi->status == 'batal')
                                    <span class="px-3 py-1 text-xs rounded-full font-bold bg-red-950 text-red-400 border border-red-800/50">Batal</span>
                                @else
                                    <span class="px-3 py-1 text-xs rounded-full font-bold bg-stone-800 text-stone-400 border border-stone-700">Pending</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-stone-500">
                                <p class="text-3xl mb-2">📊</p>
                                <p>Belum ada data transaksi.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        Chart.defaults.color       = '#78716c';
        Chart.defaults.borderColor = '#292524';
        Chart.defaults.font.family = 'inherit';

        const menuTerlaris = @json($menuTerlaris);
        const perKategori  = @json($perKategori);

        // Chart Menu Terlaris (Bar horizontal)
        new Chart(document.getElementById('chartTerlaris'), {
            type: 'bar',
            data: {
                labels: menuTerlaris.map(m => m.nama_menu),
                datasets: [{
                    label: 'Terjual',
                    data: menuTerlaris.map(m => m.total_terjual),
                    backgroundColor: [
                        'rgba(245,158,11,0.85)',
                        'rgba(245,158,11,0.65)',
                        'rgba(245,158,11,0.5)',
                        'rgba(245,158,11,0.35)',
                        'rgba(245,158,11,0.2)',
                    ],
                    borderColor: '#f59e0b',
                    borderWidth: 1,
                    borderRadius: 6,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { color: '#292524' }, ticks: { stepSize: 1 } },
                    y: { grid: { display: false } }
                }
            }
        });

        // Chart Per Kategori (Doughnut)
        const warna = ['#f59e0b','#10b981','#6366f1','#f43f5e','#06b6d4'];
        new Chart(document.getElementById('chartKategori'), {
            type: 'doughnut',
            data: {
                labels: perKategori.map(k => k.kategori ?? 'Lainnya'),
                datasets: [{
                    data: perKategori.map(k => parseFloat(k.total)),
                    backgroundColor: warna.slice(0, perKategori.length),
                    borderWidth: 2,
                    borderColor: '#1c1917',
                    hoverOffset: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 12, boxWidth: 10 } },
                    tooltip: {
                        callbacks: { label: ctx => ' Rp ' + ctx.parsed.toLocaleString('id-ID') }
                    }
                }
            }
        });
    </script>

@endsection