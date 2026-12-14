<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Gudang Ku</title>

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

    <div class="w-full max-w-md">
        <!-- Logo & Brand Header -->
        <div class="text-center mb-8">
            <div class="inline-flex w-16 h-16 rounded-2xl bg-brand-700 items-center justify-center text-white shadow-xl shadow-brand-800/20 mb-3">
                <i data-lucide="store" class="w-8 h-8"></i>
            </div>
            <h1 class="text-3xl font-extrabold tracking-tight text-brand-900">
                <span>Gudang</span><span class="text-amber-600">Ku</span>
            </h1>
            <p class="text-xs text-gray-500 font-medium mt-1">Sistem Manajemen Stok & Kasir Toko Kelontong</p>
        </div>

        <!-- Card Login -->
        <div class="bg-white rounded-3xl border border-cream-200 shadow-xl shadow-gray-200/50 p-8">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-900">Masuk ke Akun Anda</h2>
                <p class="text-xs text-gray-500 mt-1">Kelola stok dan catat transaksi toko hari ini</p>
            </div>

            <!-- Flash Error -->
            @if(session('error'))
                <div class="mb-4 bg-red-50 border border-red-200 text-red-800 p-3.5 rounded-xl text-xs flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-red-600 flex-shrink-0"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 p-3.5 rounded-xl text-xs flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600 flex-shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4 text-xs">
                @csrf

                <div>
                    <label class="block font-bold text-gray-700 mb-1.5">Alamat Email *</label>
                    <div class="relative">
                        <i data-lucide="mail" class="w-4 h-4 text-gray-400 absolute left-3.5 top-3.5"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus 
                               placeholder="nama@email.com" 
                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-600 focus:outline-none text-sm font-medium @error('email') border-red-500 @enderror">
                    </div>
                    @error('email')
                        <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-bold text-gray-700 mb-1.5">Kata Sandi *</label>
                    <div class="relative">
                        <i data-lucide="lock" class="w-4 h-4 text-gray-400 absolute left-3.5 top-3.5"></i>
                        <input type="password" name="password" id="inpPassword" required 
                               placeholder="Masukkan kata sandi..." 
                               class="w-full pl-10 pr-10 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-600 focus:outline-none text-sm font-medium">
                        <button type="button" onclick="togglePasswordVisibility()" class="absolute right-3.5 top-3.5 text-gray-400 hover:text-gray-600">
                            <i data-lucide="eye" id="eyeIcon" class="w-4 h-4"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-gray-600">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded text-brand-700 focus:ring-brand-600 border-gray-300">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <button type="submit" 
                        class="w-full py-3.5 bg-brand-700 hover:bg-brand-800 text-white font-extrabold text-sm rounded-xl shadow-lg shadow-brand-700/25 transition active:scale-95 flex items-center justify-center gap-2 mt-2">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    <span>Masuk ke Toko</span>
                </button>
            </form>

            <!-- Link Register / Buat Akun Baru -->
            <div class="mt-6 pt-6 border-t border-gray-100 text-center text-xs text-gray-500">
                <span>Belum punya akun toko?</span>
                <a href="{{ route('register') }}" class="font-bold text-brand-700 hover:underline ml-1">
                    Daftar / Buat Akun Baru
                </a>
            </div>

            <!-- Default Demo Account Badge -->
            <div class="mt-4 p-3 bg-cream-100 rounded-xl border border-cream-200 text-center text-[11px] text-gray-600">
                <span class="font-bold text-gray-700">Akun Awal Bawaan:</span><br>
                Email: <code class="font-mono font-bold text-brand-800">admin@gudangku.com</code> &bull; Sandi: <code class="font-mono font-bold text-brand-800">admin123</code>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function togglePasswordVisibility() {
            const input = document.getElementById('inpPassword');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                input.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        }
    </script>
</body>
</html>
