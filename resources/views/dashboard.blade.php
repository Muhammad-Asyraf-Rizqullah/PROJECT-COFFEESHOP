@extends('layouts.app')

@section('content')

<div class="mb-7 flex items-center justify-between">
    <div>
        <p class="text-xs text-stone-500 uppercase tracking-widest mb-1">Selamat datang kembali</p>
        <h1 class="text-2xl font-black text-white tracking-tight">{{ Auth::user()->name ?? 'Kasir' }} 👋</h1>
    </div>
    <a href="{{ route('order.kasir') }}"
       class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-400 text-stone-950 font-bold py-2.5 px-5 rounded-xl text-sm transition shadow-lg shadow-amber-500/20">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
        Order Baru
    </a>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
    <div class="bg-[#111110] border border-stone-800/60 rounded-2xl p-5">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs text-stone-500 font-medium">Omzet Hari Ini</p>
            <div class="w-7 h-7 bg-amber-500/10 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <p class="text-xl font-black text-amber-400 tabular-nums">Rp {{ number_format($totalPenjualanHariIni, 0, ',', '.') }}</p>
    </div>

    <div class="bg-[#111110] border border-stone-800/60 rounded-2xl p-5">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs text-stone-500 font-medium">Order Hari Ini</p>
            <div class="w-7 h-7 bg-blue-500/10 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
        </div>
        <p class="text-xl font-black text-white tabular-nums">{{ $totalOrderHariIni }}</p>
    </div>

    <div class="bg-[#111110] border border-stone-800/60 rounded-2xl p-5">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs text-stone-500 font-medium">Order Selesai</p>
            <div class="w-7 h-7 bg-emerald-500/10 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <p class="text-xl font-black text-emerald-400 tabular-nums">{{ $totalOrderSelesai }}</p>
    </div>

    <div class="bg-[#111110] border border-stone-800/60 rounded-2xl p-5">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs text-stone-500 font-medium">Perlu Restock</p>
            <div class="w-7 h-7 bg-red-500/10 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
        </div>
        <p class="text-xl font-black text-red-400 tabular-nums">{{ $stokMenipis }} <span class="text-sm font-semibold text-stone-500">barang</span></p>
    </div>
</div>

{{-- Chart --}}
<div class="bg-[#111110] border border-stone-800/60 rounded-2xl p-6 mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="font-bold text-white text-sm">Grafik Pendapatan</h2>
            <p class="text-xs text-stone-500 mt-0.5">
                @if($periode === '7hari') 7 hari terakhir
                @elseif($periode === '1bulan') {{ \Carbon\Carbon::today()->startOfMonth()->addMonths($bulanOffset)->translatedFormat('F Y') }}
                @else 12 bulan terakhir @endif
            </p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <div class="flex bg-stone-900 border border-stone-800 rounded-xl p-1 gap-1">
                @foreach(['7hari' => '7 Hari', '1bulan' => '1 Bulan', '12bulan' => '12 Bulan'] as $key => $label)
                    <a href="{{ route('dashboard', ['periode' => $key, 'bulan' => 0]) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ $periode === $key ? 'bg-amber-500 text-stone-950' : 'text-stone-500 hover:text-stone-200' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
            @if($periode !== '7hari')
                <div class="flex items-center gap-1 bg-stone-900 border border-stone-800 rounded-xl p-1">
                    <a href="{{ route('dashboard', ['periode' => $periode, 'bulan' => $bulanOffset - 1]) }}"
                       class="w-7 h-7 flex items-center justify-center rounded-lg text-stone-400 hover:bg-stone-800 hover:text-white transition font-bold text-sm">‹</a>
                    <span class="text-xs text-stone-400 px-2 min-w-max">
                        @if($periode === '1bulan')
                            {{ \Carbon\Carbon::today()->startOfMonth()->addMonths($bulanOffset)->format('M Y') }}
                        @else
                            s/d {{ \Carbon\Carbon::today()->startOfMonth()->addMonths($bulanOffset)->format('M Y') }}
                        @endif
                    </span>
                    <a href="{{ route('dashboard', ['periode' => $periode, 'bulan' => min(0, $bulanOffset + 1)]) }}"
                       class="w-7 h-7 flex items-center justify-center rounded-lg text-stone-400 hover:bg-stone-800 hover:text-white transition font-bold text-sm {{ $bulanOffset >= 0 ? 'opacity-20 pointer-events-none' : '' }}">›</a>
                </div>
            @endif
        </div>
    </div>

    <div class="relative h-56">
        <canvas id="chartPendapatan"></canvas>
    </div>

    <div class="grid grid-cols-3 gap-3 mt-5 pt-5 border-t border-stone-800/60">
        <div>
            <p class="text-[10px] text-stone-600 uppercase tracking-wider mb-1">Total</p>
            <p class="font-bold text-amber-400 text-sm">Rp {{ number_format(array_sum($data), 0, ',', '.') }}</p>
        </div>
        <div>
            <p class="text-[10px] text-stone-600 uppercase tracking-wider mb-1">Rata-rata</p>
            <p class="font-bold text-stone-200 text-sm">Rp {{ number_format(count($data) > 0 ? array_sum($data) / count($data) : 0, 0, ',', '.') }}</p>
        </div>
        <div>
            <p class="text-[10px] text-stone-600 uppercase tracking-wider mb-1">Tertinggi</p>
            <p class="font-bold text-emerald-400 text-sm">Rp {{ number_format(count($data) > 0 ? max($data) : 0, 0, ',', '.') }}</p>
        </div>
    </div>
</div>

{{-- Quick links --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
    <a href="{{ route('transaksi.riwayat') }}"
       class="group bg-[#111110] border border-stone-800/60 hover:border-amber-500/30 rounded-2xl p-5 flex items-center gap-4 transition-all">
        <div class="w-10 h-10 bg-amber-500/10 group-hover:bg-amber-500/20 rounded-xl flex items-center justify-center transition shrink-0">
            <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        <div>
            <p class="font-bold text-stone-200 text-sm">Riwayat Transaksi</p>
            <p class="text-xs text-stone-500 mt-0.5">Lihat semua transaksi</p>
        </div>
    </a>
    <a href="{{ route('stok.gudang') }}"
       class="group bg-[#111110] border border-stone-800/60 hover:border-amber-500/30 rounded-2xl p-5 flex items-center gap-4 transition-all">
        <div class="w-10 h-10 bg-amber-500/10 group-hover:bg-amber-500/20 rounded-xl flex items-center justify-center transition shrink-0">
            <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
        </div>
        <div>
            <p class="font-bold text-stone-200 text-sm">Stok Gudang</p>
            <p class="text-xs {{ $stokMenipis > 0 ? 'text-red-400' : 'text-stone-500' }} mt-0.5">
                {{ $stokMenipis > 0 ? $stokMenipis . ' item perlu restock' : 'Semua stok aman' }}
            </p>
        </div>
    </a>
    <a href="{{ route('menu.index') }}"
       class="group bg-[#111110] border border-stone-800/60 hover:border-amber-500/30 rounded-2xl p-5 flex items-center gap-4 transition-all">
        <div class="w-10 h-10 bg-amber-500/10 group-hover:bg-amber-500/20 rounded-xl flex items-center justify-center transition shrink-0">
            <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </div>
        <div>
            <p class="font-bold text-stone-200 text-sm">Kelola Menu</p>
            <p class="text-xs text-stone-500 mt-0.5">Tambah & edit menu</p>
        </div>
    </a>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    Chart.defaults.color       = '#57534e';
    Chart.defaults.borderColor = '#1c1917';
    Chart.defaults.font.family = 'Inter, sans-serif';

    const labels = @json($labels);
    const data   = @json($data);
    const maxVal = Math.max(...data);

    new Chart(document.getElementById('chartPendapatan'), {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Pendapatan',
                data,
                backgroundColor: data.map(v => v === maxVal && v > 0 ? 'rgba(245,158,11,0.85)' : 'rgba(245,158,11,0.25)'),
                borderColor: data.map(v => v === maxVal && v > 0 ? '#f59e0b' : 'rgba(245,158,11,0.4)'),
                borderWidth: 1,
                borderRadius: 5,
                borderSkipped: false,
            }, {
                type: 'line',
                data,
                borderColor: 'rgba(245,158,11,0.4)',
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
                    backgroundColor: '#1c1917',
                    borderColor: '#44403c',
                    borderWidth: 1,
                    padding: 10,
                    callbacks: {
                        label: ctx => ctx.datasetIndex === 0
                            ? ' Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                            : null,
                        filter: item => item.datasetIndex === 0
                    }
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { maxTicksLimit: 12, font: { size: 11 } } },
                y: {
                    grid: { color: '#1c1917' },
                    ticks: {
                        font: { size: 11 },
                        callback: val => val >= 1000000
                            ? 'Rp ' + (val/1000000).toFixed(1) + 'jt'
                            : 'Rp ' + (val/1000).toFixed(0) + 'k'
                    }
                }
            }
        }
    });
</script>

@endsection