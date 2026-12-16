<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $title ?? 'Dinas Ketahanan Pangan, Perikanan, dan Pertanian Kota Bontang - Sistem Pendaftaran Pokdakan' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        (function () {
            try {
                if (localStorage.getItem('pokdakan-theme') === 'dark') {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 font-sans antialiased selection:bg-cyan-500 selection:text-white min-h-screen flex flex-col transition-colors duration-300">

    <!-- Ambient Glowing Background -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
        <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[600px] sm:w-[900px] h-[400px] sm:h-[600px] bg-gradient-to-b from-cyan-400/20 via-sky-500/10 to-transparent dark:from-cyan-500/15 dark:via-blue-600/10 rounded-full blur-3xl opacity-70"></div>
        <div class="absolute bottom-10 right-0 w-[400px] sm:w-[600px] h-[400px] sm:h-[600px] bg-blue-400/15 dark:bg-blue-600/10 rounded-full blur-[140px] opacity-50"></div>
    </div>

    <!-- Responsive Navigation Header -->
    <header class="sticky top-0 w-full z-50 bg-white/85 dark:bg-slate-950/85 backdrop-blur-xl border-b border-slate-200/90 dark:border-slate-800/80 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center min-h-16 sm:min-h-20 py-2 gap-3">
                <!-- Brand Logo -->
                <a href="/" class="flex items-center gap-3 group focus:outline-none min-w-0">
                    <div class="w-10 h-10 shrink-0 rounded-xl bg-gradient-to-tr from-cyan-500 to-blue-600 flex items-center justify-center shadow-lg shadow-cyan-500/20 group-hover:scale-105 transition-transform duration-300">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div class="flex flex-col text-left min-w-0">
                        <span class="font-extrabold text-xs sm:text-sm lg:text-base tracking-tight text-slate-900 dark:text-white leading-snug">
                            Dinas Ketahanan Pangan, Perikanan, dan Pertanian <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-600 to-blue-600 dark:from-cyan-400 dark:to-blue-500">Kota Bontang</span>
                        </span>
                        <span class="text-[10px] sm:text-[11px] text-slate-500 dark:text-slate-400 font-medium tracking-wider uppercase mt-0.5">Sistem Pendaftaran Pokdakan</span>
                    </div>
                </a>

                <!-- Desktop / Laptop Menu -->
                <nav class="hidden lg:flex items-center space-x-1 lg:space-x-2 shrink-0">
                    <a href="/" class="px-3.5 py-2 rounded-xl text-sm font-medium transition-all {{ request()->is('/') ? 'text-cyan-700 dark:text-cyan-400 bg-cyan-500/10 font-semibold' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-900/60' }}">
                        Beranda
                    </a>
                    <a href="/register" class="px-3.5 py-2 rounded-xl text-sm font-medium transition-all {{ request()->is('register*') ? 'text-cyan-700 dark:text-cyan-400 bg-cyan-500/10 font-semibold ring-1 ring-cyan-500/30' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-900/60' }}">
                        Daftar Pokdakan
                    </a>
                    <a href="/cek-status" class="px-3.5 py-2 rounded-xl text-sm font-medium transition-all {{ request()->is('cek-status*') ? 'text-cyan-700 dark:text-cyan-400 bg-cyan-500/10 font-semibold ring-1 ring-cyan-500/30' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-900/60' }}">
                        Cek Status
                    </a>

                    <!-- Theme Toggle Button -->
                    <button type="button"
                            data-theme-toggle
                            onclick="window.togglePokdakanTheme()"
                            class="p-2.5 rounded-xl cursor-pointer text-slate-600 dark:text-slate-300 hover:text-cyan-600 dark:hover:text-cyan-400 bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/80 transition-all"
                            title="Ganti Tema Terang / Gelap"
                            aria-label="Ubah Tema Terang atau Gelap">
                        <svg data-theme-icon="sun" class="hidden w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <svg data-theme-icon="moon" class="w-4 h-4 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                        </svg>
                    </button>

                    <div class="h-6 w-px bg-slate-200 dark:bg-slate-800 mx-1"></div>

                    <a href="/admin" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-slate-900 hover:bg-slate-800 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-800 dark:border-slate-700/80 shadow-sm transition-all">
                        <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Login Portal
                    </a>
                </nav>

                <!-- Mobile & Tablet Controls -->
                <div class="lg:hidden flex items-center gap-2 shrink-0">
                    <button type="button"
                            data-theme-toggle
                            onclick="window.togglePokdakanTheme()"
                            class="p-2.5 rounded-xl cursor-pointer text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 focus:outline-none focus:ring-2 focus:ring-cyan-500"
                            title="Ganti Tema Terang / Gelap"
                            aria-label="Ubah Tema Terang atau Gelap">
                        <svg data-theme-icon="sun" class="hidden w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <svg data-theme-icon="moon" class="w-5 h-5 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                        </svg>
                    </button>

                    <button type="button"
                            onclick="window.togglePokdakanMobileNav()"
                            class="p-2.5 rounded-xl cursor-pointer text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500"
                            aria-label="Toggle Navigation">
                        <svg id="mobile-nav-icon-open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg id="mobile-nav-icon-close" class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Navigation -->
        <div id="mobile-nav-drawer"
             class="hidden lg:hidden border-b border-slate-200 dark:border-slate-800 bg-white/95 dark:bg-slate-950/95 backdrop-blur-2xl px-4 pt-3 pb-6 space-y-2 shadow-2xl">
            <a href="/"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-base font-medium {{ request()->is('/') ? 'bg-cyan-500/10 text-cyan-700 dark:text-cyan-400 font-bold border border-cyan-500/30' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-900' }}">
                <svg class="w-5 h-5 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Beranda
            </a>
            <a href="/register"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-base font-medium {{ request()->is('register*') ? 'bg-cyan-500/10 text-cyan-700 dark:text-cyan-400 font-bold border border-cyan-500/30' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-900' }}">
                <svg class="w-5 h-5 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Daftar Pokdakan
            </a>
            <a href="/cek-status"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-base font-medium {{ request()->is('cek-status*') ? 'bg-cyan-500/10 text-cyan-700 dark:text-cyan-400 font-bold border border-cyan-500/30' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-900' }}">
                <svg class="w-5 h-5 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                Cek Status Pendaftaran
            </a>
            <div class="pt-2">
                <a href="/admin"
                   class="flex items-center justify-center gap-2 w-full py-3 rounded-xl text-base font-bold text-white bg-slate-900 border border-slate-800 dark:border-slate-700 hover:bg-slate-800 shadow-md">
                    <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                    Login Portal Admin
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content Slot -->
    <main class="flex-1 relative z-10">
        {{ $slot }}
    </main>

    <!-- Professional Responsive Footer -->
    <footer class="relative z-10 border-t border-slate-200 dark:border-slate-900 bg-white/90 dark:bg-slate-950/90 backdrop-blur text-slate-600 dark:text-slate-400 text-sm mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div class="md:col-span-2 space-y-3">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 shrink-0 rounded-lg bg-gradient-to-tr from-cyan-500 to-blue-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <span class="font-bold text-slate-900 dark:text-white text-sm sm:text-base">Dinas Ketahanan Pangan, Perikanan, dan Pertanian Kota Bontang</span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed max-w-md">
                        Sistem Pendaftaran Kelompok Pembudidaya Ikan (Pokdakan) Kota Bontang untuk pendaftaran kelompok, pendataan pengurus dan luasan kolam budidaya, hingga penerbitan SK dan Kartu KUSUKA.
                    </p>
                </div>

                <div class="space-y-2.5">
                    <h5 class="text-xs font-semibold text-slate-900 dark:text-white tracking-wider uppercase">Layanan Pendaftaran</h5>
                    <ul class="space-y-1.5 text-xs sm:text-sm">
                        <li><a href="/register" class="hover:text-cyan-600 dark:hover:text-cyan-400 transition-colors">Formulir Pendaftaran Pokdakan</a></li>
                        <li><a href="/cek-status" class="hover:text-cyan-600 dark:hover:text-cyan-400 transition-colors">Lacak Status &amp; Hasil Akhir</a></li>
                        <li><a href="/admin" class="hover:text-cyan-600 dark:hover:text-cyan-400 transition-colors">Portal Staf &amp; Administrator</a></li>
                    </ul>
                </div>

                <div class="space-y-2.5">
                    <h5 class="text-xs font-semibold text-slate-900 dark:text-white tracking-wider uppercase">Alur Pendaftaran</h5>
                    <ul class="space-y-1 text-[11px] sm:text-xs text-slate-600 dark:text-slate-400">
                        <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-cyan-500"></span> 1. Pengisian Formulir Online</li>
                        <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> 2. Verifikasi Staf &amp; Kabid</li>
                        <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span> 3. Pengesahan &amp; TTD Kadis</li>
                        <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> 4. SK, Kartu KUSUKA &amp; Output</li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-200 dark:border-slate-900 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} Dinas Ketahanan Pangan, Perikanan, dan Pertanian Kota Bontang. Seluruh hak cipta dilindungi.</p>
                <p class="text-slate-500 dark:text-slate-400">Sistem Pendaftaran Pokdakan Kota Bontang</p>
            </div>
        </div>
    </footer>

</body>
</html>
