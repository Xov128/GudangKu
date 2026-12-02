@extends('layouts.app')

@section('title', 'Barang Rusak & Stok Keluar Lainnya')

@section('content')
<div class="space-y-6">

    <!-- Header & Action Button -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-gray-900 tracking-tight">Barang Rusak & Stok Keluar Non-Penjualan</h1>
            <p class="text-xs text-gray-500 mt-0.5">Catat barang rusak, expired dibuang, dan konsumsi pribadi pemilik toko secara terpisah dari omzet</p>
        </div>

        <button onclick="openCatatKeluarModal()" 
                class="px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl font-extrabold text-xs flex items-center gap-2 shadow-md shadow-red-600/20 transition active:scale-95">
            <i data-lucide="package-minus" class="w-4 h-4"></i>
            <span>Catat Barang Keluar / Rusak</span>
        </button>
    </div>

    <!-- Summary KPI Cards Kerugian -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <div class="bg-white p-5 rounded-2xl border border-cream-200 shadow-sm">
            <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Total Kerugian Bulan Ini</span>
            <div class="text-2xl font-black text-red-600 mt-2">
                Rp {{ number_format($totalKerugianBulanIni, 0, ',', '.') }}
            </div>
            <p class="text-xs text-gray-400 mt-1">Total beban biaya non-penjualan</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-cream-200 shadow-sm">
            <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Dipakai Sendiri (Pribadi)</span>
            <div class="text-2xl font-black text-amber-600 mt-2">
                @php
                    $rugiPribadi = $rekapPerTipe->where('tipe_keluar', 'dipakai_sendiri')->first();
                @endphp
                Rp {{ number_format($rugiPribadi ? $rugiPribadi->total_rugi : 0, 0, ',', '.') }}
            </div>
            <p class="text-xs text-gray-400 mt-1">Konsumsi keluarga pemilik toko</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-cream-200 shadow-sm">
            <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Barang Rusak / Pecah</span>
            <div class="text-2xl font-black text-gray-800 mt-2">
                @php
                    $rugiRusak = $rekapPerTipe->where('tipe_keluar', 'rusak')->first();
                @endphp
                Rp {{ number_format($rugiRusak ? $rugiRusak->total_rugi : 0, 0, ',', '.') }}
            </div>
            <p class="text-xs text-gray-400 mt-1">Kerusakan kemasan / pecah</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-cream-200 shadow-sm">
            <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Expired Dibuang</span>
            <div class="text-2xl font-black text-red-700 mt-2">
                @php
                    $rugiExp = $rekapPerTipe->where('tipe_keluar', 'expired')->first();
                @endphp
                Rp {{ number_format($rugiExp ? $rugiExp->total_rugi : 0, 0, ',', '.') }}
            </div>
            <p class="text-xs text-gray-400 mt-1">Basi / lewat tanggal kedaluwarsa</p>
        </div>

    </div>

    <!-- History Table -->
    <div class="bg-white rounded-2xl border border-cream-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
            <h3 class="font-bold text-gray-800">Daftar Pencatatan Stok Keluar</h3>

            <!-- Filter Tipe -->
            <form method="GET" action="{{ route('stok-keluar.index') }}" class="flex items-center gap-2">
                <select name="tipe" onchange="this.form.submit()" class="py-1.5 px-3 border border-gray-300 rounded-xl bg-white font-medium focus:outline-none">
                    <option value="Semua">Semua Alasan</option>
                    <option value="rusak" {{ request('tipe') == 'rusak' ? 'selected' : '' }}>Barang Rusak</option>
                    <option value="expired" {{ request('tipe') == 'expired' ? 'selected' : '' }}>Expired Dibuang</option>
                    <option value="dipakai_sendiri" {{ request('tipe') == 'dipakai_sendiri' ? 'selected' : '' }}>Dipakai Sendiri (Pribadi)</option>
                    <option value="hilang" {{ request('tipe') == 'hilang' ? 'selected' : '' }}>Hilang / Selisih</option>
                </select>
                @if(request()->has('tipe'))
                    <a href="{{ route('stok-keluar.index') }}" class="text-gray-500 hover:underline">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-200 text-gray-600 uppercase font-bold text-[10px] tracking-wider">
                        <th class="py-3.5 px-4">Waktu</th>
                        <th class="py-3.5 px-3">Barang & Batch</th>
                        <th class="py-3.5 px-3">Alasan Keluar</th>
                        <th class="py-3.5 px-3 text-center">Jumlah</th>
                        <th class="py-3.5 px-3 text-right">Modal per Unit</th>
                        <th class="py-3.5 px-4 text-right">Total Kerugian</th>
                        <th class="py-3.5 px-4">Keterangan</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($stokKeluars as $sk)
                        <tr class="hover:bg-cream-50/60 transition">
                            <td class="py-3.5 px-4 text-gray-500">
                                <div class="font-medium">{{ $sk->tgl_keluar->translatedFormat('d M Y') }}</div>
                                <div class="text-[10px] text-gray-400">{{ $sk->tgl_keluar->format('H:i') }} WIB</div>
                            </td>

                            <td class="py-3.5 px-3">
                                <div class="font-bold text-gray-900 text-sm">{{ $sk->barang->nama }}</div>
                                <span class="font-mono text-[10px] text-gray-400">
                                    {{ $sk->batch ? 'Batch ' . $sk->batch->no_batch : 'FEFO Otomatis' }}
                                </span>
                            </td>

                            <td class="py-3.5 px-3">
                                @if($sk->tipe_keluar === 'dipakai_sendiri')
                                    <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 font-bold text-[10px]">
                                        Dipakai Sendiri
                                    </span>
                                @elseif($sk->tipe_keluar === 'rusak')
                                    <span class="px-2.5 py-1 rounded-full bg-red-100 text-red-800 font-bold text-[10px]">
                                        Rusak / Pecah
                                    </span>
                                @elseif($sk->tipe_keluar === 'expired')
                                    <span class="px-2.5 py-1 rounded-full bg-rose-100 text-rose-800 font-bold text-[10px]">
                                        Expired Dibuang
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-gray-100 text-gray-800 font-bold text-[10px]">
                                        {{ ucfirst($sk->tipe_keluar) }}
                                    </span>
                                @endif
                            </td>

                            <td class="py-3.5 px-3 text-center font-bold text-gray-900">
                                {{ $sk->qty }} {{ $sk->barang->satuan_jual }}
                            </td>

                            <td class="py-3.5 px-3 text-right text-gray-600 font-medium">
                                Rp {{ number_format($sk->modal_per_unit, 0, ',', '.') }}
                            </td>

                            <td class="py-3.5 px-4 text-right font-black text-red-600 text-sm">
                                Rp {{ number_format($sk->total_kerugian, 0, ',', '.') }}
                            </td>

                            <td class="py-3.5 px-4 text-gray-600">
                                {{ $sk->keterangan ?: '-' }}
                            </td>

                            <td class="py-3.5 px-4 text-center">
                                <form method="POST" action="{{ route('stok-keluar.destroy', $sk->id) }}" onsubmit="return confirm('Batalkan catatan ini dan kembalikan {{ $sk->qty }} {{ $sk->barang->satuan_jual }} ke stok etalase toko?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="Batalkan & Kembalikan Stok">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-gray-400">
                                Belum ada catatan barang keluar non-penjualan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($stokKeluars->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $stokKeluars->links() }}
            </div>
        @endif
    </div>

</div>

<!-- Modal Catat Stok Keluar (Flexible & Responsive) -->
<div id="modalCatatKeluar" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl w-full max-w-lg max-h-[92vh] flex flex-col shadow-2xl overflow-hidden my-auto animate-in fade-in zoom-in-95 duration-200">
        <!-- Sticky Header -->
        <div class="p-4 sm:p-5 bg-red-700 text-white flex items-center justify-between flex-shrink-0">
            <div class="flex items-center gap-2">
                <i data-lucide="alert-octagon" class="w-5 h-5 text-red-200"></i>
                <h3 class="font-extrabold text-base">Catat Stok Keluar Non-Penjualan</h3>
            </div>
            <button type="button" onclick="closeCatatKeluarModal()" class="text-white/80 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('stok-keluar.store') }}" class="flex flex-col flex-1 overflow-hidden">
            @csrf

            <!-- Scrollable Body -->
            <div class="p-4 sm:p-6 space-y-4 text-xs overflow-y-auto flex-1">
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Pilih Barang *</label>
                    <select name="barang_id" id="selBarang" required onchange="handleBarangChange()" 
                            class="w-full px-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:outline-none font-semibold text-sm bg-white">
                        <option value="">-- Pilih Barang di Toko --</option>
                        @foreach($barangs as $b)
                            <option value="{{ $b->id }}" data-satuan="{{ $b->satuan_jual }}" data-batches="{{ json_encode($b->activeBatches) }}">
                                {{ $b->nama }} (Sisa: {{ $b->stok_total }} {{ $b->satuan_jual }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Alasan Keluar *</label>
                        <select name="tipe_keluar" required class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:outline-none bg-white font-medium">
                            <option value="dipakai_sendiri">Dipakai Sendiri (Pribadi)</option>
                            <option value="rusak">Barang Rusak / Pecah</option>
                            <option value="expired">Expired Dibuang</option>
                            <option value="hilang">Hilang / Selisih Fisik</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label id="lblQtyKeluar" class="block font-bold text-gray-700 mb-1">Jumlah Keluar (Unit) *</label>
                        <input type="number" name="qty" required min="1" placeholder="cth: 2" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:outline-none font-bold text-sm">
                    </div>
                </div>

                <!-- Opsi Pilih Batch Spesifik atau FEFO otomatis -->
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Batch Khusus (Opsional)</label>
                    <select name="batch_id" id="selBatch" class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:outline-none bg-white">
                        <option value="">Otomatis Potong FEFO (Masa Expired Terdekat)</option>
                    </select>
                    <span class="text-[10px] text-gray-400">Pilih batch jika ingin membuang batch expired tertentu</span>
                </div>

                <div>
                    <label class="block font-bold text-gray-700 mb-1">Keterangan Tambahan</label>
                    <input type="text" name="keterangan" placeholder="cth: Dimasak untuk keluarga / pecah di rak" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:outline-none">
                </div>
            </div>

            <!-- Sticky Footer Actions -->
            <div class="flex justify-end gap-2 p-3 sm:p-4 bg-gray-50 border-t border-gray-100 flex-shrink-0">
                <button type="button" onclick="closeCatatKeluarModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-bold">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl font-extrabold shadow-md">
                    Simpan Catatan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openCatatKeluarModal() {
        document.getElementById('modalCatatKeluar').classList.remove('hidden');
    }
    function closeCatatKeluarModal() {
        document.getElementById('modalCatatKeluar').classList.add('hidden');
    }

    function handleBarangChange() {
        const sel = document.getElementById('selBarang');
        const opt = sel.options[sel.selectedIndex];
        const satuan = opt.getAttribute('data-satuan');
        const batchesStr = opt.getAttribute('data-batches');

        if (satuan) {
            document.getElementById('lblQtyKeluar').innerText = `Jumlah Keluar (${satuan}) *`;
        }

        const selBatch = document.getElementById('selBatch');
        selBatch.innerHTML = '<option value="">Otomatis Potong FEFO (Masa Expired Terdekat)</option>';

        if (batchesStr) {
            try {
                const batches = JSON.parse(batchesStr);
                batches.forEach(b => {
                    const exp = b.tgl_expired ? `(Exp: ${b.tgl_expired})` : '(Tanpa Exp)';
                    const optB = document.createElement('option');
                    optB.value = b.id;
                    optB.text = `Batch ${b.no_batch} - Sisa ${b.qty_sisa} ${satuan} ${exp}`;
                    selBatch.appendChild(optB);
                });
            } catch(e) {}
        }
    }
</script>
@endpush
@endsection
