@extends('layouts.app')

@section('title', 'Riwayat Restock Barang (WAC)')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs text-gray-500 mb-1">
                <a href="{{ route('barang.index') }}" class="hover:underline flex items-center gap-1">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Kembali ke Stok Barang</span>
                </a>
            </div>
            <h1 class="text-2xl font-black text-gray-900 tracking-tight">Log Riwayat Restock Barang</h1>
            <p class="text-xs text-gray-500">Transparansi perubahan harga modal rata-rata tertimbang (WAC) dan batch masuk</p>
        </div>
    </div>

    <!-- Log Table -->
    <div class="bg-white rounded-2xl border border-cream-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-200 text-gray-600 uppercase font-bold text-[10px] tracking-wider">
                        <th class="py-3.5 px-4">Waktu</th>
                        <th class="py-3.5 px-3">Barang & Batch</th>
                        <th class="py-3.5 px-3 text-right">Pembelian</th>
                        <th class="py-3.5 px-3 text-right">Total Biaya</th>
                        <th class="py-3.5 px-3 text-right">Modal Batch Masuk</th>
                        <th class="py-3.5 px-4 text-center">Perubahan Modal (WAC)</th>
                        <th class="py-3.5 px-3 text-center">Tgl Expired</th>
                        <th class="py-3.5 px-4">Supplier</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-cream-50/60 transition">
                            <td class="py-3.5 px-4 text-gray-500 font-medium">
                                <div>{{ $log->tgl_restock->translatedFormat('d M Y') }}</div>
                                <div class="text-[10px] text-gray-400">{{ $log->tgl_restock->format('H:i') }} WIB</div>
                            </td>

                            <td class="py-3.5 px-3">
                                <div class="font-bold text-gray-900 text-sm">{{ $log->barang->nama }}</div>
                                <span class="font-mono text-[10px] bg-gray-100 px-1.5 py-0.5 rounded text-gray-600">
                                    {{ $log->batch ? $log->batch->no_batch : '-' }}
                                </span>
                            </td>

                            <td class="py-3.5 px-3 text-right">
                                <span class="font-bold text-gray-800">{{ $log->qty_beli }} {{ $log->satuan_beli }}</span>
                                <span class="text-[10px] text-brand-700 block font-semibold">({{ $log->total_qty_diterima }} {{ $log->barang->satuan_jual }})</span>
                            </td>

                            <td class="py-3.5 px-3 text-right font-bold text-gray-900">
                                Rp {{ number_format($log->total_harga_beli, 0, ',', '.') }}
                            </td>

                            <td class="py-3.5 px-3 text-right font-semibold text-gray-700">
                                Rp {{ number_format($log->harga_beli_per_satuan, 0, ',', '.') }}
                                <span class="text-[10px] text-gray-400 block">per {{ $log->barang->satuan_jual }}</span>
                            </td>

                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-amber-50 border border-amber-200 rounded-lg text-xs">
                                    <span class="text-gray-500 line-through">Rp {{ number_format($log->old_avg_cost, 0, ',', '.') }}</span>
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-amber-600"></i>
                                    <span class="font-extrabold text-amber-800">Rp {{ number_format($log->new_avg_cost, 0, ',', '.') }}</span>
                                </div>
                            </td>

                            <td class="py-3.5 px-3 text-center">
                                @if($log->tgl_expired)
                                    <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-gray-100 text-gray-700">
                                        {{ $log->tgl_expired->format('d/m/Y') }}
                                    </span>
                                @else
                                    <span class="text-gray-400 text-[11px] italic">-</span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4 text-gray-600 text-xs">
                                {{ $log->supplier ?: 'Toko Grosir' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-gray-400">
                                Belum ada riwayat restock barang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
