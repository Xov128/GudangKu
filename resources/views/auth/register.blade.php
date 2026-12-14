<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Toko Baru - Gudang Ku</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        },
                        amber: {
                            500: '#f59e0b',
                            600: '#d97706',
                        },
                        cream: {
                            50: '#FDFBF7',
                            100: '#F8F5EE',
                            200: '#EFE9DC',
                        }
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="min-h-screen bg-[#FAF7F2] flex items-center justify-center p-4 font-sans text-gray-800">

    <div class="w-full max-w-lg my-8">
        <!-- Brand Header -->
        <div class="text-center mb-6">
            <div class="inline-flex w-16 h-16 rounded-2xl bg-brand-700 items-center justify-center text-white shadow-xl shadow-brand-800/20 mb-3">
                <i data-lucide="store" class="w-8 h-8"></i>
            </div>
            <h1 class="text-3xl font-extrabold tracking-tight text-brand-900">
                <span>Gudang</span><span class="text-amber-600">Ku</span>
            </h1>
            <p class="text-xs text-gray-500 font-medium mt-1">Sistem Manajemen Stok & Kasir Toko Kelontong</p>
        </div>

        <!-- Card Register -->
        <div class="bg-white rounded-3xl border border-cream-200 shadow-xl shadow-gray-200/50 p-6 sm:p-8">
            <div class="mb-6">
                <h2 class="text-xl font-black text-gray-900">Daftarkan Toko Baru</h2>
                <p class="text-xs text-gray-500 mt-1">Setiap akun memiliki database stok & kasir mandiri terpisah</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4 text-xs">
                @csrf

                <!-- Informasi Toko -->
                <div class="p-4 bg-brand-50/70 border border-brand-200 rounded-2xl space-y-3">
                    <span class="font-extrabold text-brand-900 text-xs flex items-center gap-1.5">
                        <i data-lucide="store" class="w-4 h-4 text-brand-700"></i>
                        Identitas Usaha / Toko
                    </span>

                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Nama Toko / Usaha *</label>
                        <div class="relative">
                            <i data-lucide="building-2" class="w-4 h-4 text-gray-400 absolute left-3.5 top-3"></i>
                            <input type="text" name="nama_toko" value="{{ old('nama_toko') }}" required 
                                   placeholder="cth: Toko Madura Barokah / Warung Berkah Bu Siti" 
                                   class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-600 focus:outline-none text-xs font-bold @error('nama_toko') border-red-500 @enderror">
                        </div>
                        @error('nama_toko')
                            <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-gray-600 mb-1">No. HP / WhatsApp (Nota)</label>
                            <input type="text" name="no_hp" value="{{ old('no_hp') }}" 
                                   placeholder="cth: 08123456789" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-600 focus:outline-none text-xs">
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-600 mb-1">Alamat Singkat Toko</label>
                            <input type="text" name="alamat_toko" value="{{ old('alamat_toko') }}" 
                                   placeholder="cth: Jl. Merdeka No. 12" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-600 focus:outline-none text-xs">
                        </div>
                    </div>
                </div>

                <!-- Informasi Akun Pemilik -->
                <div>
                    <label class="block font-bold text-gray-700 mb-1.5">Nama Lengkap Pemilik *</label>
                    <div class="relative">
                        <i data-lucide="user" class="w-4 h-4 text-gray-400 absolute left-3.5 top-3"></i>
                        <input type="text" name="name" value="{{ old('name') }}" required 
                               placeholder="cth: H. Achmad Fauzi" 
                               class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-600 focus:outline-none text-xs font-medium @error('name') border-red-500 @enderror">
                    </div>
                    @error('name')
                        <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-bold text-gray-700 mb-1.5">Alamat Email *</label>
                    <div class="relative">
                        <i data-lucide="mail" class="w-4 h-4 text-gray-400 absolute left-3.5 top-3"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required 
                               placeholder="nama@email.com" 
                               class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-600 focus:outline-none text-xs font-medium @error('email') border-red-500 @enderror">
                    </div>
                    @error('email')
                        <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-gray-700 mb-1.5">Kata Sandi (Min 6 kar) *</label>
                        <div class="relative">
                            <i data-lucide="lock" class="w-4 h-4 text-gray-400 absolute left-3.5 top-3"></i>
                            <input type="password" name="password" required 
                                   placeholder="Kata sandi..." 
                                   class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-600 focus:outline-none text-xs font-medium @error('password') border-red-500 @enderror">
                        </div>
                        @error('password')
                            <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 mb-1.5">Ulangi Kata Sandi *</label>
                        <div class="relative">
                            <i data-lucide="check-check" class="w-4 h-4 text-gray-400 absolute left-3.5 top-3"></i>
                            <input type="password" name="password_confirmation" required 
                                   placeholder="Ulangi sandi..." 
                                   class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-600 focus:outline-none text-xs font-medium">
                        </div>
                    </div>
                </div>

                <button type="submit" 
                        class="w-full py-3.5 bg-brand-700 hover:bg-brand-800 text-white font-extrabold text-sm rounded-xl shadow-lg shadow-brand-700/25 transition active:scale-95 flex items-center justify-center gap-2 mt-4">
                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                    <span>Daftarkan Akun & Buka Toko</span>
                </button>
            </form>

            <div class="mt-6 pt-6 border-t border-gray-100 text-center text-xs text-gray-500">
                <span>Sudah memiliki akun toko?</span>
                <a href="{{ route('login') }}" class="font-bold text-brand-700 hover:underline ml-1">
                    Masuk ke Sini
                </a>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
