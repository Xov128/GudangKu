<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Gudang Ku</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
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
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        },
                        amber: {
                            500: '#f59e0b',
                            600: '#d97706',
                            700: '#b45309',
                        },
                        cream: {
                            50: '#FDFBF7',
                            100: '#F8F5EE',
                            200: '#EFE9DC',
                        },
                        charcoal: {
                            700: '#374151',
                            800: '#1F2937',
                            900: '#111827',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
<<<<<<< HEAD
        html {
            font-size: 17.5px;
        }
=======
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
        body {
            background-color: #FAF7F2;
            color: #1F2937;
        }
<<<<<<< HEAD
        /* Pastikan label kecil tetap mudah dibaca pemilik warung */
        .text-\[10px\], .text-\[11px\], .text-\[9px\] {
            font-size: 0.78rem !important;
            line-height: 1.25 !important;
        }
=======
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #F1ECE1;
        }
        ::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col font-sans antialiased text-charcoal-800">

    <!-- Header & Navigation -->
    <header class="bg-white border-b border-cream-200 sticky top-0 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo & Brand -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-xl bg-brand-700 flex items-center justify-center text-white shadow-md shadow-brand-700/20">
                            <i data-lucide="store" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <div class="font-extrabold text-xl tracking-tight text-brand-800 flex items-center gap-1.5">
                                <span>Gudang</span><span class="text-amber-600">Ku</span>
                            </div>
                            <p class="text-[10px] text-brand-800 font-bold -mt-1 line-clamp-1">
                                {{ Auth::check() && Auth::user()->nama_toko ? Auth::user()->nama_toko : 'Manajemen Stok & Kasir' }}
                            </p>
                        </div>
                    </a>
                </div>

                <!-- Main Desktop Navigation (Bahasa UMKM) -->
                <nav class="hidden md:flex items-center gap-1">
                    <a href="{{ route('dashboard') }}" 
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors flex items-center gap-2 {{ request()->routeIs('dashboard') ? 'bg-brand-50 text-brand-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        <span>Beranda</span>
                    </a>

                    <a href="{{ route('barang.index') }}" 
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors flex items-center gap-2 {{ request()->routeIs('barang.*') ? 'bg-brand-50 text-brand-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                        <i data-lucide="boxes" class="w-4 h-4"></i>
                        <span>Stok Dagangan</span>
                    </a>

                    <a href="{{ route('penjualan.pos') }}" 
                       class="px-4 py-2 rounded-lg text-sm font-bold transition-all shadow-sm flex items-center gap-2 {{ request()->routeIs('penjualan.pos') ? 'bg-amber-600 text-white shadow-amber-600/30 ring-2 ring-amber-600/20' : 'bg-amber-500 hover:bg-amber-600 text-white shadow-amber-500/20' }}">
                        <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                        <span>Kasir Jualan</span>
                    </a>

                    <a href="{{ route('stok-keluar.index') }}" 
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors flex items-center gap-2 {{ request()->routeIs('stok-keluar.*') ? 'bg-brand-50 text-brand-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                        <i data-lucide="package-minus" class="w-4 h-4"></i>
                        <span>Barang Rusak & Pribadi</span>
                    </a>

                    <a href="{{ route('penjualan.history') }}" 
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors flex items-center gap-2 {{ request()->routeIs('penjualan.history') || request()->routeIs('penjualan.show') ? 'bg-brand-50 text-brand-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                        <i data-lucide="receipt" class="w-4 h-4"></i>
                        <span>Nota & Kasbon</span>
                    </a>
                </nav>

                <!-- Right Quick Stats, AI Button, & User Auth -->
                <div class="flex items-center gap-2">
                    <button onclick="toggleAiModal()" 
                            class="px-3 py-1.5 rounded-lg border border-purple-200 bg-purple-50 text-purple-700 hover:bg-purple-100 font-semibold text-xs flex items-center gap-1.5 transition-all shadow-sm">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5 text-purple-600"></i>
                        <span class="hidden sm:inline">Tanya</span> AI Asisten
                    </button>

                    @auth
                    <!-- User Profile & Logout -->
                    <div class="flex items-center gap-2 border-l border-gray-200 pl-2.5 ml-1">
                        <div class="hidden sm:flex flex-col text-right">
                            <span class="text-xs font-bold text-gray-800 leading-tight">{{ Auth::user()->nama_toko ?: Auth::user()->name }}</span>
                            <span class="text-[10px] text-brand-700 font-semibold">{{ Auth::user()->name }} (Pemilik)</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Keluar dari aplikasi?')">
                            @csrf
                            <button type="submit" 
                                    class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition" 
                                    title="Keluar (Logout)">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Bar (Bottom Tabs) -->
        <div class="md:hidden flex justify-around items-center border-t border-cream-200 bg-white py-2 px-1 text-[11px] font-medium text-gray-600">
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('dashboard') ? 'text-brand-700 font-bold' : '' }}">
                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                <span>Beranda</span>
            </a>
            <a href="{{ route('barang.index') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('barang.*') ? 'text-brand-700 font-bold' : '' }}">
                <i data-lucide="boxes" class="w-4 h-4"></i>
                <span>Dagangan</span>
            </a>
            <a href="{{ route('penjualan.pos') }}" class="flex flex-col items-center gap-1 text-amber-600 font-bold">
                <div class="w-7 h-7 bg-amber-500 text-white rounded-full flex items-center justify-center -mt-3 shadow-md">
                    <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                </div>
                <span>Kasir</span>
            </a>
            <a href="{{ route('stok-keluar.index') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('stok-keluar.*') ? 'text-brand-700 font-bold' : '' }}">
                <i data-lucide="package-minus" class="w-4 h-4"></i>
                <span>Pribadi/Rusak</span>
            </a>
            <a href="{{ route('penjualan.history') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('penjualan.history') ? 'text-brand-700 font-bold' : '' }}">
                <i data-lucide="receipt" class="w-4 h-4"></i>
                <span>Kasbon/Nota</span>
            </a>
        </div>
    </header>

    <!-- Flash Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-4">
        @if(session('success'))
            <div class="mb-4 bg-emerald-50 border-l-4 border-brand-600 text-emerald-900 p-4 rounded-r-lg shadow-sm flex items-start justify-between">
                <div class="flex items-center gap-2">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-brand-600 flex-shrink-0"></i>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 bg-red-50 border-l-4 border-red-600 text-red-900 p-4 rounded-r-lg shadow-sm flex items-start justify-between">
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-red-600 flex-shrink-0"></i>
                    <p class="text-sm font-medium">{{ session('error') }}</p>
                </div>
                <button onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-cream-200 py-4 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-gray-500">
            <div class="flex items-center gap-2">
                <span class="font-bold text-brand-800">Gudang Ku</span>
                <span>— Sistem Kasir & Manajemen Stok Warung / Kelontong</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1 text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full font-medium">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    FEFO & WAC Aktif
                </span>
                <span>Laravel 12 + SQLite</span>
            </div>
        </div>
    </footer>

    <!-- AI Chat Floating Drawer / Modal -->
    <div id="aiModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 hidden flex justify-end transition-opacity">
        <div class="bg-white w-full max-w-md h-full flex flex-col shadow-2xl animate-in slide-in-from-right duration-300">
            <!-- Modal Header -->
            <div class="p-4 bg-gradient-to-r from-purple-700 to-indigo-700 text-white flex items-center justify-between shadow-md">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center">
                        <i data-lucide="bot" class="w-5 h-5 text-white"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-base">Asisten Pintar Gudang Ku</h3>
                        <p class="text-xs text-purple-200">Tanya stok, laba, dan expiry tanpa repot</p>
                    </div>
                </div>
                <button onclick="toggleAiModal()" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Chat Messages Container -->
            <div id="aiMessages" class="flex-1 p-4 overflow-y-auto space-y-3 bg-purple-50/30 text-sm">
                <div class="flex gap-2.5 items-start">
                    <div class="w-7 h-7 rounded-full bg-purple-600 text-white flex items-center justify-center flex-shrink-0 text-xs">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    </div>
                    <div class="bg-white border border-purple-100 p-3 rounded-2xl rounded-tl-sm shadow-sm text-gray-800 leading-relaxed max-w-[85%]">
                        Halo Juragan! 👋 Ada yang bisa saya bantu cek hari ini?<br><br>
                        Contoh pertanyaan:<br>
                        • <em>"Berapa untung hari ini?"</em><br>
                        • <em>"Stok indomie sisa berapa?"</em><br>
                        • <em>"Barang apa yang mau expired?"</em><br>
                        • <em>"Barang apa yang stoknya menipis?"</em>
                    </div>
                </div>
            </div>

            <!-- Chat Suggestions -->
            <div class="px-4 py-2 bg-white border-t border-gray-100 flex gap-1.5 overflow-x-auto text-xs whitespace-nowrap">
                <button onclick="askQuickPrompt('Berapa untung hari ini?')" class="px-2.5 py-1 bg-purple-50 text-purple-700 border border-purple-200 rounded-full hover:bg-purple-100">
                    💰 Untung Hari Ini
                </button>
                <button onclick="askQuickPrompt('Barang apa yang hampir expired?')" class="px-2.5 py-1 bg-orange-50 text-orange-700 border border-orange-200 rounded-full hover:bg-orange-100">
                    ⚠️ Hampir Expired
                </button>
                <button onclick="askQuickPrompt('Barang apa yang menipis?')" class="px-2.5 py-1 bg-red-50 text-red-700 border border-red-200 rounded-full hover:bg-red-100">
                    🚨 Stok Menipis
                </button>
                <button onclick="askQuickPrompt('Apa barang paling laris?')" class="px-2.5 py-1 bg-blue-50 text-blue-700 border border-blue-200 rounded-full hover:bg-blue-100">
                    🔥 Terlaris
                </button>
            </div>

            <!-- Chat Input -->
            <form id="aiChatForm" onsubmit="sendAiMessage(event)" class="p-3 bg-white border-t border-gray-200 flex gap-2">
                <input type="text" id="aiInput" 
                       placeholder="Ketik pertanyaan juragan di sini..." 
                       class="flex-1 px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent">
                <button type="submit" 
                        class="px-4 py-2.5 bg-purple-600 hover:bg-purple-700 text-white rounded-xl font-bold text-sm flex items-center justify-center transition shadow-md shadow-purple-600/30">
                    <i data-lucide="send" class="w-4 h-4"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Script Initialize -->
    <script>
        lucide.createIcons();

        function toggleAiModal() {
            const modal = document.getElementById('aiModal');
            modal.classList.toggle('hidden');
            if (!modal.classList.contains('hidden')) {
                document.getElementById('aiInput').focus();
            }
        }

        function askQuickPrompt(text) {
            document.getElementById('aiInput').value = text;
            document.getElementById('aiChatForm').dispatchEvent(new Event('submit'));
        }

        async function sendAiMessage(e) {
            e.preventDefault();
            const input = document.getElementById('aiInput');
            const message = input.value.trim();
            if (!message) return;

            const container = document.getElementById('aiMessages');

            // Tambahkan bubble pesan pengguna
            const userBubble = document.createElement('div');
            userBubble.className = 'flex justify-end';
            userBubble.innerHTML = `
                <div class="bg-purple-600 text-white p-3 rounded-2xl rounded-tr-sm shadow-sm max-w-[85%] text-sm leading-relaxed">
                    ${escapeHtml(message)}
                </div>
            `;
            container.appendChild(userBubble);
            input.value = '';
            container.scrollTop = container.scrollHeight;

            // Loading bubble
            const loadingBubble = document.createElement('div');
            loadingBubble.className = 'flex gap-2.5 items-start loading-msg';
            loadingBubble.innerHTML = `
                <div class="w-7 h-7 rounded-full bg-purple-600 text-white flex items-center justify-center flex-shrink-0 text-xs">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 animate-spin"></i>
                </div>
                <div class="bg-white border border-purple-100 p-3 rounded-2xl rounded-tl-sm shadow-sm text-gray-500 text-sm">
                    Sedang memeriksa data gudang...
                </div>
            `;
            container.appendChild(loadingBubble);
            container.scrollTop = container.scrollHeight;
            lucide.createIcons();

            try {
                const response = await fetch("{{ route('ai.query') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ message: message })
                });

                const data = await response.json();
                loadingBubble.remove();

                const aiBubble = document.createElement('div');
                aiBubble.className = 'flex gap-2.5 items-start';
                // Convert markdown-style simple bold and newlines to html
                let formatted = escapeHtml(data.reply)
                    .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                    .replace(/\*(.*?)\*/g, '<em>$1</em>')
                    .replace(/\n/g, '<br>');

                aiBubble.innerHTML = `
                    <div class="w-7 h-7 rounded-full bg-purple-600 text-white flex items-center justify-center flex-shrink-0 text-xs">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    </div>
                    <div class="bg-white border border-purple-100 p-3 rounded-2xl rounded-tl-sm shadow-sm text-gray-800 leading-relaxed max-w-[85%] text-sm">
                        ${formatted}
                    </div>
                `;
                container.appendChild(aiBubble);
                container.scrollTop = container.scrollHeight;
                lucide.createIcons();

            } catch (err) {
                loadingBubble.remove();
                const errBubble = document.createElement('div');
                errBubble.className = 'text-center text-xs text-red-500 my-2';
                errBubble.textContent = 'Gagal terhubung ke asisten AI.';
                container.appendChild(errBubble);
            }
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>

    @stack('scripts')
</body>
</html>
