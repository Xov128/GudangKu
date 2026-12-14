@extends('layouts.app')

@section('title', 'Stok Barang & Batch FEFO')

@section('content')
<div class="space-y-6">

    <!-- Header & Action Buttons -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-gray-900 tracking-tight">Manajemen Stok Barang</h1>
            <p class="text-xs text-gray-500 mt-0.5">Sistem pelacakan batch FEFO (First Expired First Out) & WAC (Weighted Average Cost)</p>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('barang.logs') }}" 
               class="px-3.5 py-2.5 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 rounded-xl font-bold text-xs flex items-center gap-1.5 shadow-sm transition">
                <i data-lucide="history" class="w-4 h-4 text-gray-500"></i>
                <span>Log Restock</span>
            </a>

            <button onclick="openTambahModal()" 
                    class="px-4 py-2.5 bg-brand-700 hover:bg-brand-800 text-white rounded-xl font-extrabold text-xs flex items-center gap-2 shadow-md shadow-brand-700/20 transition active:scale-95">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Barang Baru</span>
            </button>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-cream-200 shadow-sm flex flex-col md:flex-row gap-3 items-center justify-between">
        <form method="GET" action="{{ route('barang.index') }}" class="w-full md:w-auto flex-1 flex flex-col sm:flex-row gap-2.5">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3.5 top-3"></i>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Cari nama barang atau kode (cth: Indomie, BRG-001)..." 
                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-brand-600 focus:outline-none">
            </div>

            <div class="w-full sm:w-44">
                <select name="kategori" onchange="this.form.submit()" 
                        class="w-full py-2 px-3 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-brand-600 focus:outline-none bg-white">
                    <option value="Semua">Semua Kategori</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="px-4 py-2 bg-gray-900 text-white font-bold text-xs rounded-xl hover:bg-gray-800 transition">
                Filter
            </button>
            @if(request()->hasAny(['search', 'kategori', 'status']))
                <a href="{{ route('barang.index') }}" class="px-3 py-2 bg-gray-100 text-gray-600 font-semibold text-xs rounded-xl hover:bg-gray-200 text-center">
                    Reset
                </a>
            @endif
        </form>

        <!-- Status Filter Pill -->
        <div class="flex items-center gap-1.5 self-start md:self-auto text-xs">
            <a href="{{ route('barang.index', array_merge(request()->except('status'), ['status' => 'semua'])) }}" 
               class="px-3 py-1.5 rounded-lg font-bold {{ !request('status') || request('status') === 'semua' ? 'bg-brand-700 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                Semua
            </a>
            <a href="{{ route('barang.index', array_merge(request()->except('status'), ['status' => 'menipis'])) }}" 
               class="px-3 py-1.5 rounded-lg font-bold flex items-center gap-1 {{ request('status') === 'menipis' ? 'bg-red-600 text-white' : 'bg-red-50 text-red-700 hover:bg-red-100' }}">
                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                Stok Menipis
            </a>
        </div>
    </div>

<<<<<<< HEAD
    <!-- Peringatan Kebijakan Hapus Barang -->
    <div class="bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 rounded-2xl flex items-start gap-2.5 text-sm shadow-sm">
        <i data-lucide="info" class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5"></i>
        <p>
            <strong>Perhatian:</strong> Barang yang <strong>sudah pernah terjual di kasir (ada riwayat transaksi)</strong> tidak bisa dihapus lagi demi menjaga keutuhan nota dan laporan keuangan warung Anda.
        </p>
    </div>

=======
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
    <!-- Products Table -->
    <div class="bg-white rounded-2xl border border-cream-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-200 text-gray-600 uppercase font-bold text-[10px] tracking-wider">
                        <th class="py-3.5 px-4">Barang</th>
                        <th class="py-3.5 px-3">Konversi Satuan</th>
                        <th class="py-3.5 px-3 text-right">Modal Rata-rata (WAC)</th>
                        <th class="py-3.5 px-3 text-right">Harga Jual Ecer</th>
                        <th class="py-3.5 px-3 text-center">Stok Total</th>
                        <th class="py-3.5 px-4 text-center">Batch Aktif (FEFO)</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($barangs as $barang)
                        @php
                            $isMenipis = $barang->stok_total <= $barang->min_stok;
                            $margin = $barang->harga_jual - $barang->average_cost;
                            $marginPersen = $barang->average_cost > 0 ? round(($margin / $barang->average_cost) * 100, 1) : 0;
                        @endphp
                        <tr class="hover:bg-cream-50/60 transition group">
                            
                            <!-- Kolom Barang -->
                            <td class="py-4 px-4">
                                <div class="font-extrabold text-gray-900 text-sm group-hover:text-brand-700 transition-colors">
                                    {{ $barang->nama }}
                                </div>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="px-1.5 py-0.5 bg-gray-100 text-gray-600 rounded text-[10px] font-mono font-bold">
                                        {{ $barang->kode }}
                                    </span>
                                    <span class="text-gray-400 text-[11px]">&bull;</span>
                                    <span class="text-gray-500 text-[11px] font-medium">{{ $barang->kategori }}</span>
                                </div>
                            </td>

                            <!-- Konversi Satuan -->
                            <td class="py-4 px-3 text-gray-600">
                                <span class="font-bold text-gray-800">1 {{ $barang->satuan_beli }}</span> = 
                                <span class="font-extrabold text-brand-700">{{ $barang->konversi_qty }} {{ $barang->satuan_jual }}</span>
                                @if($barang->keterangan)
                                    <p class="text-[10px] text-gray-400 mt-0.5">{{ Str::limit($barang->keterangan, 30) }}</p>
                                @endif
                            </td>

                            <!-- Modal Rata-rata (WAC) -->
                            <td class="py-4 px-3 text-right">
                                <div class="font-bold text-gray-700">
                                    Rp {{ number_format($barang->average_cost, 0, ',', '.') }}
                                </div>
                                <span class="text-[10px] text-gray-400 block">per {{ $barang->satuan_jual }}</span>
                            </td>

                            <!-- Harga Jual & Margin -->
                            <td class="py-4 px-3 text-right">
                                <div class="font-black text-emerald-700 text-sm">
                                    Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}
                                </div>
                                <span class="text-[10px] text-amber-600 font-semibold block">
                                    Untung +Rp {{ number_format($margin, 0, ',', '.') }} ({{ $marginPersen }}%)
                                </span>
                            </td>

                            <!-- Total Stok & Status Badge -->
                            <td class="py-4 px-3 text-center">
                                <div class="inline-flex flex-col items-center">
                                    <span class="text-base font-black {{ $isMenipis ? 'text-red-600' : 'text-gray-900' }}">
                                        {{ $barang->stok_total }}
                                    </span>
                                    <span class="text-[10px] font-semibold text-gray-500">{{ $barang->satuan_jual }}</span>
                                    @if($isMenipis)
                                        <span class="mt-1 px-2 py-0.5 bg-red-100 text-red-800 rounded-full font-bold text-[9px] uppercase tracking-wider">
                                            Menipis (&le; {{ $barang->min_stok }})
                                        </span>
                                    @else
                                        <span class="mt-1 px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full font-semibold text-[9px]">
                                            Aman
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Batch Aktif & Expired Badge -->
                            <td class="py-4 px-4 text-center">
                                @if($barang->activeBatches->isEmpty())
                                    <span class="text-red-500 text-[11px] font-semibold italic">Stok Habis</span>
                                @else
                                    <div class="space-y-1">
                                        @foreach($barang->activeBatches->take(2) as $batch)
                                            <div class="inline-flex items-center gap-1.5 px-2 py-1 rounded-lg border text-[11px] {{ $batch->expired_class }}">
                                                <span class="font-bold">{{ $batch->qty_sisa }} {{ $barang->satuan_jual }}</span>
                                                <span>&bull;</span>
                                                <span>{{ $batch->status_expired }}</span>
                                            </div>
                                        @endforeach
                                        @if($barang->activeBatches->count() > 2)
                                            <span class="text-[10px] text-gray-400 block font-medium">
                                                +{{ $barang->activeBatches->count() - 2 }} batch lainnya
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="py-4 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <!-- Tombol Restock -->
<<<<<<< HEAD
                                    <button onclick="openRestockModal({{ $barang->id }}, '{{ addslashes($barang->nama) }}', '{{ addslashes($barang->satuan_beli) }}', '{{ addslashes($barang->satuan_jual) }}', {{ $barang->konversi_qty }}, {{ $barang->average_cost }}, {{ $barang->stok_total }})" 
                                            class="px-2.5 py-1.5 bg-amber-500 hover:bg-amber-600 text-white rounded-lg font-bold text-xs flex items-center gap-1 shadow-sm transition">
=======
                                    <button onclick="openRestockModal({{ $barang->id }}, '{{ addslashes($barang->nama) }}', '{{ $barang->satuan_beli }}', '{{ $barang->satuan_jual }}', {{ $barang->konversi_qty }}, {{ $barang->average_cost }})" 
                                            class="px-2.5 py-1.5 bg-amber-500 hover:bg-amber-600 text-white rounded-lg font-bold text-[11px] flex items-center gap-1 shadow-sm transition">
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                                        <i data-lucide="package-plus" class="w-3.5 h-3.5"></i>
                                        <span>Restock</span>
                                    </button>

                                    <!-- Tombol Edit -->
                                    <button onclick="openEditModal({{ json_encode($barang) }})" 
                                            class="p-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition" 
                                            title="Edit Barang">
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                    </button>

                                    <!-- Tombol Hapus -->
<<<<<<< HEAD
                                    @if(($barang->penjualan_items_count ?? 0) > 0)
                                        <button type="button"
                                                onclick="peringatanTidakBisaHapus('{{ addslashes($barang->nama) }}', {{ $barang->penjualan_items_count }})"
                                                class="p-1.5 bg-amber-50 hover:bg-amber-100 text-amber-600 rounded-lg transition cursor-not-allowed border border-amber-200"
                                                title="Tidak bisa dihapus karena sudah ada {{ $barang->penjualan_items_count }} transaksi penjualan">
                                            <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                                        </button>
                                    @else
                                        <form method="POST" action="{{ route('barang.destroy', $barang->id) }}" 
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang {{ addslashes($barang->nama) }}?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 bg-gray-100 hover:bg-red-50 text-gray-500 hover:text-red-600 rounded-lg transition" title="Hapus Barang">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    @endif
=======
                                    <form method="POST" action="{{ route('barang.destroy', $barang->id) }}" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 bg-gray-100 hover:bg-red-50 text-gray-500 hover:text-red-600 rounded-lg transition" title="Hapus Barang">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-400">
                                <i data-lucide="package-search" class="w-12 h-12 mx-auto mb-2 opacity-40"></i>
                                Tidak ada data barang yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($barangs->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $barangs->links() }}
            </div>
        @endif
    </div>

</div>

<!-- Modal 1: Tambah Barang Baru (Bahasa Ramah UMKM / Warung) -->
<div id="modalTambah" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl w-full max-w-2xl max-h-[92vh] flex flex-col shadow-2xl overflow-hidden my-auto animate-in fade-in zoom-in-95 duration-200">
        <!-- Header Sticky -->
        <div class="p-4 sm:p-5 bg-brand-800 text-white flex items-center justify-between flex-shrink-0">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center text-amber-400">
                    <i data-lucide="plus-circle" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-base">Tambah Barang Dagangan Baru</h3>
                    <p class="text-xs text-brand-200">Atur cara beli grosir & harga jual eceran di warung</p>
                </div>
            </div>
            <button type="button" onclick="closeTambahModal()" class="text-white/80 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('barang.store') }}" class="flex flex-col flex-1 overflow-hidden">
            @csrf
            
            <!-- Scrollable Body -->
            <div class="p-4 sm:p-6 space-y-4 text-xs overflow-y-auto flex-1">
<<<<<<< HEAD
                <datalist id="kategoriOptions">
                    <option value="Sembako">
                    <option value="Makanan">
                    <option value="Minuman">
                    <option value="Mie Instan">
                    <option value="Snack">
                    <option value="Rokok">
                    <option value="Obat-obatan">
                    <option value="Perlengkapan Rumah Tangga">
                    <option value="Perawatan Tubuh">
                    <option value="Bumbu Dapur">
                    <option value="Produk Kebersihan">
                    <option value="Alat Tulis">
                </datalist>

                <datalist id="satuanBeliOptions">
                    <option value="Dus">
                    <option value="Karton">
                    <option value="Slop">
                    <option value="Bal">
                    <option value="Karung">
                    <option value="Pack">
                    <option value="Lusin">
                    <option value="Kg">
                    <option value="Liter">
                    <option value="Papan">
                </datalist>

                <datalist id="satuanJualOptions">
                    <option value="Pcs">
                    <option value="Bungkus">
                    <option value="Sachet">
                    <option value="Botol">
                    <option value="Kaleng">
                    <option value="Keping">
                    <option value="Butir">
                    <option value="Gram">
                    <option value="Kg">
                    <option value="Ml">
                    <option value="Liter">
                </datalist>

=======
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Kode / Barcode Barang *</label>
                        <input type="text" name="kode" required placeholder="cth: BRG-001 atau scan barcode" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-600 focus:outline-none uppercase font-mono font-bold">
                        <span class="text-[10px] text-gray-400">Bisa diisi kode singkat atau scan barcode kemasan</span>
                    </div>
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Kategori Barang *</label>
<<<<<<< HEAD
                        <input type="text" name="kategori" required placeholder="cth: Sembako, Mie, Rokok, Minuman" list="kategoriOptions"
=======
                        <input type="text" name="kategori" required placeholder="cth: Sembako, Mie, Rokok, Minuman" 
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-600 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-gray-700 mb-1">Nama Barang Dagangan *</label>
                    <input type="text" id="tambahNama" name="nama" required placeholder="cth: Indomie Goreng Spesial 85g / Minyak Bimoli 1L" 
                           oninput="hitungSimulasiTambah()"
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-600 focus:outline-none font-bold text-sm text-gray-900">
                </div>

                <!-- Kotak Penjelasan Konversi Satuan Ramah UMKM -->
                <div class="bg-amber-50/80 p-4 rounded-xl border border-amber-300 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="font-extrabold text-amber-950 text-xs flex items-center gap-1.5">
                            <i data-lucide="scale" class="w-4 h-4 text-amber-700"></i>
                            Aturan Kemasan: Beli Grosir &rarr; Dijual Ecer
                        </span>
                        <span class="text-[10px] text-amber-800 bg-amber-200/70 px-2 py-0.5 rounded-full font-bold">Wajib diisi</span>
                    </div>
                    <p class="text-[11px] text-amber-900 leading-relaxed">
                        Tentukan kemasan saat Anda beli kulakan, isinya berapa, dan nama satuan saat Anda jual ke pelanggan warung.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                        <div>
                            <label class="block text-gray-700 mb-1 font-bold text-[11px]">1. Beli Grosir Per Apa?</label>
                            <input type="text" id="tambahSatuanBeli" name="satuan_beli" required placeholder="cth: Dus / Slop / Karung" 
                                   value="Dus"
<<<<<<< HEAD
                                   list="satuanBeliOptions"
=======
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                                   oninput="hitungSimulasiTambah()"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-xl bg-white focus:outline-none font-medium">
                            <span class="text-[9px] text-gray-500">Wadah saat beli di agen</span>
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-1 font-bold text-[11px]">2. 1 Dus Isinya Berapa?</label>
                            <input type="number" id="tambahKonversi" name="konversi_qty" value="40" min="1" required 
                                   oninput="hitungSimulasiTambah()"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-xl bg-white focus:outline-none font-black text-center text-sm text-brand-800">
                            <span class="text-[9px] text-gray-500">Jumlah isi ecer di dalamnya</span>
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-1 font-bold text-[11px]">3. Dijual Ecer Per Apa?</label>
                            <input type="text" id="tambahSatuanJual" name="satuan_jual" required placeholder="cth: Bungkus / Pcs / Kg" 
                                   value="Bungkus"
<<<<<<< HEAD
                                   list="satuanJualOptions"
=======
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                                   oninput="hitungSimulasiTambah()"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-xl bg-white focus:outline-none font-medium">
                            <span class="text-[9px] text-gray-500">Nama satuan saat kasir</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">
                            Harga Jual ke Pembeli (Rp) *
                        </label>
                        <input type="number" id="tambahHargaJual" name="harga_jual" required min="0" placeholder="cth: 3500" 
                               oninput="hitungSimulasiTambah()"
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-600 focus:outline-none font-black text-sm text-emerald-700">
                        <span class="text-[10px] text-gray-500">Harga yang ditagih ke pembeli per bungkus/pcs</span>
                    </div>
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">
                            Batas Peringatan Habis (Ecer)
                        </label>
                        <input type="number" name="min_stok" value="10" min="0" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-600 focus:outline-none font-bold">
                        <span class="text-[10px] text-gray-500">Tanda merah jika sisa di warung &le; angka ini</span>
                    </div>
                </div>

                <!-- Stok Awal yang Ada di Warung Saat Ini -->
<<<<<<< HEAD
                <div class="border-t border-gray-200 pt-3 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <span class="font-bold text-gray-800 flex items-center gap-1.5">
                            <i data-lucide="package-check" class="w-4 h-4 text-brand-700"></i>
                            Punya Stok di Warung Sekarang? (Opsional)
                        </span>
                        <!-- Pilihan Mode Input: Grosir vs Eceran -->
                        <div class="inline-flex rounded-xl bg-gray-100 p-1 border border-gray-200 self-start sm:self-auto">
                            <label class="cursor-pointer">
                                <input type="radio" name="stok_awal_mode" value="grosir" checked onchange="hitungSimulasiTambah()" class="peer sr-only">
                                <span id="pillTambahGrosir" class="block px-3 py-1 rounded-lg text-xs font-bold text-gray-600 peer-checked:bg-brand-700 peer-checked:text-white transition">
                                    Grosir (Dus)
                                </span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="stok_awal_mode" value="eceran" onchange="hitungSimulasiTambah()" class="peer sr-only">
                                <span id="pillTambahEceran" class="block px-3 py-1 rounded-lg text-xs font-bold text-gray-600 peer-checked:bg-amber-600 peer-checked:text-white transition">
                                    Eceran (Bungkus)
                                </span>
                            </label>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label id="lblStokAwal" class="block text-gray-600 mb-1 font-semibold">Jumlah Dus yang Ada</label>
=======
                <div class="border-t border-gray-200 pt-3 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-gray-800 flex items-center gap-1.5">
                            <i data-lucide="package-check" class="w-4 h-4 text-brand-700"></i>
                            Punya Stok di Warung Sekarang? (Boleh dikosongkan)
                        </span>
                        <span class="text-[10px] text-gray-400">Opsional</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label id="lblStokAwal" class="block text-gray-600 mb-1 font-semibold">Jumlah Kulakan yang Ada</label>
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                            <input type="number" id="tambahStokAwalBeli" name="stok_awal_beli" min="0" placeholder="cth: 2" 
                                   oninput="hitungSimulasiTambah()"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-xl bg-white font-bold">
                        </div>
                        <div>
<<<<<<< HEAD
                            <label id="lblHargaBeliAwal" class="block text-gray-600 mb-1 font-semibold">Total Modal Stok Awal (Rp)</label>
=======
                            <label class="block text-gray-600 mb-1 font-semibold">Total Uang Kulakan (Rp)</label>
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                            <input type="number" id="tambahHargaBeliAwal" name="harga_beli_awal" min="0" placeholder="cth: 220000" 
                                   oninput="hitungSimulasiTambah()"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-xl bg-white font-bold">
                        </div>
                        <div>
                            <label class="block text-gray-600 mb-1 font-semibold">Tgl Expired (Jika ada)</label>
                            <input type="date" name="tgl_expired_awal" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-xl bg-white">
                        </div>
                    </div>
                </div>

                <!-- KOTAK SIMULASI HITUNGAN OTOMATIS LIVE (Khusus UMKM) -->
                <div id="kotakSimulasiTambah" class="bg-emerald-50 border border-emerald-300 rounded-xl p-3.5 space-y-1.5 text-xs text-emerald-950">
                    <div class="flex items-center justify-between font-bold text-[11px] text-emerald-800 pb-1 border-b border-emerald-200">
                        <span class="flex items-center gap-1">
                            <i data-lucide="calculator" class="w-3.5 h-3.5 text-emerald-700"></i>
                            Kalkulasi Otomatis Sistem Gudang Ku:
                        </span>
                        <span class="text-[10px] font-semibold text-emerald-600">Dihitung otomatis saat isi form</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 pt-1">
                        <div class="bg-white/80 p-2 rounded-lg border border-emerald-200">
                            <span class="text-[10px] text-gray-500 block">Total Stok Siap Jual:</span>
                            <span id="previewTotalStok" class="font-black text-gray-900 text-sm">0 Bungkus</span>
                        </div>
                        <div class="bg-white/80 p-2 rounded-lg border border-emerald-200">
                            <span class="text-[10px] text-gray-500 block">Modal Bersih per Ecer:</span>
                            <span id="previewModalEcer" class="font-black text-brand-800 text-sm">Rp 0 / Bungkus</span>
                        </div>
                        <div class="bg-white/80 p-2 rounded-lg border border-emerald-200">
                            <span class="text-[10px] text-gray-500 block">Untung Bersih per Ecer:</span>
                            <span id="previewUntungEcer" class="font-black text-amber-600 text-sm">+Rp 0</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sticky Footer Actions -->
            <div class="flex justify-end gap-2 p-3 sm:p-4 bg-gray-50 border-t border-gray-100 flex-shrink-0">
                <button type="button" onclick="closeTambahModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-bold">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-brand-700 hover:bg-brand-800 text-white rounded-xl font-extrabold shadow-md flex items-center gap-1.5">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Simpan Barang Dagangan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Restock Barang (Kulakan Baru & Hitung Modal Otomatis) -->
<div id="modalRestock" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl w-full max-w-lg max-h-[92vh] flex flex-col shadow-2xl overflow-hidden my-auto animate-in fade-in zoom-in-95 duration-200">
        <!-- Sticky Header -->
        <div class="p-4 sm:p-5 bg-amber-600 text-white flex items-center justify-between flex-shrink-0">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center text-white">
                    <i data-lucide="package-plus" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-base">Kulakan Tambah Stok (Restock)</h3>
                    <p class="text-xs text-amber-100">Modal rata-rata & urutan expired dihitung otomatis</p>
                </div>
            </div>
            <button type="button" onclick="closeRestockModal()" class="text-white/80 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form id="formRestock" method="POST" action="" class="flex flex-col flex-1 overflow-hidden">
            @csrf
            
            <!-- Scrollable Body -->
            <div class="p-4 sm:p-6 space-y-4 text-xs overflow-y-auto flex-1">
                <div class="bg-amber-50 p-3.5 rounded-xl border border-amber-300">
                    <h4 id="restockNamaBarang" class="font-black text-gray-900 text-sm"></h4>
                    <p id="restockInfoKonversi" class="text-gray-600 mt-0.5 text-xs"></p>
                    <p id="restockCurrentAvg" class="text-amber-900 font-bold mt-1 text-[11px]"></p>
                </div>

<<<<<<< HEAD
                <!-- Pilihan Mode Restock: Grosir vs Eceran -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-gray-50 p-3 rounded-xl border border-gray-200">
                    <span class="font-bold text-gray-700">Cara Masuk Stok:</span>
                    <div class="inline-flex rounded-xl bg-white p-1 border border-gray-200 self-start sm:self-auto">
                        <label class="cursor-pointer">
                            <input type="radio" name="mode_input" id="restockModeGrosir" value="grosir" checked onchange="updateRestockModeUI()" class="peer sr-only">
                            <span id="pillRestockGrosir" class="block px-3 py-1.5 rounded-lg text-xs font-bold text-gray-600 peer-checked:bg-brand-700 peer-checked:text-white transition">
                                Grosir
                            </span>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="mode_input" id="restockModeEceran" value="eceran" onchange="updateRestockModeUI()" class="peer sr-only">
                            <span id="pillRestockEceran" class="block px-3 py-1.5 rounded-lg text-xs font-bold text-gray-600 peer-checked:bg-amber-600 peer-checked:text-white transition">
                                Eceran
                            </span>
                        </label>
                    </div>
                </div>

=======
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label id="lblQtyBeli" class="block font-bold text-gray-700 mb-1">Jumlah Kulakan Baru *</label>
                        <input type="number" id="inpQtyBeli" name="qty_beli" min="1" required placeholder="cth: 2" 
                               oninput="calcWacSimulation()"
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:outline-none font-bold text-sm">
<<<<<<< HEAD
                        <span id="hintQtyBeli" class="text-xs text-gray-500">Jumlah dus/kemasan grosir yang dibeli</span>
=======
                        <span class="text-[10px] text-gray-400">Jumlah dus/kemasan grosir yang dibeli</span>
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                    </div>
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Total Uang Kulakan (Rp) *</label>
                        <input type="number" id="inpTotalHargaBeli" name="total_harga_beli" min="0" required placeholder="cth: 230000" 
                               oninput="calcWacSimulation()"
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:outline-none font-bold text-sm">
<<<<<<< HEAD
                        <span class="text-xs text-gray-500">Total modal yang Anda bayarkan untuk jumlah di kiri</span>
=======
                        <span class="text-[10px] text-gray-400">Total modal yang Anda bayarkan ke agen</span>
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                    </div>
                </div>

                <!-- Preview Kalkulasi Otomatis -->
                <div id="boxWacSimulasi" class="p-3.5 bg-emerald-50 border border-emerald-300 rounded-xl space-y-1.5 text-[11px] text-emerald-950 hidden">
                    <span class="font-bold text-emerald-800 block text-xs">Hitungan Otomatis Sistem:</span>
                    <div class="flex justify-between font-semibold">
                        <span>Tambahan Stok Eceran:</span>
                        <span id="simulDiterima" class="font-bold text-brand-700">0</span>
                    </div>
                    <div class="flex justify-between font-semibold">
                        <span>Modal Kulakan Batch Ini:</span>
                        <span id="simulBatchCost" class="font-bold text-gray-900">Rp 0 / unit</span>
                    </div>
                    <div class="flex justify-between font-bold text-amber-900 pt-1.5 border-t border-emerald-200">
                        <span>Modal Rata-rata Gabungan Baru (WAC):</span>
                        <span id="simulNewWac" class="text-sm">Rp 0 / unit</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Tanggal Kedaluwarsa (Expired)</label>
                        <input type="date" name="tgl_expired" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:outline-none">
                        <span class="text-[10px] text-gray-400">Biar kasir otomatis prioritaskan jual batch ini lebih dulu</span>
                    </div>
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Nama Agen / Toko Grosir</label>
                        <input type="text" name="supplier" placeholder="cth: Agen Sembako Makmur" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:outline-none">
                        <span class="text-[10px] text-gray-400">Catatan tempat Anda kulakan</span>
                    </div>
                </div>
            </div>

            <!-- Sticky Footer Actions -->
            <div class="flex justify-end gap-2 p-3 sm:p-4 bg-gray-50 border-t border-gray-100 flex-shrink-0">
                <button type="button" onclick="closeRestockModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-bold">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl font-extrabold shadow-md">
                    Simpan Kulakan Baru
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 3: Edit Barang -->
<div id="modalEdit" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl w-full max-w-lg max-h-[92vh] flex flex-col shadow-2xl overflow-hidden my-auto animate-in fade-in zoom-in-95 duration-200">
        <!-- Sticky Header -->
        <div class="p-4 sm:p-5 bg-gray-900 text-white flex items-center justify-between flex-shrink-0">
            <h3 class="font-extrabold text-base">Edit Data Barang</h3>
            <button type="button" onclick="closeEditModal()" class="text-white/80 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form id="formEdit" method="POST" action="" class="flex flex-col flex-1 overflow-hidden">
            @csrf
            @method('PUT')
            
            <!-- Scrollable Body -->
            <div class="p-4 sm:p-6 space-y-4 text-xs overflow-y-auto flex-1">
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Nama Barang *</label>
                    <input type="text" id="editNama" name="nama" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-xl font-bold text-sm">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Kategori *</label>
<<<<<<< HEAD
                        <input type="text" id="editKategori" name="kategori" required list="kategoriOptions"
=======
                        <input type="text" id="editKategori" name="kategori" required 
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl">
                    </div>
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Harga Jual Eceran (Rp) *</label>
                        <input type="number" id="editHargaJual" name="harga_jual" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl font-bold text-emerald-700">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-gray-600 mb-1 font-semibold">Satuan Beli</label>
<<<<<<< HEAD
                        <input type="text" id="editSatuanBeli" name="satuan_beli" required list="satuanBeliOptions" class="w-full px-3 py-2 border border-gray-300 rounded-xl">
=======
                        <input type="text" id="editSatuanBeli" name="satuan_beli" required class="w-full px-3 py-2 border border-gray-300 rounded-xl">
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                    </div>
                    <div>
                        <label class="block text-gray-600 mb-1 font-semibold">Konversi</label>
                        <input type="number" id="editKonversi" name="konversi_qty" min="1" required class="w-full px-3 py-2 border border-gray-300 rounded-xl text-center font-bold">
                    </div>
                    <div>
                        <label class="block text-gray-600 mb-1 font-semibold">Satuan Jual</label>
<<<<<<< HEAD
                        <input type="text" id="editSatuanJual" name="satuan_jual" required list="satuanJualOptions" class="w-full px-3 py-2 border border-gray-300 rounded-xl">
=======
                        <input type="text" id="editSatuanJual" name="satuan_jual" required class="w-full px-3 py-2 border border-gray-300 rounded-xl">
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Batas Minimum Peringatan</label>
                        <input type="number" id="editMinStok" name="min_stok" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-xl">
                    </div>
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Keterangan Tambahan</label>
                        <input type="text" id="editKeterangan" name="keterangan" class="w-full px-3 py-2 border border-gray-300 rounded-xl">
                    </div>
                </div>
            </div>

            <!-- Sticky Footer Actions -->
            <div class="flex justify-end gap-2 p-3 sm:p-4 bg-gray-50 border-t border-gray-100 flex-shrink-0">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-bold">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-gray-900 hover:bg-black text-white rounded-xl font-extrabold shadow-md">
                    Perbarui Data
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Global variable for restock modal calculation
    let currentBarang = null;

<<<<<<< HEAD
    function peringatanTidakBisaHapus(nama, jumlahTrx) {
        alert(
            `⚠️ PERINGATAN: Barang "${nama}" TIDAK BISA DIHAPUS!\n\n` +
            `Barang ini sudah tercatat dalam ${jumlahTrx} transaksi penjualan di kasir.\n` +
            `Untuk menjaga keutuhan nota pelanggan dan laporan keuangan warung, barang yang sudah memiliki transaksi tidak dapat dihapus lagi.`
        );
    }

=======
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
    function openTambahModal() {
        document.getElementById('modalTambah').classList.remove('hidden');
        hitungSimulasiTambah();
    }
    function closeTambahModal() {
        document.getElementById('modalTambah').classList.add('hidden');
    }

    function hitungSimulasiTambah() {
        const konversi = parseFloat(document.getElementById('tambahKonversi').value) || 1;
        const satuanBeli = document.getElementById('tambahSatuanBeli').value.trim() || 'Dus';
        const satuanJual = document.getElementById('tambahSatuanJual').value.trim() || 'Bungkus';
        const hargaJual = parseFloat(document.getElementById('tambahHargaJual').value) || 0;
        const stokBeli = parseFloat(document.getElementById('tambahStokAwalBeli').value) || 0;
        const totalModalBeli = parseFloat(document.getElementById('tambahHargaBeliAwal').value) || 0;
<<<<<<< HEAD
        const modeEl = document.querySelector('input[name="stok_awal_mode"]:checked');
        const mode = modeEl ? modeEl.value : 'grosir';

        document.getElementById('pillTambahGrosir').innerText = `Grosir (${satuanBeli})`;
        document.getElementById('pillTambahEceran').innerText = `Eceran (${satuanJual})`;

        const totalEcer = mode === 'eceran' ? stokBeli : (stokBeli * konversi);
        const modalPerEcer = totalEcer > 0 ? (totalModalBeli / totalEcer) : 0;
        const untungPerEcer = hargaJual - modalPerEcer;

        document.getElementById('lblStokAwal').innerText = mode === 'eceran'
            ? `Jumlah ${satuanJual} (Eceran) yang Ada`
            : `Jumlah ${satuanBeli} (Grosir) yang Ada`;
=======

        const totalEcer = stokBeli * konversi;
        const modalPerEcer = totalEcer > 0 ? (totalModalBeli / totalEcer) : 0;
        const untungPerEcer = hargaJual - modalPerEcer;

        document.getElementById('lblStokAwal').innerText = `Jumlah ${satuanBeli} yang Ada`;
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
        document.getElementById('previewTotalStok').innerText = `${totalEcer.toLocaleString('id-ID')} ${satuanJual}`;
        document.getElementById('previewModalEcer').innerText = totalModalBeli > 0 
            ? `Rp ${Math.round(modalPerEcer).toLocaleString('id-ID')} / ${satuanJual}`
            : 'Belum diisi';
        
        if (hargaJual > 0 && modalPerEcer > 0) {
            const persen = Math.round((untungPerEcer / modalPerEcer) * 100);
            document.getElementById('previewUntungEcer').innerText = `+Rp ${Math.round(untungPerEcer).toLocaleString('id-ID')} (${persen}%)`;
            document.getElementById('previewUntungEcer').className = untungPerEcer >= 0 
                ? 'font-black text-emerald-700 text-sm' 
                : 'font-black text-red-600 text-sm';
        } else if (hargaJual > 0) {
            document.getElementById('previewUntungEcer').innerText = `Jual: Rp ${hargaJual.toLocaleString('id-ID')}`;
        } else {
            document.getElementById('previewUntungEcer').innerText = '+Rp 0';
        }
    }

<<<<<<< HEAD
    function openRestockModal(id, nama, satuanBeli, satuanJual, konversi, avgCost, stokTotal = 0) {
        currentBarang = { id, nama, satuanBeli, satuanJual, konversi, avgCost, stokTotal };
=======
    function openRestockModal(id, nama, satuanBeli, satuanJual, konversi, avgCost) {
        currentBarang = { id, nama, satuanBeli, satuanJual, konversi, avgCost };
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
        const form = document.getElementById('formRestock');
        form.action = `/barang/${id}/restock`;

        document.getElementById('restockNamaBarang').innerText = nama;
<<<<<<< HEAD
        document.getElementById('restockInfoKonversi').innerText = `1 ${satuanBeli} = ${konversi} ${satuanJual} (Stok saat ini: ${stokTotal} ${satuanJual})`;
        document.getElementById('restockCurrentAvg').innerText = `Modal WAC saat ini: Rp ${avgCost.toLocaleString('id-ID')} / ${satuanJual}`;
        document.getElementById('pillRestockGrosir').innerText = `Grosir (${satuanBeli})`;
        document.getElementById('pillRestockEceran').innerText = `Eceran (${satuanJual})`;

        // Reset ke grosir default
        document.getElementById('restockModeGrosir').checked = true;
        updateRestockModeUI();
=======
        document.getElementById('restockInfoKonversi').innerText = `1 ${satuanBeli} = ${konversi} ${satuanJual}`;
        document.getElementById('restockCurrentAvg').innerText = `Modal WAC saat ini: Rp ${avgCost.toLocaleString('id-ID')} / ${satuanJual}`;
        document.getElementById('lblQtyBeli').innerText = `Jumlah Beli (${satuanBeli}) *`;
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687

        document.getElementById('inpQtyBeli').value = '';
        document.getElementById('inpTotalHargaBeli').value = '';
        document.getElementById('boxWacSimulasi').classList.add('hidden');

        document.getElementById('modalRestock').classList.remove('hidden');
    }

<<<<<<< HEAD
    function updateRestockModeUI() {
        if (!currentBarang) return;
        const isEceran = document.getElementById('restockModeEceran').checked;
        if (isEceran) {
            document.getElementById('lblQtyBeli').innerText = `Jumlah Masuk Eceran (${currentBarang.satuanJual}) *`;
            document.getElementById('hintQtyBeli').innerText = `Langsung masuk dalam satuan eceran (${currentBarang.satuanJual})`;
        } else {
            document.getElementById('lblQtyBeli').innerText = `Jumlah Kulakan Grosir (${currentBarang.satuanBeli}) *`;
            document.getElementById('hintQtyBeli').innerText = `Otomatis dikali ${currentBarang.konversi} ${currentBarang.satuanJual} per ${currentBarang.satuanBeli}`;
        }
        calcWacSimulation();
    }

=======
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
    function closeRestockModal() {
        document.getElementById('modalRestock').classList.add('hidden');
    }

    function calcWacSimulation() {
        if (!currentBarang) return;
        const qtyBeli = parseFloat(document.getElementById('inpQtyBeli').value) || 0;
        const totalHarga = parseFloat(document.getElementById('inpTotalHargaBeli').value) || 0;
<<<<<<< HEAD
        const isEceran = document.getElementById('restockModeEceran').checked;

        if (qtyBeli > 0 && totalHarga >= 0 && document.getElementById('inpTotalHargaBeli').value !== '') {
            const qtyDiterima = isEceran ? qtyBeli : (qtyBeli * currentBarang.konversi);
            const batchCost = qtyDiterima > 0 ? (totalHarga / qtyDiterima) : 0;

            const totalNilaiLama = (currentBarang.stokTotal || 0) * (currentBarang.avgCost || 0);
            const totalQtyBaru = (currentBarang.stokTotal || 0) + qtyDiterima;
            const newWac = totalQtyBaru > 0 ? ((totalNilaiLama + totalHarga) / totalQtyBaru) : batchCost;

            document.getElementById('simulDiterima').innerText = `${qtyDiterima.toLocaleString('id-ID')} ${currentBarang.satuanJual}`;
            document.getElementById('simulBatchCost').innerText = `Rp ${Math.round(batchCost).toLocaleString('id-ID')} / ${currentBarang.satuanJual}`;
            document.getElementById('simulNewWac').innerText = `Rp ${Math.round(newWac).toLocaleString('id-ID')} / ${currentBarang.satuanJual}`;
=======

        if (qtyBeli > 0 && totalHarga > 0) {
            const qtyDiterima = qtyBeli * currentBarang.konversi;
            const batchCost = totalHarga / qtyDiterima;

            document.getElementById('simulDiterima').innerText = `${qtyDiterima} ${currentBarang.satuanJual}`;
            document.getElementById('simulBatchCost').innerText = `Rp ${Math.round(batchCost).toLocaleString('id-ID')} / ${currentBarang.satuanJual}`;
            
            // Perkiraan WAC baru (asumsi stok saat ini ada)
            document.getElementById('simulNewWac').innerText = `Rp ${Math.round(batchCost).toLocaleString('id-ID')} / ${currentBarang.satuanJual}`;
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687

            document.getElementById('boxWacSimulasi').classList.remove('hidden');
        } else {
            document.getElementById('boxWacSimulasi').classList.add('hidden');
        }
    }

    function openEditModal(barang) {
        document.getElementById('formEdit').action = `/barang/${barang.id}`;
        document.getElementById('editNama').value = barang.nama;
        document.getElementById('editKategori').value = barang.kategori;
        document.getElementById('editHargaJual').value = barang.harga_jual;
        document.getElementById('editSatuanBeli').value = barang.satuan_beli;
        document.getElementById('editKonversi').value = barang.konversi_qty;
        document.getElementById('editSatuanJual').value = barang.satuan_jual;
        document.getElementById('editMinStok').value = barang.min_stok;
        document.getElementById('editKeterangan').value = barang.keterangan || '';

        document.getElementById('modalEdit').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('modalEdit').classList.add('hidden');
    }
</script>
@endpush
@endsection
