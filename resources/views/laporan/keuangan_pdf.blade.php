<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan - {{ $user->displayNameToko }}</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1f2937;
            line-height: 1.45;
            margin: 0;
            padding: 0;
        }
        .header {
            border-bottom: 3px solid #15803d;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .brand-title {
            font-size: 20px;
            font-weight: bold;
            color: #166534;
            margin: 0;
        }
        .brand-sub {
            font-size: 10px;
            color: #4b5563;
            margin-top: 2px;
        }
        .report-title {
            text-align: right;
        }
        .report-title h2 {
            font-size: 15px;
            color: #111827;
            margin: 0 0 3px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .badge-periode {
            display: inline-block;
            background-color: #dcfce7;
            color: #166534;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 10px;
        }
        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #166534;
            border-left: 4px solid #15803d;
            padding-left: 8px;
            margin: 16px 0 8px 0;
            text-transform: uppercase;
        }
        .summary-grid {
            width: 100%;
            border-collapse: separate;
            border-spacing: 6px 0;
            margin: 0 -6px 12px -6px;
        }
        .summary-card {
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 10px;
            width: 25%;
            vertical-align: top;
        }
        .summary-card.highlight {
            background-color: #f0fdf4;
            border-color: #86efac;
        }
        .summary-card.danger {
            background-color: #fef2f2;
            border-color: #fecaca;
        }
        .card-label {
            font-size: 9px;
            text-transform: uppercase;
            color: #6b7280;
            font-weight: bold;
            margin-bottom: 4px;
        }
        .card-value {
            font-size: 14px;
            font-weight: bold;
            color: #111827;
        }
        .card-value.green { color: #15803d; }
        .card-value.amber { color: #d97706; }
        .card-value.red { color: #dc2626; }
        .card-note {
            font-size: 9px;
            color: #6b7280;
            margin-top: 3px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        table.data-table th {
            background-color: #166534;
            color: #ffffff;
            text-align: left;
            padding: 6px 8px;
            font-size: 10px;
            font-weight: bold;
        }
        table.data-table td {
            padding: 6px 8px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 10px;
        }
        table.data-table tr:nth-child(even) td {
            background-color: #f9fafb;
        }
        table.pnl-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            border: 1px solid #d1d5db;
        }
        table.pnl-table td {
            padding: 7px 10px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 11px;
        }
        table.pnl-table tr.total-row td {
            background-color: #f0fdf4;
            font-weight: bold;
            font-size: 12px;
            color: #166534;
            border-top: 2px solid #15803d;
        }
        table.pnl-table tr.sub-row td {
            background-color: #f9fafb;
            font-weight: bold;
        }
        .text-right { text-align: right !important; }
        .text-center { text-align: center !important; }
        .text-red { color: #dc2626; }
        .text-green { color: #15803d; }
        .text-muted { color: #6b7280; }
        .footer {
            margin-top: 24px;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
            font-size: 9px;
            color: #6b7280;
        }
        .signature-box {
            margin-top: 24px;
            width: 100%;
        }
        .signature-box td {
            width: 50%;
            vertical-align: top;
        }
    </style>
</head>
<body>

    <!-- Header Toko & Judul Laporan -->
    <div class="header">
        <table class="header-table">
            <tr>
                <td style="width: 55%; vertical-align: top;">
                    <div class="brand-title">{{ $user->displayNameToko }}</div>
                    <div class="brand-sub">
                        Pemilik: <strong>{{ $user->name }}</strong>
                        @if($user->no_hp) &bull; Telp: {{ $user->no_hp }} @endif
                    </div>
                    @if($user->alamat_toko)
                        <div class="brand-sub">{{ $user->alamat_toko }}</div>
                    @endif
                </td>
                <td class="report-title" style="width: 45%; vertical-align: top;">
                    <h2>Laporan Keuangan</h2>
                    <div class="badge-periode">{{ $labelPeriode }}</div>
                    <div class="brand-sub" style="margin-top: 4px;">Dicetak: {{ $printedAt }}</div>
                </td>
            </tr>
        </table>
    </div>

    <!-- 4 Kartu Ringkasan Utama -->
    <table class="summary-grid">
        <tr>
            <td class="summary-card">
                <div class="card-label">Total Omzet</div>
                <div class="card-value">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
                <div class="card-note">{{ $jumlahTransaksi }} transaksi selesai</div>
            </td>
            <td class="summary-card">
                <div class="card-label">Laba Kotor</div>
                <div class="card-value amber">Rp {{ number_format($labaKotor, 0, ',', '.') }}</div>
                <div class="card-note">Margin {{ $marginPersen }}% dari omzet</div>
            </td>
            <td class="summary-card danger">
                <div class="card-label">Kerugian Stok</div>
                <div class="card-value red">Rp {{ number_format($totalKerugian, 0, ',', '.') }}</div>
                <div class="card-note">Rusak / Expired / Pribadi</div>
            </td>
            <td class="summary-card highlight">
                <div class="card-label">Laba Bersih Akhir</div>
                <div class="card-value {{ $labaBersihAkhir >= 0 ? 'green' : 'red' }}">
                    Rp {{ number_format($labaBersihAkhir, 0, ',', '.') }}
                </div>
                <div class="card-note">Laba kotor - kerugian stok</div>
            </td>
        </tr>
    </table>

    <!-- Laporan Laba Rugi Ringkas -->
    <div class="section-title">1. Ringkasan Laba Rugi &amp; Posisi Aset</div>
    <table class="pnl-table">
        <tr>
            <td>Total Pendapatan Penjualan (Omzet)</td>
            <td class="text-right"><strong>Rp {{ number_format($totalOmzet, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td>Harga Pokok Penjualan / Modal Barang Terjual (FEFO)</td>
            <td class="text-right text-red">- Rp {{ number_format($totalModal, 0, ',', '.') }}</td>
        </tr>
        <tr class="sub-row">
            <td>Laba Kotor Penjualan (Margin {{ $marginPersen }}%)</td>
            <td class="text-right">Rp {{ number_format($labaKotor, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Total Kerugian Stok Keluar (Rusak / Expired / Dipakai Pribadi)</td>
            <td class="text-right text-red">- Rp {{ number_format($totalKerugian, 0, ',', '.') }}</td>
        </tr>
        <tr class="total-row">
            <td>LABA BERSIH AKHIR PERIODE INI</td>
            <td class="text-right">Rp {{ number_format($labaBersihAkhir, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="text-muted">Informasi Tambahan: Total Belanja Kulakan / Restock Periode Ini</td>
            <td class="text-right text-muted">Rp {{ number_format($totalBelanjaKulakan, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="text-muted">Informasi Tambahan: Nilai Aset Stok Gudang Saat Ini (Stok x Modal WAC)</td>
            <td class="text-right text-muted">Rp {{ number_format($nilaiAsetStok, 0, ',', '.') }}</td>
        </tr>
    </table>

    <!-- Rincian Metode Pembayaran -->
    <div class="section-title">2. Rincian Pembayaran Pelanggan</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Metode Pembayaran</th>
                <th class="text-center">Jumlah Transaksi</th>
                <th class="text-right">Total Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($metodeBayarRekap as $mb)
                <tr>
                    <td><strong>{{ strtoupper($mb->metode_bayar) }}</strong></td>
                    <td class="text-center">{{ $mb->jumlah }} nota</td>
                    <td class="text-right">Rp {{ number_format($mb->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">Belum ada transaksi penjualan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Top Barang Terlaris -->
    <div class="section-title">3. Barang Terlaris Periode Ini</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 6%;" class="text-center">No</th>
                <th>Nama Barang</th>
                <th class="text-center">Qty Terjual</th>
                <th class="text-right">Omzet</th>
                <th class="text-right">Laba</th>
            </tr>
        </thead>
        <tbody>
            @forelse($topBarang as $idx => $tb)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td><strong>{{ $tb->barang ? $tb->barang->nama : 'Barang Terhapus' }}</strong></td>
                    <td class="text-center">{{ $tb->total_qty }} {{ $tb->barang ? $tb->barang->satuan_jual : '' }}</td>
                    <td class="text-right">Rp {{ number_format($tb->total_omzet, 0, ',', '.') }}</td>
                    <td class="text-right text-green">Rp {{ number_format($tb->total_untung, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada data penjualan barang pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Rincian Kerugian Stok Keluar jika ada -->
    @if($kerugianByTipe->isNotEmpty())
        <div class="section-title">4. Rincian Stok Keluar &amp; Kerugian</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kategori Keluar</th>
                    <th class="text-center">Jumlah Catatan</th>
                    <th class="text-center">Total Qty</th>
                    <th class="text-right">Total Nilai Kerugian</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kerugianByTipe as $kt)
                    <tr>
                        <td><strong>{{ ucfirst(str_replace('_', ' ', $kt->tipe_keluar)) }}</strong></td>
                        <td class="text-center">{{ $kt->jumlah_kasus }} kali</td>
                        <td class="text-center">{{ $kt->total_qty }}</td>
                        <td class="text-right text-red">Rp {{ number_format($kt->total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- Daftar Transaksi Penjualan -->
    <div class="section-title">{{ $kerugianByTipe->isNotEmpty() ? '5' : '4' }}. Daftar Transaksi Penjualan {{ $transaksis->count() >= 100 ? '(100 Terbaru)' : '' }}</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>No. Nota</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Metode</th>
                <th class="text-right">Omzet</th>
                <th class="text-right">Modal</th>
                <th class="text-right">Laba</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksis as $trx)
                <tr>
                    <td><strong>{{ $trx->no_nota }}</strong></td>
                    <td>{{ $trx->tgl_transaksi->translatedFormat('d M Y H:i') }}</td>
                    <td>{{ $trx->nama_pelanggan ?: '-' }}</td>
                    <td>{{ strtoupper($trx->metode_bayar) }}</td>
                    <td class="text-right">Rp {{ number_format($trx->total_belanja, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($trx->total_modal, 0, ',', '.') }}</td>
                    <td class="text-right text-green">Rp {{ number_format($trx->total_keuntungan, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Tidak ada transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Tanda Tangan -->
    <table class="signature-box">
        <tr>
            <td></td>
            <td class="text-center">
                <div>Mengetahui, Pemilik Toko</div>
                <div style="height: 48px;"></div>
                <div><strong>( {{ $user->name }} )</strong></div>
                <div class="text-muted">{{ $user->displayNameToko }}</div>
            </td>
        </tr>
    </table>

    <div class="footer">
        Dokumen ini dibuat secara otomatis oleh sistem <strong>Gudang Ku</strong> pada {{ $printedAt }}.
    </div>
</body>
</html>
