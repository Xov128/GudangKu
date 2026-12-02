@extends('layouts.app')

@section('title', 'Riwayat Nota & Transaksi')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-gray-900 tracking-tight">Riwayat Nota & Transaksi</h1>
            <p class="text-xs text-gray-500 mt-0.5">Daftar arsip nota penjualan, status kasbon pelanggan, dan riwayat laba</p>
        </div>

        <a href="{{ route('penjualan.pos') }}" 
           class="px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl font-extrabold text-xs flex items-center gap-2 shadow-sm transition active:scale-95">
            <i data-lucide="shopping-cart" class="w-4 h-4"></i>
            <span>Buka Kasir Baru</span>
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-cream-200 shadow-sm">
        <form method="GET" action="{{ route('penjualan.history') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 text-xs">
            
            <div class="lg:col-span-2">
                <label class="block font-semibold text-gray-600 mb-1">Cari Nota / Pelanggan</label>
                <div class="relative">
                    <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3.5 top-2.5"></i>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="No nota (cth: GK-20261117-0001) / nama..." 
                           class="w-full pl-9 pr-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-600 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block font-semibold text-gray-600 mb-1">Metode Bayar</label>
                <select name="metode" class="w-full py-2 px-3 border border-gray-300 rounded-xl focus:outline-none bg-white">
                    <option value="Semua">Semua Metode</option>
                    <option value="tunai" {{ request('metode') == 'tunai' ? 'selected' : '' }}>Tunai</option>
                    <option value="qris" {{ request('metode') == 'qris' ? 'selected' : '' }}>QRIS</option>
                    <option value="transfer" {{ request('metode') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                    <option value="kasbon" {{ request('metode') == 'kasbon' ? 'selected' : '' }}>Kasbon (Hutang)</option>
                </select>
            </div>

            <div>
                <label class="block font-semibold text-gray-600 mb-1">Dari Tanggal</label>
                <input type="date" name="tgl_mulai" value="{{ request('tgl_mulai') }}" class="w-full py-2 px-3 border border-gray-300 rounded-xl focus:outline-none bg-white">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2 bg-brand-700 hover:bg-brand-800 text-white font-bold rounded-xl transition">
                    Terapkan
                </button>
                @if(request()->hasAny(['search', 'metode', 'tgl_mulai', 'status_transaksi']))
                    <a href="{{ route('penjualan.history') }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl font-bold">
                        Reset
                    </a>
                @endif
            </div>

        </form>
    </div>

    <!-- Table Transactions -->
    <div class="bg-white rounded-2xl border border-cream-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-200 text-gray-600 uppercase font-bold text-[10px] tracking-wider">
                        <th class="py-3.5 px-4">No. Nota</th>
                        <th class="py-3.5 px-3">Tanggal & Jam</th>
                        <th class="py-3.5 px-3">Pelanggan</th>
                        <th class="py-3.5 px-3">Metode Bayar</th>
                        <th class="py-3.5 px-3">Status</th>
                        <th class="py-3.5 px-4 text-right">Total Belanja</th>
                        <th class="py-3.5 px-4 text-right">Keuntungan</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($penjualans as $p)
                        <tr class="hover:bg-cream-50/60 transition {{ $p->status_transaksi === 'batal' ? 'opacity-60 bg-red-50/20' : '' }}">
                            
                            <!-- No. Nota -->
                            <td class="py-3.5 px-4 font-mono font-bold text-brand-800">
                                <a href="{{ route('penjualan.show', $p->id) }}" class="hover:underline flex items-center gap-1.5">
                                    <i data-lucide="receipt" class="w-3.5 h-3.5 text-gray-400"></i>
                                    <span>{{ $p->no_nota }}</span>
                                </a>
                            </td>

                            <!-- Waktu -->
                            <td class="py-3.5 px-3 text-gray-500 font-medium">
                                <div>{{ $p->tgl_transaksi->translatedFormat('d M Y') }}</div>
                                <div class="text-[10px] text-gray-400">{{ $p->tgl_transaksi->format('H:i') }} WIB</div>
                            </td>

                            <!-- Pelanggan -->
                            <td class="py-3.5 px-3 text-gray-800 font-semibold">
                                {{ $p->nama_pelanggan ?: '-' }}
                            </td>

                            <!-- Metode Bayar -->
                            <td class="py-3.5 px-3">
                                @if($p->metode_bayar === 'tunai')
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[10px]">Tunai</span>
                                @elseif($p->metode_bayar === 'qris')
                                    <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 font-bold text-[10px]">QRIS</span>
                                @elseif($p->metode_bayar === 'transfer')
                                    <span class="px-2 py-0.5 rounded-full bg-purple-100 text-purple-800 font-bold text-[10px]">Transfer</span>
                                @elseif($p->metode_bayar === 'kasbon')
                                    <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-800 font-bold text-[10px]">Kasbon</span>
                                @endif
                            </td>

                            <!-- Status Bayar & Status Transaksi -->
                            <td class="py-3.5 px-3">
                                @if($p->status_transaksi === 'batal')
                                    <span class="px-2 py-0.5 rounded-full bg-gray-200 text-gray-700 font-bold text-[10px]">Dibatalkan</span>
                                @else
                                    @if($p->status_pembayaran === 'lunas')
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-semibold text-[10px]">Lunas</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 font-bold text-[10px]">Belum Lunas</span>
                                    @endif
                                @endif
                            </td>

                            <!-- Total Belanja -->
                            <td class="py-3.5 px-4 text-right font-black text-gray-900 text-sm">
                                Rp {{ number_format($p->total_belanja, 0, ',', '.') }}
                            </td>

                            <!-- Keuntungan -->
                            <td class="py-3.5 px-4 text-right font-bold text-amber-600">
                                @if($p->status_transaksi === 'batal')
                                    <span class="text-gray-400 line-through">Rp {{ number_format($p->total_keuntungan, 0, ',', '.') }}</span>
                                @else
                                    +Rp {{ number_format($p->total_keuntungan, 0, ',', '.') }}
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('penjualan.show', $p->id) }}" 
                                       class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-bold text-[11px] flex items-center gap-1" 
                                       title="Buka / Cetak Nota">
                                        <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                                        <span>Nota</span>
                                    </a>

                                    @if($p->metode_bayar === 'kasbon' && $p->status_pembayaran === 'belum_lunas' && $p->status_transaksi !== 'batal')
                                        <form method="POST" action="{{ route('penjualan.lunas', $p->id) }}" onsubmit="return confirm('Tandai kasbon nota ini sudah LUNAS?')">
                                            @csrf
                                            <button type="submit" class="px-2 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold text-[10px]">
                                                Lunasi
                                            </button>
                                        </form>
                                    @endif

                                    @if($p->status_transaksi !== 'batal')
                                        <form method="POST" action="{{ route('penjualan.cancel', $p->id) }}" onsubmit="return confirm('Batalkan transaksi ini? Stok barang akan dikembalikan ke batch asalnya.')">
                                            @csrf
                                            <button type="submit" class="p-1 hover:bg-red-50 text-gray-400 hover:text-red-600 rounded-lg transition" title="Batalkan Transaksi">
                                                <i data-lucide="ban" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-gray-400">
                                Tidak ada transaksi yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($penjualans->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $penjualans->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
