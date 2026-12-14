# 🏪 Gudang Ku - Sistem Manajemen Stok & Kasir POS Toko Kelontong / Warung

**Gudang Ku** adalah aplikasi web berbasis **Laravel** yang dirancang khusus untuk operasional toko kelontong, warung Madura, dan UMKM retail. Database saat ini telah disetel **bersih mulai dari 0 (nol)** dan dilengkapi dengan **sistem autentikasi (Login & Registrasi Pemilik Toko)**.

---

## 🔐 Akun Masuk (Autentikasi)

Sistem saat ini dilindungi login agar hanya pemilik toko atau kasir yang berwenang yang dapat mengakses data stok dan keuangan.

### Akun Bawaan (Default):
* **Email:** `admin@gudangku.com`
* **Kata Sandi:** `admin123`

> *Atau Anda juga bisa langsung mendaftarkan akun baru pemilik toko Anda sendiri melalui halaman **Daftar Akun Baru** (`/register`).*

---

## 🌟 Fitur Utama & Logika Bisnis

### 1. Mulai dari Nol (Clean State)
* Seluruh data barang, batch kedaluwarsa, riwayat transaksi, dan catatan kerugian saat ini **0 (bersih)**.
* Anda dapat mulai menginput master barang asli toko Anda melalui tombol **"Tambah Barang Baru"** di menu **Stok Barang**.

### 2. Konversi Satuan Beli ke Jual Eceran
* Toko kulakan dalam satuan besar (**Dus, Slop, Karung, Bal, Peti**) tetapi menjual secara eceran (**Bungkus, Pcs, Sak 5kg, Kg, Butir**).
* Sistem secara otomatis mengalikan jumlah saat restock ke satuan eceran terkecil.

### 3. Weighted Average Cost (WAC) / Modal Rata-rata Tertimbang
Harga modal barang sering kali berubah-ubah setiap kali kulakan. Gudang Ku menggunakan rumus WAC otomatis:
$$\text{Modal Baru} = \frac{(\text{Stok Lama} \times \text{Modal Lama}) + \text{Total Biaya Kulakan Baru}}{\text{Stok Lama} + \text{Tambahan Stok Baru}}$$

### 4. Antrian Stok FEFO (*First Expired, First Out*)
* Setiap kali barang masuk, sistem mencatat **nomor batch** beserta tanggal kedaluwarsanya.
* Saat transaksi di kasir, sistem secara otomatis memotong stok dari batch dengan **tanggal expired paling dekat** terlebih dahulu.

### 5. Kasir Cepat (Shopee-Style POS)
* Pencarian instan dan tab kategori barang.
* Keranjang belanja interaktif dengan tombol kuantitas cepat.
* Mendukung 4 metode pembayaran:
  * **Tunai**: Tombol pecahan uang cepat (Rp 10.000, 20.000, 50.000, 100.000, Uang Pas) + kalkulator otomatis kembalian.
  * **QRIS**: Pembayaran non-tunai langsung lunas.
  * **Transfer**: Pembayaran via bank / e-wallet.
  * **Kasbon**: Catatan hutang tempo khusus pelanggan/tetangga warung.
* Cetak struk/nota thermal (58mm/80mm) yang siap diprint langsung dari browser.

### 6. Pemisahan Uang Pribadi vs Modal Toko (Barang Rusak & Keluar)
* Modul khusus untuk mencatat:
  * `Dipakai Sendiri` (Konsumsi pribadi keluarga pemilik toko)
  * `Rusak / Pecah` (Telur pecah, botol bocor)
  * `Expired Dibuang` (Barang kedaluwarsa)
* Mengurangi stok fisik di gudang dan mencatatnya sebagai beban kerugian riil, **bukan** omzet penjualan palsu.

### 7. Asisten AI Pintar (*Read-Only*)
* Tombol "Tanya AI Asisten" di pojok kanan atas di seluruh halaman untuk tanya stok atau laba secara natural.

---

## 🎨 Palet Desain UI

* **Hijau Toko (`#15803D`)**: Warna utama (kepercayaan & pertumbuhan usaha).
* **Kuning Amber (`#D97706`)**: Warna aksen tombol kasir & tag harga warung.
* **Krem Hangat (`#FAF7F2`)**: Latar belakang lembut yang tidak silau di mata.
* **Merah Bata (`#DC2626`)**: Tanda peringatan stok menipis dan barang kedaluwarsa.
* **Abu Gelap (`#1F2937`)**: Keterbacaan teks kontras tinggi.

---

## 🚀 Cara Menjalankan Aplikasi

### 1. Masuk ke Folder Proyek
```bash
<<<<<<< HEAD
cd "C:\Users\kopla\.gemini\antigravity\scratch\gudangku"
=======
cd lokasiFilenya
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
```

### 2. Jalankan Server Laravel
```bash
php artisan serve
```

### 3. Buka di Browser
Akses URL berikut:
👉 **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

---

## 🧪 Automated Testing
Seluruh fitur termasuk flow autentikasi diuji dengan PHPUnit:
```bash
php vendor/phpunit/phpunit/phpunit
```
Hasil: **15 tests, 47 assertions passed (100% SUCCESS)**.
