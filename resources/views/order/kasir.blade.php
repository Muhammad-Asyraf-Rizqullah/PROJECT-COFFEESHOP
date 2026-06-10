@extends('layouts.app')

@section('content')
    <div class="mb-6 flex justify-between items-end">
        <div>
            <h1 class="text-2xl font-bold text-amber-500">Order Kasir</h1>
            <p class="text-sm text-stone-400 mt-1">Sistem Point of Sale (POS) Kopijo.</p>
        </div>
        <a href="{{ route('menu.index') }}"
           class="bg-stone-800 hover:bg-stone-700 text-stone-300 font-bold py-2 px-4 rounded-xl text-sm transition">
            + Kelola Menu
        </a>
    </div>

    <div class="flex flex-col lg:flex-row gap-6">

        {{-- Kiri: Pilih Menu --}}
        <div class="w-full lg:w-2/3 bg-stone-900 rounded-xl border border-stone-800 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-stone-200">Pilih Menu</h2>
                <div class="flex gap-2 flex-wrap">
                    <button onclick="filterMenu('semua')"
                            class="filter-btn active-filter px-3 py-1 rounded-full text-xs font-bold transition">Semua</button>
                    <button onclick="filterMenu('Coffee')"
                            class="filter-btn px-3 py-1 rounded-full text-xs font-bold bg-stone-800 text-stone-400 hover:bg-stone-700 transition">Coffee</button>
                    <button onclick="filterMenu('Non Coffee')"
                            class="filter-btn px-3 py-1 rounded-full text-xs font-bold bg-stone-800 text-stone-400 hover:bg-stone-700 transition">Non Coffee</button>
                    <button onclick="filterMenu('Snack')"
                            class="filter-btn px-3 py-1 rounded-full text-xs font-bold bg-stone-800 text-stone-400 hover:bg-stone-700 transition">Snack</button>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-4" id="menu-grid">
                @forelse($menus as $menu)
                    <div class="menu-card bg-stone-950 border border-stone-800 hover:border-amber-600/70 p-4 rounded-xl cursor-pointer transition group"
                         data-kategori="{{ $menu->kategori }}"
                         data-id="{{ $menu->id }}"
                         data-nama="{{ $menu->nama }}"
                         data-harga="{{ $menu->harga }}"
                         onclick="tambahKeKeranjang(this)">
                        <div class="w-full h-28 bg-stone-900 rounded-lg mb-3 overflow-hidden flex items-center justify-center">
                            {{-- FIX: pakai $menu->gambar bukan $menu->foto --}}
                            @if($menu->gambar)
                                <img src="{{ asset('storage/' . $menu->gambar) }}"
                                     alt="{{ $menu->nama }}"
                                     class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                            @else
                                <span class="text-3xl text-stone-600">☕</span>
                            @endif
                        </div>
                        <h3 class="font-bold text-sm text-stone-200 line-clamp-1">{{ $menu->nama }}</h3>
                        <p class="text-stone-500 text-[10px] mt-0.5">{{ $menu->kategori }}</p>
                        <p class="text-amber-500 font-bold text-xs mt-1">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                        @if($menu->stok <= 0)
                            <span class="text-[10px] text-red-400 font-bold">Stok habis</span>
                        @endif
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center text-stone-500 border border-dashed border-stone-700 rounded-xl">
                        <p class="text-3xl mb-2">☕</p>
                        <p class="mb-2">Belum ada menu yang didaftarkan.</p>
                        <a href="{{ route('menu.index') }}" class="text-amber-500 text-xs hover:underline">+ Tambah Menu Sekarang</a>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Kanan: Keranjang --}}
        <div class="w-full lg:w-1/3 bg-stone-900 rounded-xl border border-stone-800 p-6 flex flex-col sticky top-6 h-fit">
            <h2 class="font-bold text-stone-200 mb-4 pb-4 border-b border-stone-800">Detail Pesanan</h2>

            <div id="keranjang-kosong" class="py-10 text-center text-stone-600 text-sm">
                <p class="text-2xl mb-2">🛒</p>
                <p>Keranjang masih kosong.<br>Pilih menu di samping.</p>
            </div>

            <div id="keranjang-items" class="flex-1 space-y-2 mb-4 hidden max-h-64 overflow-y-auto pr-1"></div>

            <div class="border-t border-stone-800 pt-4 space-y-2 mt-2">
                <div class="flex justify-between text-sm">
                    <span class="text-stone-400">Subtotal</span>
                    <span class="text-stone-200 font-bold" id="subtotal">Rp 0</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-stone-400">Pajak (10%)</span>
                    <span class="text-stone-200 font-bold" id="pajak">Rp 0</span>
                </div>
                <div class="flex justify-between text-lg font-bold pt-2 border-t border-stone-800">
                    <span class="text-amber-500">Total</span>
                    <span class="text-amber-500" id="total">Rp 0</span>
                </div>

                <button id="btn-bayar" onclick="prosesBayar()"
                        class="w-full bg-amber-600 hover:bg-amber-700 disabled:bg-stone-700 disabled:text-stone-500 disabled:cursor-not-allowed text-stone-950 font-bold py-3 rounded-xl text-sm mt-2 transition" disabled>
                    Proses Pembayaran
                </button>
                <button onclick="resetKeranjang()"
                        class="w-full bg-stone-800 hover:bg-stone-700 text-stone-400 font-bold py-2 rounded-xl text-xs transition">
                    Reset Pesanan
                </button>
            </div>
        </div>
    </div>

<style>
.active-filter { background: #d97706; color: #0c0a09; }
#keranjang-items::-webkit-scrollbar { width: 4px; }
#keranjang-items::-webkit-scrollbar-track { background: transparent; }
#keranjang-items::-webkit-scrollbar-thumb { background: #44403c; border-radius: 4px; }
</style>

<script>
let keranjang = {};

function formatRp(angka) {
    return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
}

function tambahKeKeranjang(el) {
    const id    = el.dataset.id;
    const nama  = el.dataset.nama;
    const harga = parseFloat(el.dataset.harga);

    if (!keranjang[id]) {
        keranjang[id] = { nama, harga, qty: 0 };
    }
    keranjang[id].qty++;
    renderKeranjang();
}

function ubahQty(id, delta) {
    if (!keranjang[id]) return;
    keranjang[id].qty += delta;
    if (keranjang[id].qty <= 0) delete keranjang[id];
    renderKeranjang();
}

function renderKeranjang() {
    const items    = document.getElementById('keranjang-items');
    const kosong   = document.getElementById('keranjang-kosong');
    const btnBayar = document.getElementById('btn-bayar');
    const keys     = Object.keys(keranjang);

    if (keys.length === 0) {
        items.classList.add('hidden');
        kosong.classList.remove('hidden');
        btnBayar.disabled = true;
        updateTotal(0);
        return;
    }

    kosong.classList.add('hidden');
    items.classList.remove('hidden');
    btnBayar.disabled = false;

    let subtotal = 0;
    items.innerHTML = keys.map(id => {
        const item = keranjang[id];
        const total = item.harga * item.qty;
        subtotal += total;
        return `
            <div class="flex items-center justify-between bg-stone-950 rounded-xl px-3 py-2.5">
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-bold text-stone-200 truncate">${item.nama}</p>
                    <p class="text-[10px] text-amber-500">${formatRp(item.harga)}</p>
                </div>
                <div class="flex items-center gap-2 ml-2 shrink-0">
                    <button onclick="ubahQty('${id}', -1)"
                            class="w-6 h-6 bg-stone-800 hover:bg-red-900/50 text-stone-300 hover:text-red-400 rounded-lg text-sm font-bold transition flex items-center justify-center">−</button>
                    <span class="text-sm font-bold text-stone-200 min-w-[20px] text-center">${item.qty}</span>
                    <button onclick="ubahQty('${id}', 1)"
                            class="w-6 h-6 bg-stone-800 hover:bg-amber-600 text-stone-300 hover:text-stone-950 rounded-lg text-sm font-bold transition flex items-center justify-center">+</button>
                </div>
            </div>`;
    }).join('');

    updateTotal(subtotal);
}

function updateTotal(subtotal) {
    const pajak = subtotal * 0.1;
    const total  = subtotal + pajak;
    document.getElementById('subtotal').textContent = formatRp(subtotal);
    document.getElementById('pajak').textContent    = formatRp(pajak);
    document.getElementById('total').textContent    = formatRp(total);
}

function resetKeranjang() {
    keranjang = {};
    renderKeranjang();
}

function prosesBayar() {
    alert('Fitur pembayaran akan segera diintegrasikan!');
}

function filterMenu(kategori) {
    document.querySelectorAll('.menu-card').forEach(card => {
        const cocok = kategori === 'semua' || card.dataset.kategori === kategori;
        card.style.display = cocok ? '' : 'none';
    });
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.className = 'filter-btn px-3 py-1 rounded-full text-xs font-bold bg-stone-800 text-stone-400 hover:bg-stone-700 transition';
    });
    event.target.className = 'filter-btn active-filter px-3 py-1 rounded-full text-xs font-bold transition';
}
</script>
@endsection