@extends('layouts.app')

@section('title', 'Nota ' . $penjualan->no_nota)

@push('styles')
<style>
    @media print {
        header, footer, nav, #btnActions, #aiModal {
            display: none !important;
        }
        body {
            background-color: white !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        main {
            padding: 0 !important;
            max-width: 100% !important;
        }
        #thermalReceipt {
            box-shadow: none !important;
            border: none !important;
            margin: 0 auto !important;
            width: 100% !important;
            max-width: 80mm !important;
        }
    }
</style>
@endpush

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <!-- Top Action Toolbar -->
    <div id="btnActions" class="flex items-center justify-between bg-white p-4 rounded-2xl border border-cream-200 shadow-sm">
        <a href="{{ route('penjualan.history') }}" class="text-xs font-bold text-gray-600 hover:text-gray-900 flex items-center gap-1.5">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Riwayat</span>
        </a>

        <div class="flex items-center gap-2">
            <a href="{{ route('penjualan.pos') }}" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-xl font-bold text-xs flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Transaksi Baru</span>
            </a>

            <button onclick="window.print()" class="px-4 py-2 bg-brand-700 hover:bg-brand-800 text-white rounded-xl font-extrabold text-xs flex items-center gap-2 shadow-md shadow-brand-700/20 active:scale-95 transition">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Cetak Struk (Ctrl + P)</span>
            </button>
        </div>
    </div>

    @if($penjualan->status_transaksi === 'batal')
        <div class="bg-red-50 border-l-4 border-red-600 p-4 rounded-r-xl text-red-900 text-xs font-medium flex items-center gap-2">
            <i data-lucide="alert-triangle" class="w-4 h-4 text-red-600 flex-shrink-0"></i>
            <span>Transaksi ini telah <strong>DIBATALKAN</strong>. Stok barang sudah dikembalikan ke gudang.</span>
        </div>
    @endif

    <!-- Thermal POS Receipt Container -->
    <div id="thermalReceipt" class="bg-white p-8 rounded-2xl border border-cream-200 shadow-md font-mono text-xs text-gray-900 max-w-md mx-auto">
        
        <!-- Warung Header -->
        <div class="text-center space-y-1 pb-4 border-b border-dashed border-gray-300">
            <h2 class="text-xl font-black tracking-tight text-gray-900 font-sans uppercase">
                {{ $penjualan->user?->nama_toko ?: 'GUDANG KU' }}
            </h2>
            <p class="text-[11px] text-gray-600 font-medium">
                {{ $penjualan->user?->alamat_toko ?: 'Toko Kelontong & Sembako' }}
            </p>
            @if($penjualan->user?->no_hp)
                <p class="text-[10px] text-gray-500">Telp/WA: {{ $penjualan->user->no_hp }}</p>
            @endif
        </div>

        <!-- Metadata Nota -->
        <div class="py-3 border-b border-dashed border-gray-300 space-y-1 text-[11px]">
            <div class="flex justify-between">
                <span class="text-gray-500">No. Nota:</span>
                <span class="font-bold">{{ $penjualan->no_nota }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Waktu:</span>
                <span>{{ $penjualan->tgl_transaksi->translatedFormat('d/m/Y H:i') }}</span>
            </div>
            @if($penjualan->nama_pelanggan)
            <div class="flex justify-between">
                <span class="text-gray-500">Pelanggan:</span>
                <span class="font-bold">{{ $penjualan->nama_pelanggan }}</span>
            </div>
            @endif
            <div class="flex justify-between">
                <span class="text-gray-500">Metode:</span>
                <span class="font-bold uppercase">{{ $penjualan->metode_bayar }}</span>
            </div>
        </div>

        <!-- Daftar Item Belanja -->
        <div class="py-3 border-b border-dashed border-gray-300 space-y-2.5">
            @foreach($penjualan->items as $item)
                <div>
                    <div class="font-bold text-gray-900">{{ $item->barang->nama }}</div>
                    <div class="flex justify-between text-[11px] text-gray-600 mt-0.5">
                        <span>{{ $item->qty }} {{ $item->barang->satuan_jual }} &times; Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</span>
                        <span class="font-bold text-gray-900">Rp {{ number_format($item->subtotal_jual, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Rincian Total & Pembayaran -->
        <div class="py-3 border-b border-dashed border-gray-300 space-y-1 text-xs">
            <div class="flex justify-between font-black text-sm pt-1">
                <span>TOTAL:</span>
                <span>Rp {{ number_format($penjualan->total_belanja, 0, ',', '.') }}</span>
            </div>
            
            @if($penjualan->metode_bayar === 'kasbon')
                <div class="flex justify-between text-red-600 font-bold pt-1">
                    <span>STATUS:</span>
                    <span>KASBON (HUTANG)</span>
                </div>
            @else
                <div class="flex justify-between text-gray-600">
                    <span>Bayar ({{ ucfirst($penjualan->metode_bayar) }}):</span>
                    <span>Rp {{ number_format($penjualan->jumlah_bayar, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between font-bold text-gray-800">
                    <span>Kembalian:</span>
                    <span>Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</span>
                </div>
            @endif
        </div>

        <!-- Warung Footer Greeting -->
        <div class="text-center pt-4 space-y-1 text-[11px] text-gray-500">
            <p class="font-semibold text-gray-700">*** Terima Kasih Telah Berbelanja ***</p>
            <p class="text-[10px] text-gray-400">Barang yang sudah dibeli tidak dapat ditukar kecuali ada perjanjian.</p>
        </div>

    </div>

    <!-- Informasi Audit Kasir / Pemilik (Hanya Tampil di Layar, Tersembunyi saat Cetak) -->
    <div id="btnActions" class="bg-cream-100/70 p-4 rounded-2xl border border-cream-200 text-xs text-gray-600 space-y-2">
        <h4 class="font-bold text-gray-800 flex items-center gap-1.5">
            <i data-lucide="info" class="w-4 h-4 text-brand-700"></i>
            Informasi Internal Pemilik Toko (Tidak Dicetak di Struk):
        </h4>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-[11px]">
            <div class="bg-white p-2.5 rounded-xl border border-cream-200">
                <span class="text-gray-400 block">Total Modal FEFO:</span>
                <span class="font-bold text-gray-800">Rp {{ number_format($penjualan->total_modal, 0, ',', '.') }}</span>
            </div>
            <div class="bg-white p-2.5 rounded-xl border border-cream-200">
                <span class="text-gray-400 block">Keuntungan Transaksi:</span>
                <span class="font-black text-amber-600">+Rp {{ number_format($penjualan->total_keuntungan, 0, ',', '.') }}</span>
            </div>
            <div class="bg-white p-2.5 rounded-xl border border-cream-200">
                <span class="text-gray-400 block">Status Pembayaran:</span>
                <span class="font-bold uppercase {{ $penjualan->status_pembayaran === 'lunas' ? 'text-emerald-700' : 'text-red-600' }}">
                    {{ $penjualan->status_pembayaran }}
                </span>
            </div>
        </div>
    </div>

</div>
@endsection
