@extends('layouts.app')

@section('content')

    <header class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold text-amber-500">Dashboard</h1>
            <p class="text-sm text-stone-500 mt-0.5">Selamat datang, {{ Auth::user()->name ?? 'Kasir' }} 👋</p>
        </div>
        <a href="{{ route('order.kasir') }}"
           class="bg-amber-600 hover:bg-amber-700 text-stone-950 font-bold py-2 px-4 rounded-xl text-sm transition">
            + Order Baru
        </a>
    </header>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-stone-900 border border-stone-800 rounded-2xl p-5">
            <p class="text-xs text-stone-500 uppercase tracking-wider mb-2">Omzet Hari Ini</p>
            <p class="text-xl font-black text-amber-400">Rp {{ number_format($totalPenjualanHariIni, 0, ',', '.') }}</p>
        </div>
        <div class="bg-stone-900 border border-stone-800 rounded-2xl p-5">
            <p class="text-xs text-stone-500 uppercase tracking-wider mb-2">Order Hari Ini</p>
            <p class="text-xl font-black text-stone-200">{{ $totalOrderHariIni }}</p>
        </div>
        <div class="bg-stone-900 border border-stone-800 rounded-2xl p-5">
            <p class="text-xs text-stone-500 uppercase tracking-wider mb-2">Total Order Selesai</p>
            <p class="text-xl font-black text-emerald-400">{{ $totalOrderSelesai }}</p>
        </div>
        <div class="bg-stone-900 border border-stone-800 rounded-2xl p-5">
            <p class="text-xs text-stone-500 uppercase tracking-wider mb-2">Stok Perlu Restock</p>
            <p class="text-xl font-black text-red-400">{{ $stokMenipis }} Barang</p>
        </div>
    </div>

    {{-- Chart Pendapatan --}}
    <div class="bg-stone-900 border border-stone-800 rounded-2xl p-6 mb-8">

        {{-- Header chart + kontrol --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="font-bold text-stone-200">Grafik Pendapatan</h2>
                <p class="text-xs text-stone-500 mt-0.5" id="labelPeriode">
                    @if($periode === '7hari') 7 Hari Terakhir
                    @elseif($periode === '1bulan') Bulan: {{ \Carbon\Carbon::today()->startOfMonth()->addMonths($bulanOffset)->format('F Y') }}
                    @else 12 Bulan Terakhir @endif
                </p>
            </div>

            {{-- Tombol periode --}}
            <div class="flex items-center gap-2 flex-wrap">
                <div class="flex bg-stone-800 rounded-xl p-1 gap-1">
                    @foreach(['7hari' => '7 Hari', '1bulan' => '1 Bulan', '12bulan' => '12 Bulan'] as $key => $label)
                        <a href="{{ route('dashboard', ['periode' => $key, 'bulan' => 0]) }}"
                           class="px-3 py-1.5 rounded-lg text-xs font-bold transition
                                  {{ $periode === $key ? 'bg-amber-600 text-stone-950' : 'text-stone-400 hover:text-stone-200' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                {{-- Navigasi geser bulan (hanya muncul untuk mode 1bulan & 12bulan) --}}
                @if($periode !== '7hari')
                    <div class="flex items-center gap-1 bg-stone-800 rounded-xl p-1">
                        <a href="{{ route('dashboard', ['periode' => $periode, 'bulan' => $bulanOffset - 1]) }}"
                           class="w-8 h-8 flex items-center justify-center rounded-lg text-stone-400 hover:bg-stone-700 hover:text-white transition text-sm font-bold">
                            ‹
                        </a>
                        <span class="text-xs text-stone-400 px-2 min-w-max">
                            @if($periode === '1bulan')
                                {{ \Carbon\Carbon::today()->startOfMonth()->addMonths($bulanOffset)->format('M Y') }}
                            @else
                                s/d {{ \Carbon\Carbon::today()->startOfMonth()->addMonths($bulanOffset)->format('M Y') }}
                            @endif
                        </span>
                        <a href="{{ route('dashboard', ['periode' => $periode, 'bulan' => min(0, $bulanOffset + 1)]) }}"
                           class="w-8 h-8 flex items-center justify-center rounded-lg text-stone-400 hover:bg-stone-700 hover:text-white transition text-sm font-bold
                                  {{ $bulanOffset >= 0 ? 'opacity-30 pointer-events-none' : '' }}">
                            ›
                        </a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Canvas chart --}}
        <div class="relative h-64">
            <canvas id="chartPendapatan"></canvas>
        </div>

        {{-- Summary bawah chart --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mt-6 pt-5 border-t border-stone-800">
            <div>
                <p class="text-xs text-stone-500 mb-1">Total Periode Ini</p>
                <p class="font-bold text-amber-400">Rp {{ number_format(array_sum($data), 0, ',', '.') }}</p>
            </div>
            <div>
                <p class="text-xs text-stone-500 mb-1">Rata-rata</p>
                <p class="font-bold text-stone-200">
                    Rp {{ number_format(count($data) > 0 ? array_sum($data) / count($data) : 0, 0, ',', '.') }}
                </p>
            </div>
            <div>
                <p class="text-xs text-stone-500 mb-1">Tertinggi</p>
                <p class="font-bold text-emerald-400">Rp {{ number_format(count($data) > 0 ? max($data) : 0, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    {{-- Quick links --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <a href="{{ route('transaksi.riwayat') }}"
           class="bg-stone-900 border border-stone-800 hover:border-amber-500/40 rounded-2xl p-5 flex items-center gap-4 transition group">
            <div class="w-10 h-10 bg-amber-600/10 rounded-xl flex items-center justify-center text-amber-500 text-lg group-hover:bg-amber-600/20 transition">📊</div>
            <div>
                <p class="font-bold text-stone-200 text-sm">Riwayat Transaksi</p>
                <p class="text-xs text-stone-500">Lihat semua transaksi</p>
            </div>
        </a>
        <a href="{{ route('stok.gudang') }}"
           class="bg-stone-900 border border-stone-800 hover:border-amber-500/40 rounded-2xl p-5 flex items-center gap-4 transition group">
            <div class="w-10 h-10 bg-amber-600/10 rounded-xl flex items-center justify-center text-amber-500 text-lg group-hover:bg-amber-600/20 transition">📦</div>
            <div>
                <p class="font-bold text-stone-200 text-sm">Stok Gudang</p>
                <p class="text-xs text-stone-500 {{ $stokMenipis > 0 ? 'text-red-400' : '' }}">
                    {{ $stokMenipis > 0 ? $stokMenipis . ' item perlu restock' : 'Stok aman' }}
                </p>
            </div>
        </a>
        <a href="{{ route('menu.index') }}"
           class="bg-stone-900 border border-stone-800 hover:border-amber-500/40 rounded-2xl p-5 flex items-center gap-4 transition group">
            <div class="w-10 h-10 bg-amber-600/10 rounded-xl flex items-center justify-center text-amber-500 text-lg group-hover:bg-amber-600/20 transition">☕</div>
            <div>
                <p class="font-bold text-stone-200 text-sm">Kelola Menu</p>
                <p class="text-xs text-stone-500">Tambah & edit menu</p>
            </div>
        </a>
    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        Chart.defaults.color        = '#78716c';
        Chart.defaults.borderColor  = '#292524';
        Chart.defaults.font.family  = 'inherit';

        const labels = @json($labels);
        const data   = @json($data);
        const isPadat = labels.length > 15;

        new Chart(document.getElementById('chartPendapatan'), {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: 'Pendapatan',
                    data,
                    backgroundColor: data.map(v =>
                        v === Math.max(...data) && v > 0
                            ? 'rgba(245,158,11,0.9)'
                            : 'rgba(245,158,11,0.35)'
                    ),
                    borderColor: '#f59e0b',
                    borderWidth: 1,
                    borderRadius: 4,
                    // Overlay line
                }, {
                    type: 'line',
                    label: 'Tren',
                    data,
                    borderColor: 'rgba(245,158,11,0.5)',
                    borderWidth: 1.5,
                    borderDash: [4, 4],
                    pointRadius: 0,
                    tension: 0.4,
                    fill: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => ctx.dataset.type === 'line'
                                ? null
                                : ' Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                        },
                        filter: item => item.dataset.type !== 'line'
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { maxTicksLimit: isPadat ? 12 : 31 }
                    },
                    y: {
                        grid: { color: '#292524' },
                        ticks: {
                            callback: val => 'Rp ' + (val >= 1000000
                                ? (val/1000000).toFixed(1) + 'jt'
                                : (val/1000).toFixed(0) + 'k')
                        }
                    }
                }
            }
        });
    </script>

@endsection