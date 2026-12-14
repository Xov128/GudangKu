@extends('layouts.app')

@section('title', 'Dashboard - ' . (Auth::user()->nama_toko ?: 'Gudang Ku'))

@section('content')
<div class="space-y-6">

    <!-- Hero / Welcome Banner -->
    <div class="bg-gradient-to-r from-brand-800 to-brand-700 rounded-2xl p-6 text-white shadow-lg shadow-brand-900/10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/10 rounded-full text-xs font-semibold mb-2 backdrop-blur-sm">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                <i data-lucide="store" class="w-3.5 h-3.5 text-amber-300"></i>
                <span>{{ Auth::user()->displayNameToko }}</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Selamat Datang, {{ Auth::user()->name }}!</h1>
            <p class="text-brand-100 text-xs sm:text-sm mt-1">Pantau stok dagangan, hitungan modal rata-rata (WAC), dan untung bersih kasir Anda.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('penjualan.pos') }}" 
               class="px-5 py-3 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-extrabold text-sm shadow-md shadow-amber-600/30 flex items-center gap-2 transition-transform active:scale-95">
                <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                <span>Buka Kasir Jualan</span>
            </a>
            <a href="{{ route('barang.index') }}" 
               class="px-4 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-sm backdrop-blur-sm flex items-center gap-2 transition">
                <i data-lucide="plus-circle" class="w-5 h-5"></i>
                <span>Kelola Stok</span>
            </a>
        </div>
    </div>

    <!-- Filter Periode Laba & Penjualan (Dropdown Multifungsi) -->
    <div class="bg-white p-4 rounded-2xl border border-cream-200 shadow-sm">
        <form method="GET" action="{{ route('dashboard') }}" id="formPeriode" class="flex flex-col md:flex-row items-center justify-between gap-3">
            
            <div class="flex flex-col sm:flex-row items-center gap-2.5 w-full md:w-auto">
                <div class="flex items-center gap-2 text-xs font-bold text-gray-700 whitespace-nowrap">
                    <i data-lucide="calendar" class="w-4 h-4 text-brand-700"></i>
                    <span>Pilih Periode Laporan:</span>
                </div>
                
                <div class="relative w-full sm:w-60">
                    <select name="periode" id="selPeriode" onchange="toggleCustomDate(this.value)" 
                            class="w-full py-2.5 pl-3.5 pr-8 border border-brand-300 bg-brand-50/40 text-brand-950 font-bold text-xs rounded-xl focus:ring-2 focus:ring-brand-600 focus:outline-none transition appearance-none cursor-pointer">
                        <option value="hari_ini" {{ $periode === 'hari_ini' ? 'selected' : '' }}>Hari Ini</option>
                        <option value="kemarin" {{ $periode === 'kemarin' ? 'selected' : '' }}>Kemarin</option>
                        <option value="7_hari" {{ $periode === '7_hari' ? 'selected' : '' }}>7 Hari Terakhir</option>
                        <option value="bulan_ini" {{ $periode === 'bulan_ini' ? 'selected' : '' }}>Bulan Ini ({{ now()->translatedFormat('F') }})</option>
                        <option value="bulan_lalu" {{ $periode === 'bulan_lalu' ? 'selected' : '' }}>Bulan Lalu</option>
                        <option value="tahun_ini" {{ $periode === 'tahun_ini' ? 'selected' : '' }}>Tahun Ini ({{ now()->year }})</option>
                        <option value="semua" {{ $periode === 'semua' ? 'selected' : '' }}>Semua Waktu (Total Keseluruhan)</option>
                        <option value="kustom" {{ $periode === 'kustom' ? 'selected' : '' }}>Kustom Rentang Tanggal...</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2.5 text-brand-700">
                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                    </div>
                </div>
            </div>

            <!-- Custom Date Inputs (Muncul jika pilih Kustom) -->
            <div id="boxCustomDate" class="{{ $periode === 'kustom' ? 'flex' : 'hidden' }} flex-col sm:flex-row items-center gap-2 w-full md:w-auto text-xs">
                <div class="flex items-center gap-1.5 w-full sm:w-auto">
                    <span class="text-gray-500 font-medium">Dari:</span>
<<<<<<< HEAD
                    <input type="date" id="inpTglMulai" name="tgl_mulai" value="{{ request('tgl_mulai', $tglMulaiInput ?? now()->subDays(30)->toDateString()) }}" 
                           onchange="syncPdfLink()"
=======
                    <input type="date" name="tgl_mulai" value="{{ request('tgl_mulai', now()->subDays(30)->toDateString()) }}" 
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                           class="py-1.5 px-3 border border-gray-300 rounded-xl bg-white focus:outline-none font-medium">
                </div>
                <div class="flex items-center gap-1.5 w-full sm:w-auto">
                    <span class="text-gray-500 font-medium">S/D:</span>
<<<<<<< HEAD
                    <input type="date" id="inpTglAkhir" name="tgl_akhir" value="{{ request('tgl_akhir', $tglAkhirInput ?? now()->toDateString()) }}" 
                           onchange="syncPdfLink()"
=======
                    <input type="date" name="tgl_akhir" value="{{ request('tgl_akhir', now()->toDateString()) }}" 
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                           class="py-1.5 px-3 border border-gray-300 rounded-xl bg-white focus:outline-none font-medium">
                </div>
                <button type="submit" class="px-4 py-2 bg-brand-700 hover:bg-brand-800 text-white font-extrabold rounded-xl transition w-full sm:w-auto">
                    Terapkan
                </button>
            </div>

<<<<<<< HEAD
            <div class="flex flex-wrap items-center gap-2.5 self-start md:self-auto">
                <div class="text-xs text-gray-500 font-semibold flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-brand-600"></span>
                    <span>Periode: <strong class="text-gray-800">{{ $labelPeriode }}</strong></span>
                </div>
                <a id="btnDownloadPdf"
                   href="{{ route('laporan.keuangan.pdf', array_filter(['periode' => $periode, 'tgl_mulai' => $periode === 'kustom' ? ($tglMulaiInput ?? request('tgl_mulai')) : null, 'tgl_akhir' => $periode === 'kustom' ? ($tglAkhirInput ?? request('tgl_akhir')) : null])) }}"
                   class="px-3.5 py-2 bg-red-600 hover:bg-red-700 text-white font-extrabold text-xs rounded-xl shadow-sm flex items-center gap-1.5 transition active:scale-95">
                    <i data-lucide="file-down" class="w-4 h-4"></i>
                    <span>Unduh Laporan PDF</span>
                </a>
=======
            <div class="text-xs text-gray-500 font-semibold self-start md:self-auto flex items-center gap-1">
                <span class="w-2 h-2 rounded-full bg-brand-600"></span>
                <span>Periode Aktif: <strong class="text-gray-800">{{ $labelPeriode }}</strong></span>
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
            </div>

        </form>
    </div>

    <!-- 4 Core KPI Cards (Menyesuaikan Periode yang Dipilih) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <!-- 1. Penjualan / Omzet -->
        <a href="{{ route('penjualan.history') }}" 
           class="bg-white p-5 rounded-2xl border border-cream-200 shadow-sm hover:shadow-md transition-all group hover:border-brand-500">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Penjualan (Omzet)</span>
                    <span class="text-[10px] text-brand-700 font-bold block">{{ $labelPeriode }}</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-brand-700 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="badge-dollar-sign" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-black text-gray-900">
                    Rp {{ number_format($penjualanPeriode, 0, ',', '.') }}
                </div>
                <p class="text-xs text-gray-500 mt-1 flex items-center gap-1">
                    <i data-lucide="receipt" class="w-3.5 h-3.5 text-gray-400"></i>
                    <span><strong>{{ $transaksiCount }}</strong> transaksi nota selesai</span>
                </p>
            </div>
        </a>

        <!-- 2. Untung Bersih (Profit Riil FEFO) -->
        <div class="bg-white p-5 rounded-2xl border border-cream-200 shadow-sm hover:shadow-md transition-all group">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Untung Bersih (Laba)</span>
                    <span class="text-[10px] text-amber-700 font-bold block">{{ $labelPeriode }}</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="trending-up" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-black text-amber-600">
                    Rp {{ number_format($untungPeriode, 0, ',', '.') }}
                </div>
                <p class="text-xs text-gray-500 mt-1 flex items-center gap-1">
                    <i data-lucide="check-check" class="w-3.5 h-3.5 text-emerald-500"></i>
                    <span>Margin laba: <strong>{{ $marginPersen }}%</strong> dari omzet</span>
                </p>
            </div>
        </div>

        <!-- 3. Barang Menipis -->
        <a href="{{ route('barang.index', ['status' => 'menipis']) }}" 
           class="bg-white p-5 rounded-2xl border border-cream-200 shadow-sm hover:shadow-md transition-all group hover:border-red-400">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Barang Menipis</span>
                    <span class="text-[10px] text-red-600 font-bold block">Perlu Restock Segera</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <div class="text-2xl font-black {{ $barangMenipisCount > 0 ? 'text-red-600' : 'text-gray-900' }}">
                    {{ $barangMenipisCount }}
                </div>
                <span class="text-xs font-semibold text-gray-500">Barang</span>
            </div>
            <p class="text-xs text-gray-500 mt-1">Stok di bawah batas aman toko</p>
        </a>

        <!-- 4. Batch Hampir Expired -->
        <a href="{{ route('barang.index') }}" 
           class="bg-white p-5 rounded-2xl border border-cream-200 shadow-sm hover:shadow-md transition-all group hover:border-orange-400">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Hampir Kadaluarsa</span>
                    <span class="text-[10px] text-orange-600 font-bold block">Prioritas FEFO (&le; 14 hari)</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="calendar-alert" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <div class="text-2xl font-black {{ $hampirExpiredCount > 0 ? 'text-orange-600' : 'text-gray-900' }}">
                    {{ $hampirExpiredCount }}
                </div>
                <span class="text-xs font-semibold text-gray-500">Batch Stok</span>
            </div>
            <p class="text-xs text-gray-500 mt-1">Diprioritaskan keluar otomatis saat kasir</p>
        </a>

    </div>

    <!-- Alert Section: Jika Ada Barang Kritis Menipis atau Hampir Expired -->
    @if($barangMenipis->isNotEmpty() || $batchHampirExpired->isNotEmpty())
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        
        <!-- Peringatan Stok Menipis -->
        <div class="bg-red-50/70 border border-red-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-2 text-red-800 font-bold text-sm">
                    <i data-lucide="package-x" class="w-4 h-4 text-red-600"></i>
                    <span>Stok Perlu Kulakan Segera</span>
                </div>
                <a href="{{ route('barang.index', ['status' => 'menipis']) }}" class="text-xs text-red-700 hover:underline font-semibold">Lihat Semua &rarr;</a>
            </div>
            <div class="space-y-2">
                @forelse($barangMenipis as $bm)
                    <div class="bg-white p-3 rounded-xl border border-red-100 flex items-center justify-between text-xs">
                        <div>
                            <span class="font-bold text-gray-900">{{ $bm->nama }}</span>
                            <span class="text-gray-400 ml-1">({{ $bm->kode }})</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-red-600 font-extrabold text-sm">{{ $bm->stok_total }} {{ $bm->satuan_jual }}</span>
                            <span class="text-gray-400 text-[11px]">(Min: {{ $bm->min_stok }})</span>
                            <a href="{{ route('barang.index', ['search' => $bm->kode]) }}" class="px-2 py-1 bg-red-100 hover:bg-red-200 text-red-800 rounded font-semibold text-[11px]">
                                Restock
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-emerald-700 font-medium">Semua stok barang dalam kondisi aman!</p>
                @endforelse
            </div>
        </div>

        <!-- Peringatan FEFO Batch Hampir Expired -->
        <div class="bg-orange-50/70 border border-orange-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-2 text-orange-800 font-bold text-sm">
                    <i data-lucide="hourglass" class="w-4 h-4 text-orange-600"></i>
                    <span>Antrian FEFO: Barang Terdekat Expired</span>
                </div>
                <span class="text-xs text-orange-700 font-medium">Otomatis terpotong saat kasir</span>
            </div>
            <div class="space-y-2">
                @forelse($batchHampirExpired as $be)
                    <div class="bg-white p-3 rounded-xl border border-orange-100 flex items-center justify-between text-xs">
                        <div>
                            <span class="font-bold text-gray-900">{{ $be->barang->nama }}</span>
                            <span class="text-gray-400 ml-1">[{{ $be->no_batch }}]</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-gray-700">Sisa {{ $be->qty_sisa }} {{ $be->barang->satuan_jual }}</span>
                            <span class="px-2 py-0.5 rounded text-[11px] font-bold {{ $be->expired_class }}">
                                {{ $be->status_expired }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-emerald-700 font-medium">Tidak ada batch yang mendekati masa expired dalam 30 hari.</p>
                @endforelse
            </div>
        </div>

    </div>
    @endif

    <!-- Grafik Penjualan & Top 5 Barang -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Grafik Penjualan Periode Ini -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-cream-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                    <div>
                        <h2 class="text-base font-bold text-gray-900">{{ $chartTitle }}</h2>
                        <p class="text-xs text-gray-500">Perbandingan pemasukan omzet dan keuntungan bersih riil</p>
                    </div>
                    <div class="flex items-center gap-3 text-xs">
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-emerald-600"></span> Omzet Jual</span>
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-amber-500"></span> Untung Bersih</span>
                    </div>
                </div>

<<<<<<< HEAD
                <!-- Custom Bar Chart Visualizer (Horizontal Scroll Rapi untuk Rentang Panjang) -->
=======
                <!-- Custom Bar Chart Visualizer -->
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                <div class="mt-6">
                    @php
                        $omzetValues = array_column($chartData, 'omzet');
                        $maxVal = count($omzetValues) > 0 ? max(array_merge($omzetValues, [100000])) : 100000;
                    @endphp
<<<<<<< HEAD
                    <div class="overflow-x-auto pb-3">
                        <div class="min-w-max h-64 flex items-end gap-3 pt-12 border-b border-gray-200 px-1">
                            @foreach($chartData as $cd)
                                @php
                                    $heightOmzet = $maxVal > 0 ? round(($cd['omzet'] / $maxVal) * 100) : 0;
                                    $heightUntung = $maxVal > 0 ? round(($cd['untung'] / $maxVal) * 100) : 0;
                                @endphp
                                <div class="w-12 shrink-0 flex flex-col items-center h-full justify-end group relative">
                                    <!-- Tooltip -->
                                    <div class="absolute bottom-full mb-2 bg-gray-900 text-white text-[10px] py-1.5 px-2.5 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none whitespace-nowrap z-20 shadow-lg">
                                        <strong>{{ $cd['label'] }}</strong><br>
                                        Omzet: Rp {{ number_format($cd['omzet'], 0, ',', '.') }}<br>
                                        Untung: Rp {{ number_format($cd['untung'], 0, ',', '.') }}
                                    </div>
                                    <!-- Bars -->
                                    <div class="w-full flex items-end justify-center gap-1 flex-1 min-h-0">
                                        <!-- Bar Omzet -->
                                        <div style="height: {{ max($heightOmzet, 4) }}%" class="w-1/2 bg-emerald-600 rounded-t transition-all"></div>
                                        <!-- Bar Untung -->
                                        <div style="height: {{ max($heightUntung, 2) }}%" class="w-1/2 bg-amber-500 rounded-t transition-all"></div>
                                    </div>
                                    <!-- Label Periode -->
                                    <span class="text-[10px] text-gray-600 mt-2 font-medium whitespace-nowrap text-center">
                                        {{ $cd['label'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
=======
                    <div class="h-52 flex items-end justify-between gap-1.5 pt-6 border-b border-gray-200 overflow-x-auto pb-1">
                        @foreach($chartData as $cd)
                            @php
                                $heightOmzet = $maxVal > 0 ? round(($cd['omzet'] / $maxVal) * 100) : 0;
                                $heightUntung = $maxVal > 0 ? round(($cd['untung'] / $maxVal) * 100) : 0;
                            @endphp
                            <div class="flex-1 min-w-[28px] flex flex-col items-center h-full justify-end group relative">
                                <!-- Tooltip -->
                                <div class="absolute -top-12 bg-gray-900 text-white text-[10px] py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none whitespace-nowrap z-10 shadow">
                                    {{ $cd['label'] }}<br>
                                    Omzet: Rp {{ number_format($cd['omzet'], 0, ',', '.') }}<br>
                                    Untung: Rp {{ number_format($cd['untung'], 0, ',', '.') }}
                                </div>
                                <div class="w-full flex items-end justify-center gap-1 h-full">
                                    <!-- Bar Omzet -->
                                    <div style="height: {{ max($heightOmzet, 4) }}%" class="w-1/2 max-w-[20px] bg-emerald-600 rounded-t transition-all"></div>
                                    <!-- Bar Untung -->
                                    <div style="height: {{ max($heightUntung, 2) }}%" class="w-1/2 max-w-[20px] bg-amber-500 rounded-t transition-all"></div>
                                </div>
                                <span class="text-[10px] text-gray-500 mt-2 font-medium truncate max-w-full text-center">{{ $cd['label'] }}</span>
                            </div>
                        @endforeach
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                    </div>
                </div>
            </div>

            <!-- Rekap Kerugian Stok Keluar di Periode Terpilih -->
            <div class="mt-6 pt-4 border-t border-gray-100 bg-amber-50/50 p-4 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <div>
                    <span class="font-bold text-gray-800 flex items-center gap-1.5">
                        <i data-lucide="shield-alert" class="w-4 h-4 text-amber-600"></i>
                        Rekap Stok Keluar & Kerugian ({{ $labelPeriode }}):
                    </span>
                    <span class="text-gray-500 text-[11px]">Barang rusak, expired dibuang, atau dipakai keperluan sendiri</span>
                </div>
                <div class="flex items-center gap-4">
                    <div>
                        <span class="text-gray-500">Total Kerugian:</span>
                        <span class="font-extrabold text-red-600 text-sm ml-1">Rp {{ number_format($kerugianPeriode, 0, ',', '.') }}</span>
                    </div>
                    <a href="{{ route('stok-keluar.index') }}" class="px-2.5 py-1 bg-amber-200 hover:bg-amber-300 text-amber-900 rounded font-bold">
                        Detail &rarr;
                    </a>
                </div>
            </div>
        </div>

        <!-- Top 5 Barang Terlaris Periode Ini -->
        <div class="bg-white p-6 rounded-2xl border border-cream-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-gray-900">5 Barang Terlaris</h2>
                    <span class="text-xs text-brand-700 font-bold">{{ $labelPeriode }}</span>
                </div>
                <div class="space-y-3">
                    @forelse($topBarang as $index => $tb)
                        <div class="flex items-center justify-between text-xs p-2.5 rounded-xl hover:bg-gray-50 border border-transparent hover:border-gray-100 transition">
                            <div class="flex items-center gap-3">
                                <span class="w-6 h-6 rounded-full bg-brand-50 text-brand-700 font-black flex items-center justify-center text-xs">
                                    {{ $index + 1 }}
                                </span>
                                <div>
                                    <p class="font-bold text-gray-900">{{ $tb->barang ? $tb->barang->nama : 'Barang Terhapus' }}</p>
                                    <p class="text-[11px] text-gray-500">{{ $tb->barang ? $tb->barang->kategori : '-' }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="font-extrabold text-gray-900 text-sm">{{ $tb->total_qty }}</span>
                                <span class="text-[11px] text-gray-500 block">{{ $tb->barang ? $tb->barang->satuan_jual : 'Unit' }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-400 text-xs">
                            <i data-lucide="shopping-bag" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                            Belum ada penjualan di periode ini.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Quick Action CTA -->
            <div class="mt-6 pt-4 border-t border-gray-100">
                <a href="{{ route('penjualan.pos') }}" class="w-full py-2.5 bg-brand-700 hover:bg-brand-800 text-white rounded-xl font-bold text-xs flex items-center justify-center gap-2 shadow transition">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Buka Kasir Transaksi Baru</span>
                </a>
            </div>
        </div>

    </div>

    <!-- Transaksi Terakhir Toko Ini -->
    <div class="bg-white rounded-2xl border border-cream-200 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-base font-bold text-gray-900">Nota Transaksi Terakhir</h2>
                <p class="text-xs text-gray-500">Daftar struk kasir yang baru saja tercatat di toko Anda</p>
            </div>
            <a href="{{ route('penjualan.history') }}" class="text-xs text-brand-700 font-bold hover:underline flex items-center gap-1">
                <span>Lihat Semua Riwayat</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-gray-100 text-gray-500 uppercase font-semibold text-[10px]">
                        <th class="pb-3">No. Nota</th>
                        <th class="pb-3">Waktu</th>
                        <th class="pb-3">Pelanggan</th>
                        <th class="pb-3">Metode</th>
                        <th class="pb-3 text-right">Total Belanja</th>
                        <th class="pb-3 text-right">Keuntungan</th>
                        <th class="pb-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($recentTransactions as $rt)
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3 font-bold text-brand-800">
                                <a href="{{ route('penjualan.show', $rt->id) }}" class="hover:underline flex items-center gap-1">
                                    <i data-lucide="receipt" class="w-3.5 h-3.5 text-gray-400"></i>
                                    <span>{{ $rt->no_nota }}</span>
                                </a>
                            </td>
                            <td class="py-3 text-gray-500">{{ $rt->tgl_transaksi->translatedFormat('d M H:i') }} WIB</td>
                            <td class="py-3 text-gray-700 font-medium">{{ $rt->nama_pelanggan ?: '-' }}</td>
                            <td class="py-3">
                                @if($rt->metode_bayar === 'tunai')
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-semibold text-[10px]">Tunai</span>
                                @elseif($rt->metode_bayar === 'qris')
                                    <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 font-semibold text-[10px]">QRIS</span>
                                @elseif($rt->metode_bayar === 'kasbon')
                                    <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-800 font-semibold text-[10px]">Kasbon</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-800 font-semibold text-[10px]">{{ ucfirst($rt->metode_bayar) }}</span>
                                @endif
                            </td>
                            <td class="py-3 text-right font-extrabold text-gray-900">
                                Rp {{ number_format($rt->total_belanja, 0, ',', '.') }}
                            </td>
                            <td class="py-3 text-right font-bold text-amber-600">
                                +Rp {{ number_format($rt->total_keuntungan, 0, ',', '.') }}
                            </td>
                            <td class="py-3 text-center">
                                <a href="{{ route('penjualan.show', $rt->id) }}" 
                                   class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-[11px] transition">
                                    <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                                    <span>Nota</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-gray-400">Belum ada transaksi di toko Anda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@push('scripts')
<script>
<<<<<<< HEAD
    function syncPdfLink() {
        const periode = document.getElementById('selPeriode').value;
        const params = new URLSearchParams({ periode });
        if (periode === 'kustom') {
            const tglMulai = document.getElementById('inpTglMulai').value;
            const tglAkhir = document.getElementById('inpTglAkhir').value;
            if (tglMulai) params.set('tgl_mulai', tglMulai);
            if (tglAkhir) params.set('tgl_akhir', tglAkhir);
        }
        document.getElementById('btnDownloadPdf').href = `{{ route('laporan.keuangan.pdf') }}?${params.toString()}`;
    }

    function toggleCustomDate(val) {
        const box = document.getElementById('boxCustomDate');
        syncPdfLink();
=======
    function toggleCustomDate(val) {
        const box = document.getElementById('boxCustomDate');
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
        if (val === 'kustom') {
            box.classList.remove('hidden');
            box.classList.add('flex');
        } else {
            box.classList.add('hidden');
            box.classList.remove('flex');
            // Auto submit form on select change if not custom
            document.getElementById('formPeriode').submit();
        }
    }
</script>
@endpush
@endsection
