@extends('layouts.app')

@section('title', 'Kasir POS - Gudang Ku')

@section('content')
<div class="h-[calc(100vh-140px)] flex flex-col lg:flex-row gap-6">

    <!-- Kolom Kiri: Katalog & Pencarian Barang (Shopee-Style Fast Grid) -->
    <div class="flex-1 flex flex-col bg-white rounded-2xl border border-cream-200 shadow-sm overflow-hidden">
        
        <!-- Search & Filter Tabs Header -->
        <div class="p-4 border-b border-gray-100 space-y-3">
            <div class="flex items-center gap-2">
                <div class="relative flex-1">
                    <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3.5 top-3"></i>
                    <input type="text" id="posSearch" oninput="filterProducts()" 
                           placeholder="Ketik nama atau scan barcode (cth: Indomie, Beras, Rokok)..." 
                           class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none font-medium">
                </div>
                <div class="text-xs text-gray-500 bg-gray-50 px-3 py-2 rounded-xl font-mono border border-gray-200">
                    <span class="text-gray-400">Nota:</span> <span class="font-bold text-gray-800">{{ $nextNoNota }}</span>
                </div>
            </div>

            <!-- Category Pills -->
            <div class="flex gap-2 overflow-x-auto pb-1 text-xs whitespace-nowrap scrollbar-none" id="categoryPills">
                <button onclick="filterCategory('Semua', this)" 
                        class="cat-pill active px-3.5 py-1.5 rounded-xl font-bold bg-amber-600 text-white shadow-sm transition">
                    Semua
                </button>
                @foreach($kategoris as $kat)
                    <button onclick="filterCategory('{{ $kat }}', this)" 
                            class="cat-pill px-3.5 py-1.5 rounded-xl font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700 transition">
                        {{ $kat }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Product Grid (Scrollable) -->
        <div class="flex-1 p-4 overflow-y-auto">
            <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3.5" id="productGrid">
                @foreach($barangs as $b)
                    <div class="product-card bg-cream-50/40 hover:bg-amber-50/60 border border-cream-200 hover:border-amber-400 rounded-2xl p-3 flex flex-col justify-between transition-all cursor-pointer select-none group active:scale-95 shadow-sm"
                         data-id="{{ $b->id }}"
                         data-nama="{{ $b->nama }}"
                         data-kode="{{ $b->kode }}"
                         data-kategori="{{ $b->kategori }}"
                         data-harga="{{ $b->harga_jual }}"
                         data-stok="{{ $b->stok_total }}"
                         data-satuan="{{ $b->satuan_jual }}"
                         onclick="addToCart({{ $b->id }}, '{{ addslashes($b->nama) }}', {{ $b->harga_jual }}, {{ $b->stok_total }}, '{{ $b->satuan_jual }}')">
                        
                        <div>
                            <div class="flex items-center justify-between text-[10px] text-gray-400 mb-1">
                                <span class="font-mono">{{ $b->kode }}</span>
                                <span class="px-1.5 py-0.5 rounded-md bg-white border text-gray-600 font-medium">{{ $b->kategori }}</span>
                            </div>
                            <h3 class="font-bold text-gray-900 text-xs sm:text-sm line-clamp-2 leading-snug group-hover:text-amber-800 transition">
                                {{ $b->nama }}
                            </h3>
                        </div>

                        <div class="mt-3 pt-2 border-t border-cream-200/80 flex items-end justify-between">
                            <div>
                                <span class="text-[10px] text-gray-500 block">Ecer per {{ $b->satuan_jual }}</span>
                                <span class="font-black text-emerald-700 text-sm sm:text-base">
                                    Rp {{ number_format($b->harga_jual, 0, ',', '.') }}
                                </span>
                            </div>
                            <span class="text-[11px] font-bold px-2 py-0.5 rounded-full {{ $b->stok_total <= $b->min_stok ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700' }}">
                                Sisa {{ $b->stok_total }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div id="noProductsFound" class="hidden text-center py-16 text-gray-400">
                <i data-lucide="search-x" class="w-12 h-12 mx-auto mb-2 opacity-50"></i>
                <p class="text-sm font-semibold">Tidak ada barang yang cocok dengan pencarian.</p>
            </div>
        </div>

    </div>

    <!-- Kolom Kanan: Keranjang Belanja & Pembayaran Kasir -->
    <div class="w-full lg:w-96 bg-white rounded-2xl border border-cream-200 shadow-sm flex flex-col overflow-hidden">
        
        <!-- Cart Header -->
        <div class="p-4 bg-amber-500 text-white flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-2">
                <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                <h2 class="font-extrabold text-base tracking-tight">Keranjang Belanja</h2>
            </div>
            <button onclick="clearCart()" class="text-xs bg-white/20 hover:bg-white/30 px-2 py-1 rounded-lg font-semibold transition" title="Kosongkan Keranjang">
                Reset
            </button>
        </div>

        <!-- Cart Items List (Scrollable) -->
        <div id="cartItemsList" class="flex-1 p-3 overflow-y-auto divide-y divide-gray-100">
            <!-- Empty state -->
            <div id="cartEmptyState" class="h-full flex flex-col items-center justify-center text-gray-400 py-12">
                <div class="w-14 h-14 rounded-full bg-cream-100 flex items-center justify-center text-gray-300 mb-2">
                    <i data-lucide="shopping-cart" class="w-7 h-7"></i>
                </div>
                <p class="text-sm font-bold text-gray-500">Keranjang Masih Kosong</p>
                <p class="text-xs text-gray-400 mt-1">Klik barang di sebelah kiri untuk menambah pesanan</p>
            </div>
        </div>

        <!-- Cart Summary & Checkout Trigger -->
        <div class="p-4 bg-gray-50 border-t border-gray-200 space-y-3">
            <div class="space-y-1.5 text-xs text-gray-600">
                <div class="flex justify-between">
                    <span>Jumlah Item:</span>
                    <span id="cartTotalItems" class="font-bold text-gray-900">0 barang</span>
                </div>
                <div class="flex justify-between text-base font-black text-gray-900 pt-1 border-t border-gray-200">
                    <span>Total Tagihan:</span>
                    <span id="cartTotalPrice" class="text-emerald-700 text-xl font-extrabold">Rp 0</span>
                </div>
            </div>

            <button id="btnBayar" onclick="openPaymentModal()" disabled 
                    class="w-full py-3.5 bg-brand-700 hover:bg-brand-800 disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-black text-sm rounded-xl shadow-lg shadow-brand-700/20 flex items-center justify-center gap-2 transition active:scale-95">
                <i data-lucide="wallet" class="w-5 h-5"></i>
                <span>Proses Pembayaran (F4)</span>
            </button>
        </div>

    </div>

</div>

<!-- Modal Pembayaran & Kembalian (Flexible & Responsive) -->
<div id="modalPayment" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl w-full max-w-lg max-h-[92vh] flex flex-col shadow-2xl overflow-hidden my-auto animate-in fade-in zoom-in-95 duration-200">
        <!-- Sticky Header -->
        <div class="p-4 sm:p-5 bg-brand-800 text-white flex items-center justify-between flex-shrink-0">
            <div class="flex items-center gap-2">
                <i data-lucide="receipt-check" class="w-6 h-6 text-amber-400"></i>
                <div>
                    <h3 class="font-extrabold text-base">Pembayaran Transaksi</h3>
                    <p class="text-xs text-brand-200">Nota: <span class="font-mono font-bold">{{ $nextNoNota }}</span></p>
                </div>
            </div>
            <button type="button" onclick="closePaymentModal()" class="text-white/80 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form id="formCheckout" onsubmit="submitCheckout(event)" class="flex flex-col flex-1 overflow-hidden">
            @csrf

            <!-- Scrollable Body -->
            <div class="p-4 sm:p-6 space-y-4 text-xs overflow-y-auto flex-1">
                <!-- Total Yang Harus Dibayar -->
                <div class="bg-emerald-50 border border-brand-200 p-4 rounded-xl text-center">
                    <span class="text-xs font-bold uppercase tracking-wider text-brand-800">Total Tagihan Belanja</span>
                    <div id="modalTotalTagihan" class="text-3xl font-black text-brand-800 mt-0.5">
                        Rp 0
                    </div>
                    <span class="text-[10px] text-brand-600 block mt-1">Stok akan dipotong otomatis dengan sistem FEFO</span>
                </div>

                <!-- Pilihan Metode Pembayaran -->
                <div>
                    <label class="block font-bold text-gray-700 mb-1.5">Pilih Metode Pembayaran *</label>
                    <div class="grid grid-cols-4 gap-2 text-center">
                        <label class="cursor-pointer">
                            <input type="radio" name="metode_bayar" value="tunai" checked onchange="handlePaymentMethodChange()" class="peer sr-only">
                            <div class="p-2.5 rounded-xl border border-gray-300 peer-checked:border-brand-600 peer-checked:bg-brand-50 peer-checked:text-brand-800 font-bold hover:bg-gray-50 transition">
                                <i data-lucide="banknote" class="w-5 h-5 mx-auto mb-1 text-emerald-600"></i>
                                <span>Tunai</span>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="metode_bayar" value="qris" onchange="handlePaymentMethodChange()" class="peer sr-only">
                            <div class="p-2.5 rounded-xl border border-gray-300 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-800 font-bold hover:bg-gray-50 transition">
                                <i data-lucide="qr-code" class="w-5 h-5 mx-auto mb-1 text-blue-600"></i>
                                <span>QRIS</span>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="metode_bayar" value="transfer" onchange="handlePaymentMethodChange()" class="peer sr-only">
                            <div class="p-2.5 rounded-xl border border-gray-300 peer-checked:border-purple-600 peer-checked:bg-purple-50 peer-checked:text-purple-800 font-bold hover:bg-gray-50 transition">
                                <i data-lucide="smartphone" class="w-5 h-5 mx-auto mb-1 text-purple-600"></i>
                                <span>Transfer</span>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="metode_bayar" value="kasbon" onchange="handlePaymentMethodChange()" class="peer sr-only">
                            <div class="p-2.5 rounded-xl border border-gray-300 peer-checked:border-red-600 peer-checked:bg-red-50 peer-checked:text-red-800 font-bold hover:bg-gray-50 transition">
                                <i data-lucide="file-clock" class="w-5 h-5 mx-auto mb-1 text-red-600"></i>
                                <span>Kasbon</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Input Uang Diterima & Tombol Cepat Pecahan (Untuk Tunai) -->
                <div id="sectionTunai" class="space-y-3">
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Uang Diterima dari Pembeli (Rp) *</label>
                        <input type="number" id="inpBayar" required min="0" oninput="calculateKembalian()" 
                               placeholder="cth: 50000" 
                               class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-600 focus:outline-none font-black text-lg text-gray-900">
                    </div>

                    <!-- Tombol Pecahan Uang Cepat -->
                    <div class="flex flex-wrap gap-1.5" id="quickMoneyButtons">
                        <!-- Dinamis via JS -->
                    </div>

                    <!-- Kotak Kembalian -->
                    <div class="p-3 bg-gray-100 rounded-xl border border-gray-200 flex items-center justify-between">
                        <span class="font-bold text-gray-700 text-sm">Kembalian:</span>
                        <span id="lblKembalian" class="font-black text-xl text-emerald-700">Rp 0</span>
                    </div>
                </div>

                <!-- Nama Pelanggan (Wajib jika Kasbon) -->
                <div id="sectionPelanggan">
                    <label id="lblPelanggan" class="block font-bold text-gray-700 mb-1">Nama Pelanggan (Opsional)</label>
                    <input type="text" id="inpNamaPelanggan" placeholder="cth: Bu Siti / Mas Joko" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-600 focus:outline-none font-medium">
                </div>

                <div>
                    <label class="block font-semibold text-gray-500 mb-1">Catatan Transaksi</label>
                    <input type="text" id="inpCatatan" placeholder="cth: Diskon tetangga / titip barang" 
                           class="w-full px-3 py-1.5 border border-gray-300 rounded-xl focus:outline-none text-xs">
                </div>
            </div>

            <!-- Sticky Footer Actions -->
            <div class="flex justify-end gap-2 p-3 sm:p-4 bg-gray-50 border-t border-gray-100 flex-shrink-0">
                <button type="button" onclick="closePaymentModal()" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-bold">
                    Batal
                </button>
                <button type="submit" id="btnSubmitNota" 
                        class="px-6 py-2.5 bg-brand-700 hover:bg-brand-800 text-white rounded-xl font-extrabold text-sm shadow-md flex items-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Cetak Nota & Selesai</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // State Keranjang Belanja
    let cart = {}; // { barang_id: { id, nama, harga, qty, maxStok, satuan } }
    let currentCategory = 'Semua';

    function addToCart(id, nama, harga, maxStok, satuan) {
        if (maxStok <= 0) {
            alert('Stok barang ini habis!');
            return;
        }

        if (cart[id]) {
            if (cart[id].qty >= maxStok) {
                alert(`Maksimal stok tersedia hanya ${maxStok} ${satuan}`);
                return;
            }
            cart[id].qty++;
        } else {
            cart[id] = { id, nama, harga, qty: 1, maxStok, satuan };
        }

        renderCart();
    }

    function updateQty(id, delta) {
        if (!cart[id]) return;
        const newQty = cart[id].qty + delta;

        if (newQty <= 0) {
            delete cart[id];
        } else if (newQty > cart[id].maxStok) {
            alert(`Maksimal stok tersedia hanya ${cart[id].maxStok} ${cart[id].satuan}`);
        } else {
            cart[id].qty = newQty;
        }

        renderCart();
    }

    function clearCart() {
        if (Object.keys(cart).length === 0) return;
        if (confirm('Kosongkan semua item di keranjang?')) {
            cart = {};
            renderCart();
        }
    }

    function renderCart() {
        const list = document.getElementById('cartItemsList');
        const empty = document.getElementById('cartEmptyState');
        const items = Object.values(cart);

        if (items.length === 0) {
            list.innerHTML = '';
            list.appendChild(empty);
            document.getElementById('cartTotalItems').innerText = '0 barang';
            document.getElementById('cartTotalPrice').innerText = 'Rp 0';
            document.getElementById('btnBayar').disabled = true;
            return;
        }

        let html = '';
        let totalItems = 0;
        let totalPrice = 0;

        items.forEach(item => {
            const subtotal = item.qty * item.harga;
            totalItems += item.qty;
            totalPrice += subtotal;

            html += `
                <div class="py-2.5 flex items-center justify-between text-xs">
                    <div class="flex-1 pr-2">
                        <h4 class="font-bold text-gray-900 leading-tight">${item.nama}</h4>
                        <span class="text-[11px] text-gray-500">Rp ${item.harga.toLocaleString('id-ID')} &times; ${item.qty} ${item.satuan}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="flex items-center border border-gray-200 rounded-lg bg-gray-50">
                            <button onclick="updateQty(${item.id}, -1)" class="w-6 h-6 flex items-center justify-center font-bold text-gray-600 hover:bg-gray-200 rounded-l-lg">-</button>
                            <span class="w-7 text-center font-bold text-xs">${item.qty}</span>
                            <button onclick="updateQty(${item.id}, 1)" class="w-6 h-6 flex items-center justify-center font-bold text-gray-600 hover:bg-gray-200 rounded-r-lg">+</button>
                        </div>
                        <span class="w-20 text-right font-black text-gray-900">
                            Rp ${subtotal.toLocaleString('id-ID')}
                        </span>
                    </div>
                </div>
            `;
        });

        list.innerHTML = html;
        document.getElementById('cartTotalItems').innerText = `${totalItems} barang`;
        document.getElementById('cartTotalPrice').innerText = `Rp ${totalPrice.toLocaleString('id-ID')}`;
        document.getElementById('btnBayar').disabled = false;
        lucide.createIcons();
    }

    function filterCategory(cat, btn) {
        currentCategory = cat;
        document.querySelectorAll('.cat-pill').forEach(p => {
            p.classList.remove('active', 'bg-amber-600', 'text-white', 'shadow-sm');
            p.classList.add('bg-gray-100', 'text-gray-700');
        });
        btn.classList.add('active', 'bg-amber-600', 'text-white', 'shadow-sm');
        btn.classList.remove('bg-gray-100', 'text-gray-700');

        filterProducts();
    }

    function filterProducts() {
        const query = document.getElementById('posSearch').value.toLowerCase().trim();
        const cards = document.querySelectorAll('.product-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const nama = card.getAttribute('data-nama').toLowerCase();
            const kode = card.getAttribute('data-kode').toLowerCase();
            const kat = card.getAttribute('data-kategori');

            const matchSearch = !query || nama.includes(query) || kode.includes(query);
            const matchCat = currentCategory === 'Semua' || kat === currentCategory;

            if (matchSearch && matchCat) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        });

        document.getElementById('noProductsFound').classList.toggle('hidden', visibleCount > 0);
    }

    // Modal Pembayaran Logic
    function getCartTotal() {
        return Object.values(cart).reduce((sum, item) => sum + (item.qty * item.harga), 0);
    }

    function openPaymentModal() {
        const total = getCartTotal();
        if (total <= 0) return;

        document.getElementById('modalTotalTagihan').innerText = `Rp ${total.toLocaleString('id-ID')}`;
        document.getElementById('inpBayar').value = total;
        document.getElementById('lblKembalian').innerText = 'Rp 0';
        document.getElementById('inpNamaPelanggan').value = '';
        document.getElementById('inpCatatan').value = '';

        // Generate Tombol Cepat Pecahan Uang
        renderQuickMoneyButtons(total);

        handlePaymentMethodChange();
        document.getElementById('modalPayment').classList.remove('hidden');
    }

    function closePaymentModal() {
        document.getElementById('modalPayment').classList.add('hidden');
    }

    function renderQuickMoneyButtons(total) {
        const container = document.getElementById('quickMoneyButtons');
        const denominations = [total, 10000, 20000, 50000, 100000];
        // Unique and >= total (kecuali uang pas)
        let set = new Set();
        set.add(total);
        [10000, 20000, 50000, 100000, 200000].forEach(d => {
            if (d >= total) set.add(d);
        });

        let html = '';
        set.forEach(denom => {
            const isUangPas = denom === total;
            html += `
                <button type="button" onclick="setBayarAmount(${denom})" 
                        class="px-2.5 py-1.5 rounded-lg border border-gray-300 bg-white hover:bg-gray-100 font-bold text-gray-700 text-[11px]">
                    ${isUangPas ? 'Uang Pas (Rp ' + denom.toLocaleString('id-ID') + ')' : 'Rp ' + denom.toLocaleString('id-ID')}
                </button>
            `;
        });

        container.innerHTML = html;
    }

    function setBayarAmount(val) {
        document.getElementById('inpBayar').value = val;
        calculateKembalian();
    }

    function calculateKembalian() {
        const total = getCartTotal();
        const bayar = parseFloat(document.getElementById('inpBayar').value) || 0;
        const kembalian = Math.max(0, bayar - total);

        document.getElementById('lblKembalian').innerText = `Rp ${kembalian.toLocaleString('id-ID')}`;

        const metode = document.querySelector('input[name="metode_bayar"]:checked').value;
        if (metode === 'tunai' && bayar < total) {
            document.getElementById('lblKembalian').innerText = 'Uang Kurang!';
            document.getElementById('lblKembalian').classList.add('text-red-600');
            document.getElementById('lblKembalian').classList.remove('text-emerald-700');
        } else {
            document.getElementById('lblKembalian').classList.remove('text-red-600');
            document.getElementById('lblKembalian').classList.add('text-emerald-700');
        }
    }

    function handlePaymentMethodChange() {
        const metode = document.querySelector('input[name="metode_bayar"]:checked').value;
        const sectionTunai = document.getElementById('sectionTunai');
        const inpBayar = document.getElementById('inpBayar');
        const lblPelanggan = document.getElementById('lblPelanggan');
        const inpNamaPelanggan = document.getElementById('inpNamaPelanggan');

        const total = getCartTotal();

        if (metode === 'tunai') {
            sectionTunai.classList.remove('hidden');
            inpBayar.required = true;
            inpBayar.value = total;
            lblPelanggan.innerText = 'Nama Pelanggan (Opsional)';
            inpNamaPelanggan.required = false;
            calculateKembalian();
        } else if (metode === 'kasbon') {
            sectionTunai.classList.add('hidden');
            inpBayar.required = false;
            inpBayar.value = 0;
            lblPelanggan.innerText = 'Nama Pelanggan Kasbon (Wajib!) *';
            inpNamaPelanggan.required = true;
            inpNamaPelanggan.focus();
        } else {
            // QRIS / Transfer
            sectionTunai.classList.add('hidden');
            inpBayar.required = false;
            inpBayar.value = total;
            lblPelanggan.innerText = 'Nama Pelanggan / No. Referensi (Opsional)';
            inpNamaPelanggan.required = false;
        }
    }

    async function submitCheckout(e) {
        e.preventDefault();
        const items = Object.values(cart).map(item => ({
            barang_id: item.id,
            qty: item.qty
        }));

        if (items.length === 0) {
            alert('Keranjang belanja kosong!');
            return;
        }

        const metode = document.querySelector('input[name="metode_bayar"]:checked').value;
        const total = getCartTotal();
        const bayar = parseFloat(document.getElementById('inpBayar').value) || 0;

        if (metode === 'tunai' && bayar < total) {
            alert('Uang pembayaran masih kurang dari total tagihan!');
            return;
        }

        const payload = {
            items: items,
            metode_bayar: metode,
            jumlah_bayar: bayar,
            nama_pelanggan: document.getElementById('inpNamaPelanggan').value,
            catatan: document.getElementById('inpCatatan').value,
        };

        const btn = document.getElementById('btnSubmitNota');
        btn.disabled = true;
        btn.innerText = 'Memproses Transaksi...';

        try {
            const response = await fetch("{{ route('penjualan.checkout') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(payload)
            });

            const data = await response.json();

            if (data.success) {
                // Redirect langsung ke halaman nota/cetak
                window.location.href = data.nota_url;
            } else {
                alert('Gagal: ' + data.message);
                btn.disabled = false;
                btn.innerText = 'Cetak Nota & Selesai';
            }
        } catch (err) {
            alert('Terjadi kesalahan saat memproses checkout.');
            btn.disabled = false;
            btn.innerText = 'Cetak Nota & Selesai';
        }
    }
</script>
@endpush
@endsection
