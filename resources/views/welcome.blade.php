<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Dinas Ketahanan Pangan, Perikanan, dan Pertanian Kota Bontang - Sistem Pendaftaran Pokdakan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        (function () {
            const savedTheme = localStorage.getItem('pokdakan-theme');
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 font-sans antialiased selection:bg-cyan-500 selection:text-white transition-colors duration-300"
      x-data="{
          mobileNav: false,
          darkMode: localStorage.getItem('pokdakan-theme') === 'dark',
          toggleTheme() {
              this.darkMode = !this.darkMode;
              localStorage.setItem('pokdakan-theme', this.darkMode ? 'dark' : 'light');
              document.documentElement.classList.toggle('dark', this.darkMode);
          }
      }">

    <!-- Ambient Glowing Gradient Aura -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
        <div class="absolute -top-32 sm:-top-48 left-1/2 -translate-x-1/2 w-[340px] sm:w-[700px] md:w-[900px] h-[340px] sm:h-[600px] bg-gradient-to-tr from-cyan-400/25 via-sky-500/15 to-transparent dark:from-cyan-500/20 dark:via-blue-600/15 rounded-full blur-[100px] sm:blur-[140px]"></div>
        <div class="absolute top-1/3 -right-20 w-[260px] sm:w-[500px] h-[260px] sm:h-[500px] bg-blue-400/15 dark:bg-blue-600/10 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-10 -left-20 w-[300px] sm:w-[600px] h-[300px] sm:h-[600px] bg-cyan-400/15 dark:bg-cyan-600/10 rounded-full blur-[140px]"></div>
    </div>

    <!-- Responsive Navbar -->
    <header class="fixed top-0 w-full z-50 bg-white/85 dark:bg-slate-950/85 backdrop-blur-xl border-b border-slate-200/90 dark:border-slate-800/80 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center min-h-16 sm:min-h-20 py-2 gap-3">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-3 group focus:outline-none min-w-0">
                    <div class="w-10 h-10 shrink-0 rounded-xl bg-gradient-to-tr from-cyan-500 to-blue-600 flex items-center justify-center shadow-lg shadow-cyan-500/25 group-hover:scale-105 transition-transform duration-300">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div class="flex flex-col text-left min-w-0">
                        <span class="font-extrabold text-xs sm:text-sm lg:text-base tracking-tight text-slate-900 dark:text-white leading-snug">
                            Dinas Ketahanan Pangan, Perikanan, dan Pertanian <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-600 to-blue-600 dark:from-cyan-400 dark:to-blue-500">Kota Bontang</span>
                        </span>
                        <span class="text-[10px] sm:text-[11px] text-slate-500 dark:text-slate-400 font-medium tracking-wider uppercase mt-0.5">Sistem Pendaftaran Pokdakan</span>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <nav class="hidden lg:flex items-center space-x-1.5 shrink-0">
                    <a href="#beranda" class="px-3 py-2 rounded-xl text-sm font-semibold text-cyan-700 dark:text-cyan-400 bg-cyan-500/10">Beranda</a>
                    <a href="#alur" class="px-3 py-2 rounded-xl text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-900/60 transition-colors">Alur Pendaftaran</a>
                    <a href="/register" class="px-4 py-2 rounded-xl text-sm font-bold text-cyan-700 dark:text-cyan-400 hover:text-cyan-800 dark:hover:text-cyan-300 bg-cyan-500/10 hover:bg-cyan-500/20 border border-cyan-500/30 transition-all">
                        Daftar Pokdakan
                    </a>
                    <a href="/cek-status" class="px-3 py-2 rounded-xl text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-900/60 transition-colors">
                        Cek Status
                    </a>

                    <!-- Theme Toggle Button -->
                    <button type="button"
                            @click="toggleTheme()"
                            class="p-2.5 rounded-xl text-slate-600 dark:text-slate-300 hover:text-cyan-600 dark:hover:text-cyan-400 bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/80 transition-all"
                            :title="darkMode ? 'Ganti ke Tema Terang' : 'Ganti ke Tema Gelap'"
                            aria-label="Ubah Tema Terang atau Gelap">
                        <!-- Sun icon (shown in dark mode) -->
                        <svg x-show="darkMode" style="display: none;" class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <!-- Moon icon (shown in light mode) -->
                        <svg x-show="!darkMode" class="w-4 h-4 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                        </svg>
                    </button>

                    <a href="/admin" class="ml-1 inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold text-white bg-slate-900 hover:bg-slate-800 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-800 dark:border-slate-700/80 shadow-sm transition-all">
                        Login Portal
                    </a>
                </nav>

                <!-- Mobile buttons -->
                <div class="lg:hidden flex items-center gap-2 shrink-0">
                    <button type="button"
                            @click="toggleTheme()"
                            class="p-2.5 rounded-xl text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 focus:outline-none focus:ring-2 focus:ring-cyan-500"
                            aria-label="Ubah Tema Terang atau Gelap">
                        <svg x-show="darkMode" style="display: none;" class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <svg x-show="!darkMode" class="w-5 h-5 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                        </svg>
                    </button>

                    <button type="button"
                            @click="mobileNav = !mobileNav"
                            class="p-2.5 rounded-xl text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500"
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

        <!-- Mobile Drawer -->
        <div x-show="mobileNav"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="lg:hidden border-b border-slate-200 dark:border-slate-800 bg-white/95 dark:bg-slate-950/95 backdrop-blur-2xl px-4 pt-3 pb-6 space-y-2 shadow-2xl"
             style="display: none;">
            <a href="#beranda" @click="mobileNav = false" class="block px-4 py-3 rounded-xl text-base font-semibold text-cyan-700 dark:text-cyan-400 bg-cyan-500/10">Beranda</a>
            <a href="#alur" @click="mobileNav = false" class="block px-4 py-3 rounded-xl text-base font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-900">Alur Pendaftaran</a>
            <a href="/register" class="block px-4 py-3 rounded-xl text-base font-bold text-cyan-700 dark:text-cyan-300 bg-cyan-50 dark:bg-cyan-900/30 border border-cyan-500/30">Daftar Pokdakan Sekarang</a>
            <a href="/cek-status" class="block px-4 py-3 rounded-xl text-base font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-900">Cek Status Pendaftaran</a>
            <div class="pt-2">
                <a href="/admin" class="flex items-center justify-center gap-2 w-full py-3 rounded-xl text-base font-bold text-white bg-slate-900 border border-slate-800 dark:border-slate-700">
                    Login Portal Admin
                </a>
            </div>
        </div>
    </header>

    <main class="relative z-10 pt-20 sm:pt-24">

        <!-- HERO SECTION -->
        <section id="beranda" class="relative min-h-[82vh] sm:min-h-[88vh] flex items-center justify-center px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
            <div class="max-w-5xl mx-auto text-center space-y-8">

                <!-- Pill Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/90 dark:bg-slate-900/70 border border-slate-200 dark:border-slate-700/80 text-xs sm:text-sm font-semibold text-cyan-700 dark:text-cyan-400 backdrop-blur-md shadow-sm">
                    <span class="flex h-2 w-2 rounded-full bg-cyan-500 dark:bg-cyan-400 animate-ping"></span>
                    <span>Sistem Pendaftaran Kelompok Pembudidaya Ikan (Pokdakan) Kota Bontang</span>
                </div>

                <!-- Hero Heading -->
                <h1 class="text-3xl sm:text-5xl md:text-6xl lg:text-7xl font-black text-slate-900 dark:text-transparent dark:bg-clip-text dark:bg-gradient-to-b dark:from-white dark:via-slate-100 dark:to-slate-400 tracking-tight leading-[1.15] sm:leading-[1.12]">
                    Pendaftaran Online <br class="hidden sm:inline" />
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-600 via-sky-600 to-blue-700 dark:from-cyan-400 dark:via-sky-400 dark:to-blue-500">
                        Pokdakan Kota Bontang
                    </span>
                </h1>

                <!-- Hero Subtitle -->
                <p class="max-w-3xl mx-auto text-sm sm:text-lg md:text-xl text-slate-600 dark:text-slate-300/90 font-normal leading-relaxed sm:leading-relaxed">
                    Layanan pendaftaran resmi Kelompok Pembudidaya Ikan (Pokdakan) secara daring di Dinas Ketahanan Pangan, Perikanan, dan Pertanian Kota Bontang — melengkapi data pengurus, luasan kolam budidaya, hingga penerbitan SK Registrasi dan Kartu KUSUKA.
                </p>

                <!-- CTA Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center pt-4">
                    <a href="/register"
                       class="w-full sm:w-auto px-8 py-4 rounded-2xl font-extrabold text-sm sm:text-base text-white dark:text-slate-950 bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 dark:from-cyan-400 dark:to-cyan-300 dark:hover:from-cyan-300 dark:hover:to-cyan-200 shadow-lg shadow-cyan-500/30 hover:shadow-xl hover:shadow-cyan-500/40 transition-all transform hover:-translate-y-0.5 text-center flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                        Daftar Pokdakan Baru
                    </a>

                    <a href="/cek-status"
                       class="w-full sm:w-auto px-7 py-4 rounded-2xl font-bold text-sm sm:text-base text-cyan-700 dark:text-cyan-400 bg-white dark:bg-slate-900/60 hover:bg-slate-100 dark:hover:bg-slate-800/80 border border-slate-300 dark:border-slate-700/80 hover:border-cyan-500/60 shadow-sm backdrop-blur transition-all text-center flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        Lacak Status (Cek NIK)
                    </a>
                </div>

                <!-- Quick Stats -->
                <div class="pt-12 grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 border-t border-slate-200 dark:border-slate-900 max-w-4xl mx-auto text-left">
                    <div class="bg-white/90 dark:bg-slate-900/40 border border-slate-200 dark:border-slate-800/60 rounded-2xl p-4 sm:p-5 shadow-sm dark:shadow-none">
                        <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white mb-1">4 Langkah</div>
                        <div class="text-xs text-slate-500 dark:text-slate-400">Formulir Pendaftaran Online</div>
                    </div>
                    <div class="bg-white/90 dark:bg-slate-900/40 border border-slate-200 dark:border-slate-800/60 rounded-2xl p-4 sm:p-5 shadow-sm dark:shadow-none">
                        <div class="text-xl sm:text-2xl font-bold text-cyan-600 dark:text-cyan-400 mb-1">1 Pintu</div>
                        <div class="text-xs text-slate-500 dark:text-slate-400">Pengurus, Kolam &amp; Berkas</div>
                    </div>
                    <div class="bg-white/90 dark:bg-slate-900/40 border border-slate-200 dark:border-slate-800/60 rounded-2xl p-4 sm:p-5 shadow-sm dark:shadow-none">
                        <div class="text-xl sm:text-2xl font-bold text-emerald-600 dark:text-emerald-400 mb-1">SK &amp; KUSUKA</div>
                        <div class="text-xs text-slate-500 dark:text-slate-400">Hasil Akhir Resmi Terdaftar</div>
                    </div>
                    <div class="bg-white/90 dark:bg-slate-900/40 border border-slate-200 dark:border-slate-800/60 rounded-2xl p-4 sm:p-5 shadow-sm dark:shadow-none">
                        <div class="text-xl sm:text-2xl font-bold text-blue-600 dark:text-blue-400 mb-1">Form &amp; Excel</div>
                        <div class="text-xs text-slate-500 dark:text-slate-400">Output Cetak &amp; Rekap Data</div>
                    </div>
                </div>

            </div>
        </section>

        <!-- ALUR PENDAFTARAN SECTION (Dengan Panah & Tulisan Step-by-Step Lebih Besar) -->
        <section id="alur" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 border-t border-slate-200 dark:border-slate-900 bg-white/70 dark:bg-slate-950/60">
            <div class="max-w-7xl mx-auto">
                <div class="text-center max-w-3xl mx-auto mb-14 sm:mb-20">
                    <h2 class="text-sm sm:text-base font-bold uppercase tracking-widest text-cyan-600 dark:text-cyan-400 mb-3">Mudah, Cepat &amp; Transparan</h2>
                    <h3 class="text-3xl sm:text-5xl font-extrabold text-slate-900 dark:text-white tracking-tight">Alur Pendaftaran Pokdakan</h3>
                    <p class="text-slate-600 dark:text-slate-400 text-base sm:text-lg mt-4 leading-relaxed">
                        Proses pendaftaran dilakukan secara daring mulai dari pengisian formulir hingga pengesahan SK Registrasi dan Kartu KUSUKA oleh Kepala Dinas.
                    </p>
                </div>

                <div class="flex flex-col lg:flex-row items-stretch justify-between gap-4 lg:gap-3">

                    <!-- Step 1 -->
                    <div class="flex-1 bg-white dark:bg-slate-900/50 border border-slate-200 dark:border-slate-800 rounded-3xl p-7 sm:p-8 relative group hover:border-cyan-500/60 hover:shadow-lg dark:hover:bg-slate-900/80 transition-all flex flex-col justify-between shadow-sm">
                        <div>
                            <div class="flex items-center gap-3 mb-5">
                                <div class="w-12 h-12 rounded-2xl bg-blue-500/15 border border-blue-500/30 text-blue-600 dark:text-blue-400 text-xl font-extrabold flex items-center justify-center group-hover:scale-110 transition-transform">
                                    1
                                </div>
                                <span class="text-xs sm:text-sm font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">Langkah 1</span>
                            </div>
                            <h4 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white mb-3 leading-snug">Pengisian Formulir</h4>
                            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                                Pendaftar melengkapi identitas kelompok, daftar pengurus minimal 4 personil beserta jabatan, daftar luasan kolam budidaya, dan dokumen legalitas.
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-slate-200 dark:border-slate-800/80 text-xs sm:text-sm font-bold text-blue-600 dark:text-blue-400">
                            Pendaftar Pokdakan (Online)
                        </div>
                    </div>

                    <!-- Arrow 1 -> 2 -->
                    <div class="flex items-center justify-center py-1 lg:py-0 lg:px-1 shrink-0" aria-hidden="true">
                        <div class="w-10 h-10 rounded-full bg-cyan-500/15 border border-cyan-500/30 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shadow-sm">
                            <!-- Right arrow on desktop -->
                            <svg class="hidden lg:block w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                            <!-- Down arrow on mobile/tablet -->
                            <svg class="lg:hidden w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path></svg>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="flex-1 bg-white dark:bg-slate-900/50 border border-slate-200 dark:border-slate-800 rounded-3xl p-7 sm:p-8 relative group hover:border-cyan-500/60 hover:shadow-lg dark:hover:bg-slate-900/80 transition-all flex flex-col justify-between shadow-sm">
                        <div>
                            <div class="flex items-center gap-3 mb-5">
                                <div class="w-12 h-12 rounded-2xl bg-indigo-500/15 border border-indigo-500/30 text-indigo-600 dark:text-indigo-400 text-xl font-extrabold flex items-center justify-center group-hover:scale-110 transition-transform">
                                    2
                                </div>
                                <span class="text-xs sm:text-sm font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">Langkah 2</span>
                            </div>
                            <h4 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white mb-3 leading-snug">Verifikasi Administrasi</h4>
                            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                                Petugas kantor memeriksa kelengkapan berkas Berita Acara, SK Kelurahan, Surat Keterangan Usaha, data pengurus, dan kolam budidaya.
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-slate-200 dark:border-slate-800/80 text-xs sm:text-sm font-bold text-indigo-600 dark:text-indigo-400">
                            Staf Kantor &amp; Kepala Bidang
                        </div>
                    </div>

                    <!-- Arrow 2 -> 3 -->
                    <div class="flex items-center justify-center py-1 lg:py-0 lg:px-1 shrink-0" aria-hidden="true">
                        <div class="w-10 h-10 rounded-full bg-cyan-500/15 border border-cyan-500/30 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shadow-sm">
                            <svg class="hidden lg:block w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                            <svg class="lg:hidden w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path></svg>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="flex-1 bg-white dark:bg-slate-900/50 border border-slate-200 dark:border-slate-800 rounded-3xl p-7 sm:p-8 relative group hover:border-cyan-500/60 hover:shadow-lg dark:hover:bg-slate-900/80 transition-all flex flex-col justify-between shadow-sm">
                        <div>
                            <div class="flex items-center gap-3 mb-5">
                                <div class="w-12 h-12 rounded-2xl bg-purple-500/15 border border-purple-500/30 text-purple-600 dark:text-purple-400 text-xl font-extrabold flex items-center justify-center group-hover:scale-110 transition-transform">
                                    3
                                </div>
                                <span class="text-xs sm:text-sm font-bold uppercase tracking-wider text-purple-600 dark:text-purple-400">Langkah 3</span>
                            </div>
                            <h4 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white mb-3 leading-snug">Pengesahan Kadis</h4>
                            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                                Kepala Dinas memverifikasi dan mengesahkan pendaftaran dengan menerbitkan Nomor SK Registrasi, tanda tangan barcode resmi, serta Kartu KUSUKA.
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-slate-200 dark:border-slate-800/80 text-xs sm:text-sm font-bold text-purple-600 dark:text-purple-400">
                            Kepala Dinas
                        </div>
                    </div>

                    <!-- Arrow 3 -> 4 -->
                    <div class="flex items-center justify-center py-1 lg:py-0 lg:px-1 shrink-0" aria-hidden="true">
                        <div class="w-10 h-10 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shadow-sm">
                            <svg class="hidden lg:block w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                            <svg class="lg:hidden w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path></svg>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="flex-1 bg-white dark:bg-slate-900/50 border border-slate-200 dark:border-slate-800 rounded-3xl p-7 sm:p-8 relative group hover:border-emerald-500/60 hover:shadow-lg dark:hover:bg-slate-900/80 transition-all flex flex-col justify-between shadow-sm">
                        <div>
                            <div class="flex items-center gap-3 mb-5">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-600 dark:text-emerald-400 text-xl font-extrabold flex items-center justify-center group-hover:scale-110 transition-transform">
                                    4
                                </div>
                                <span class="text-xs sm:text-sm font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Langkah 4</span>
                            </div>
                            <h4 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white mb-3 leading-snug">SK, KUSUKA &amp; Cetak</h4>
                            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                                Kelompok resmi terdaftar. Formulir berbarcode resmi Kepala Dinas, SK Registrasi, Kartu KUSUKA, dan rekap Excel siap dicetak &amp; diunduh.
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-slate-200 dark:border-slate-800/80 text-xs sm:text-sm font-bold text-emerald-600 dark:text-emerald-400">
                            Selesai / Terdaftar Resmi
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- CTA CALLOUT BANNER -->
        <section class="py-16 sm:py-20 px-4 sm:px-6 lg:px-8">
            <div class="max-w-5xl mx-auto rounded-3xl bg-gradient-to-r from-cyan-600 via-sky-700 to-blue-800 dark:from-cyan-900/40 dark:via-blue-900/30 dark:to-slate-900 border border-cyan-500/30 p-8 sm:p-12 md:p-16 text-center relative overflow-hidden shadow-2xl">
                <div class="absolute -right-20 -top-20 w-64 h-64 bg-cyan-400/20 rounded-full blur-3xl pointer-events-none"></div>
                <h3 class="text-2xl sm:text-4xl font-extrabold text-white mb-4">Siap Mendaftarkan Pokdakan Anda?</h3>
                <p class="text-cyan-50/90 dark:text-slate-300 text-sm sm:text-base max-w-2xl mx-auto mb-8">
                    Proses pendaftaran mudah, cepat, dan digital. Daftarkan kelompok pembudidaya ikan Anda sekarang melalui Dinas Ketahanan Pangan, Perikanan, dan Pertanian Kota Bontang.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="/register"
                       class="w-full sm:w-auto px-8 py-3.5 rounded-xl font-extrabold text-sm sm:text-base text-slate-950 bg-white hover:bg-cyan-50 dark:bg-cyan-400 dark:hover:bg-cyan-300 shadow-lg transition-all">
                        Mulai Pendaftaran Pokdakan &rarr;
                    </a>
                    <a href="/cek-status"
                       class="w-full sm:w-auto px-6 py-3.5 rounded-xl font-semibold text-sm sm:text-base text-white bg-slate-950/30 hover:bg-slate-950/50 dark:bg-slate-900/80 dark:hover:bg-slate-800 border border-white/30 dark:border-slate-700 transition-all">
                        Lacak Status Pendaftaran
                    </a>
                </div>
            </div>
        </section>

    </main>

    <!-- Professional Footer -->
    <footer class="relative z-10 border-t border-slate-200 dark:border-slate-900 bg-white/90 dark:bg-slate-950/90 backdrop-blur text-slate-600 dark:text-slate-400 text-sm">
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
                        <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> 4. SK, Kartu KUSUKA &amp; Cetak</li>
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
