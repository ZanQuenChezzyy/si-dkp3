<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $title ?? 'Dinas Ketahanan Pangan, Perikanan, dan Pertanian Kota Bontang - Sistem Pendaftaran Pokdakan' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased selection:bg-cyan-500 selection:text-white min-h-screen flex flex-col"
      x-data="{ mobileNav: false }">

    <!-- Ambient Glowing Background -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
        <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[600px] sm:w-[900px] h-[400px] sm:h-[600px] bg-gradient-to-b from-cyan-500/15 via-blue-600/10 to-transparent rounded-full blur-3xl opacity-70"></div>
        <div class="absolute bottom-10 right-0 w-[400px] sm:w-[600px] h-[400px] sm:h-[600px] bg-blue-600/10 rounded-full blur-[140px] opacity-50"></div>
    </div>

    <!-- Responsive Navigation Header -->
    <header class="sticky top-0 w-full z-50 bg-slate-950/85 backdrop-blur-xl border-b border-slate-800/80 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center min-h-16 sm:min-h-20 py-2 gap-3">
                <!-- Brand Logo -->
                <a href="/" class="flex items-center gap-3 group focus:outline-none min-w-0">
                    <div class="w-10 h-10 shrink-0 rounded-xl bg-gradient-to-tr from-cyan-500 to-blue-600 flex items-center justify-center shadow-lg shadow-cyan-500/20 group-hover:scale-105 transition-transform duration-300">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div class="flex flex-col text-left min-w-0">
                        <span class="font-extrabold text-xs sm:text-sm lg:text-base tracking-tight text-white leading-snug">
                            Dinas Ketahanan Pangan, Perikanan, dan Pertanian <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500">Kota Bontang</span>
                        </span>
                        <span class="text-[10px] sm:text-[11px] text-slate-400 font-medium tracking-wider uppercase mt-0.5">Sistem Pendaftaran Pokdakan</span>
                    </div>
                </a>

                <!-- Desktop / Laptop Menu -->
                <nav class="hidden lg:flex items-center space-x-1 lg:space-x-2 shrink-0">
                    <a href="/" class="px-3.5 py-2 rounded-xl text-sm font-medium transition-all {{ request()->is('/') ? 'text-cyan-400 bg-cyan-500/10 font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-900/60' }}">
                        Beranda
                    </a>
                    <a href="/register" class="px-3.5 py-2 rounded-xl text-sm font-medium transition-all {{ request()->is('register*') ? 'text-cyan-400 bg-cyan-500/10 font-semibold ring-1 ring-cyan-500/30' : 'text-slate-300 hover:text-white hover:bg-slate-900/60' }}">
                        Daftar Pokdakan
                    </a>
                    <a href="/cek-status" class="px-3.5 py-2 rounded-xl text-sm font-medium transition-all {{ request()->is('cek-status*') ? 'text-cyan-400 bg-cyan-500/10 font-semibold ring-1 ring-cyan-500/30' : 'text-slate-300 hover:text-white hover:bg-slate-900/60' }}">
                        Cek Status
                    </a>

                    <div class="h-6 w-px bg-slate-800 mx-2"></div>

                    <a href="/admin" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-slate-900 hover:bg-slate-800 border border-slate-700/80 hover:border-cyan-500/50 shadow-sm hover:shadow-[0_0_20px_rgba(34,211,238,0.2)] transition-all">
                        <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Login Portal
                    </a>
                </nav>

                <!-- Mobile & Tablet Menu Toggle Button -->
                <div class="lg:hidden flex items-center shrink-0">
                    <button type="button"
                            @click="mobileNav = !mobileNav"
                            class="p-2.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500"
                            aria-label="Toggle Navigation">
                        <svg class="h-6 w-6" x-show="!mobileNav" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg class="h-6 w-6" x-show="mobileNav" style="display: none;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Navigation -->
        <div x-show="mobileNav"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="lg:hidden border-b border-slate-800 bg-slate-950/95 backdrop-blur-2xl px-4 pt-3 pb-6 space-y-2 shadow-2xl"
             style="display: none;">
            <a href="/"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-base font-medium {{ request()->is('/') ? 'bg-cyan-500/10 text-cyan-400 font-bold border border-cyan-500/30' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Beranda
            </a>
            <a href="/register"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-base font-medium {{ request()->is('register*') ? 'bg-cyan-500/10 text-cyan-400 font-bold border border-cyan-500/30' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Daftar Pokdakan
            </a>
            <a href="/cek-status"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-base font-medium {{ request()->is('cek-status*') ? 'bg-cyan-500/10 text-cyan-400 font-bold border border-cyan-500/30' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                Cek Status Pendaftaran
            </a>
            <div class="pt-2">
                <a href="/admin"
                   class="flex items-center justify-center gap-2 w-full py-3 rounded-xl text-base font-bold text-white bg-slate-900 border border-slate-700 hover:bg-slate-800 shadow-md">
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
    <footer class="relative z-10 border-t border-slate-900 bg-slate-950/90 backdrop-blur text-slate-400 text-sm mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div class="md:col-span-2 space-y-3">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 shrink-0 rounded-lg bg-gradient-to-tr from-cyan-500 to-blue-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <span class="font-bold text-white text-sm sm:text-base">Dinas Ketahanan Pangan, Perikanan, dan Pertanian Kota Bontang</span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-400 leading-relaxed max-w-md">
                        Sistem Pendaftaran Kelompok Pembudidaya Ikan (Pokdakan) Kota Bontang untuk pendaftaran kelompok, pendataan pengurus dan luasan kolam budidaya, hingga penerbitan SK dan Kartu KUSUKA.
                    </p>
                </div>

                <div class="space-y-2.5">
                    <h5 class="text-xs font-semibold text-white tracking-wider uppercase">Layanan Pendaftaran</h5>
                    <ul class="space-y-1.5 text-xs sm:text-sm">
                        <li><a href="/register" class="hover:text-cyan-400 transition-colors">Formulir Pendaftaran Pokdakan</a></li>
                        <li><a href="/cek-status" class="hover:text-cyan-400 transition-colors">Lacak Status &amp; Hasil Akhir</a></li>
                        <li><a href="/admin" class="hover:text-cyan-400 transition-colors">Portal Staf &amp; Administrator</a></li>
                    </ul>
                </div>

                <div class="space-y-2.5">
                    <h5 class="text-xs font-semibold text-white tracking-wider uppercase">Alur Pendaftaran</h5>
                    <ul class="space-y-1 text-[11px] sm:text-xs text-slate-400">
                        <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span> 1. Pengisian Formulir Online</li>
                        <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span> 2. Verifikasi Staf &amp; Kabid</li>
                        <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-indigo-400"></span> 3. Pengesahan &amp; TTD Kadis</li>
                        <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> 4. SK, Kartu KUSUKA &amp; Output</li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-900 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} Dinas Ketahanan Pangan, Perikanan, dan Pertanian Kota Bontang. Seluruh hak cipta dilindungi.</p>
                <p class="text-slate-400">Sistem Pendaftaran Pokdakan Kota Bontang</p>
            </div>
        </div>
    </footer>

</body>
</html>
