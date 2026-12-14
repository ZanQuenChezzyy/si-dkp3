<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Dinas Ketahanan Pangan, Perikanan, dan Pertanian Kota Bontang - Sistem Pendaftaran Pokdakan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased selection:bg-cyan-500 selection:text-white"
      x-data="{ mobileNav: false }">

    <!-- Ambient Glowing Gradient Aura -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
        <div class="absolute -top-32 sm:-top-48 left-1/2 -translate-x-1/2 w-[340px] sm:w-[700px] md:w-[900px] h-[340px] sm:h-[600px] bg-gradient-to-tr from-cyan-500/20 via-blue-600/15 to-transparent rounded-full blur-[100px] sm:blur-[140px]"></div>
        <div class="absolute top-1/3 -right-20 w-[260px] sm:w-[500px] h-[260px] sm:h-[500px] bg-blue-600/10 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-10 -left-20 w-[300px] sm:w-[600px] h-[300px] sm:h-[600px] bg-cyan-600/10 rounded-full blur-[140px]"></div>
    </div>

    <!-- Responsive Navbar -->
    <header class="fixed top-0 w-full z-50 bg-slate-950/85 backdrop-blur-xl border-b border-slate-800/80 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center min-h-16 sm:min-h-20 py-2 gap-3">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-3 group focus:outline-none min-w-0">
                    <div class="w-10 h-10 shrink-0 rounded-xl bg-gradient-to-tr from-cyan-500 to-blue-600 flex items-center justify-center shadow-lg shadow-cyan-500/25 group-hover:scale-105 transition-transform duration-300">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div class="flex flex-col text-left min-w-0">
                        <span class="font-extrabold text-xs sm:text-sm lg:text-base tracking-tight text-white leading-snug">
                            Dinas Ketahanan Pangan, Perikanan, dan Pertanian <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500">Kota Bontang</span>
                        </span>
                        <span class="text-[10px] sm:text-[11px] text-slate-400 font-medium tracking-wider uppercase mt-0.5">Sistem Pendaftaran Pokdakan</span>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <nav class="hidden lg:flex items-center space-x-1.5 shrink-0">
                    <a href="#beranda" class="px-3 py-2 rounded-xl text-sm font-medium text-cyan-400 bg-cyan-500/10">Beranda</a>
                    <a href="#alur" class="px-3 py-2 rounded-xl text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-900/60 transition-colors">Alur Pendaftaran</a>
                    <a href="#persyaratan" class="px-3 py-2 rounded-xl text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-900/60 transition-colors">Persyaratan</a>
                    <a href="/register" class="px-4 py-2 rounded-xl text-sm font-bold text-cyan-400 hover:text-cyan-300 bg-cyan-500/10 hover:bg-cyan-500/20 border border-cyan-500/30 transition-all">
                        Daftar Pokdakan
                    </a>
                    <a href="/cek-status" class="px-3 py-2 rounded-xl text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-900/60 transition-colors">
                        Cek Status
                    </a>
                    <a href="/admin" class="ml-1 inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold text-white bg-slate-900 hover:bg-slate-800 border border-slate-700/80 shadow-sm transition-all">
                        Login Portal
                    </a>
                </nav>

                <!-- Mobile menu button -->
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

        <!-- Mobile Drawer -->
        <div x-show="mobileNav"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="lg:hidden border-b border-slate-800 bg-slate-950/95 backdrop-blur-2xl px-4 pt-3 pb-6 space-y-2 shadow-2xl"
             style="display: none;">
            <a href="#beranda" @click="mobileNav = false" class="block px-4 py-3 rounded-xl text-base font-semibold text-cyan-400 bg-cyan-500/10">Beranda</a>
            <a href="#alur" @click="mobileNav = false" class="block px-4 py-3 rounded-xl text-base font-medium text-slate-300 hover:bg-slate-900">Alur Pendaftaran</a>
            <a href="#persyaratan" @click="mobileNav = false" class="block px-4 py-3 rounded-xl text-base font-medium text-slate-300 hover:bg-slate-900">Persyaratan Pendaftaran</a>
            <a href="/register" class="block px-4 py-3 rounded-xl text-base font-bold text-cyan-300 bg-cyan-900/30 border border-cyan-500/30">Daftar Pokdakan Sekarang</a>
            <a href="/cek-status" class="block px-4 py-3 rounded-xl text-base font-medium text-slate-300 hover:bg-slate-900">Cek Status Pendaftaran</a>
            <div class="pt-2">
                <a href="/admin" class="flex items-center justify-center gap-2 w-full py-3 rounded-xl text-base font-bold text-white bg-slate-900 border border-slate-700">
                    Login Portal Admin
                </a>
            </div>
        </div>
    </header>

    <main class="relative z-10 pt-20 sm:pt-24">

        <!-- HERO SECTION -->
        <section id="beranda" class="relative min-h-[85vh] sm:min-h-[90vh] flex items-center justify-center px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
            <div class="max-w-5xl mx-auto text-center space-y-8">

                <!-- Pill Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-900/70 border border-slate-700/80 text-xs sm:text-sm font-semibold text-cyan-400 backdrop-blur-md shadow-inner">
                    <span class="flex h-2 w-2 rounded-full bg-cyan-400 animate-ping"></span>
                    <span>Sistem Pendaftaran Kelompok Pembudidaya Ikan (Pokdakan) Kota Bontang</span>
                </div>

                <!-- Hero Heading -->
                <h1 class="text-3xl sm:text-5xl md:text-6xl lg:text-7xl font-black text-transparent bg-clip-text bg-gradient-to-b from-white via-slate-100 to-slate-400 tracking-tight leading-[1.15] sm:leading-[1.12]">
                    Pendaftaran Online <br class="hidden sm:inline" />
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-sky-400 to-blue-500">
                        Pokdakan Kota Bontang
                    </span>
                </h1>

                <!-- Hero Subtitle -->
                <p class="max-w-3xl mx-auto text-sm sm:text-lg md:text-xl text-slate-300/90 font-normal leading-relaxed sm:leading-relaxed">
                    Layanan pendaftaran resmi Kelompok Pembudidaya Ikan (Pokdakan) secara daring di Dinas Ketahanan Pangan, Perikanan, dan Pertanian Kota Bontang — melengkapi data pengurus, luasan kolam budidaya, hingga penerbitan SK Registrasi dan Kartu KUSUKA.
                </p>

                <!-- CTA Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center pt-4">
                    <a href="/register"
                       class="w-full sm:w-auto px-8 py-4 rounded-2xl font-extrabold text-sm sm:text-base text-slate-950 bg-gradient-to-r from-cyan-400 to-cyan-300 hover:from-cyan-300 hover:to-cyan-200 shadow-[0_0_35px_rgba(34,211,238,0.4)] hover:shadow-[0_0_45px_rgba(34,211,238,0.6)] transition-all transform hover:-translate-y-0.5 text-center flex items-center justify-center gap-2">
                        <svg class="w-5 h-5 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                        Daftar Pokdakan Baru
                    </a>

                    <a href="/cek-status"
                       class="w-full sm:w-auto px-7 py-4 rounded-2xl font-bold text-sm sm:text-base text-cyan-400 bg-slate-900/60 hover:bg-slate-800/80 border border-slate-700/80 hover:border-cyan-500/50 shadow-md backdrop-blur transition-all text-center flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        Lacak Status (Cek NIK)
                    </a>
                </div>

                <!-- Quick Stats -->
                <div class="pt-12 grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 border-t border-slate-900 max-w-4xl mx-auto text-left">
                    <div class="bg-slate-900/40 border border-slate-800/60 rounded-2xl p-4 sm:p-5">
                        <div class="text-xl sm:text-2xl font-bold text-white mb-1">4 Langkah</div>
                        <div class="text-xs text-slate-400">Formulir Pendaftaran Online</div>
                    </div>
                    <div class="bg-slate-900/40 border border-slate-800/60 rounded-2xl p-4 sm:p-5">
                        <div class="text-xl sm:text-2xl font-bold text-cyan-400 mb-1">1 Pintu</div>
                        <div class="text-xs text-slate-400">Pengurus, Kolam &amp; Berkas</div>
                    </div>
                    <div class="bg-slate-900/40 border border-slate-800/60 rounded-2xl p-4 sm:p-5">
                        <div class="text-xl sm:text-2xl font-bold text-emerald-400 mb-1">SK &amp; KUSUKA</div>
                        <div class="text-xs text-slate-400">Hasil Akhir Resmi Terdaftar</div>
                    </div>
                    <div class="bg-slate-900/40 border border-slate-800/60 rounded-2xl p-4 sm:p-5">
                        <div class="text-xl sm:text-2xl font-bold text-blue-400 mb-1">Form &amp; Excel</div>
                        <div class="text-xs text-slate-400">Output Cetak &amp; Rekap Data</div>
                    </div>
                </div>

            </div>
        </section>

        <!-- ALUR PENDAFTARAN SECTION -->
        <section id="alur" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 border-t border-slate-900 bg-slate-950/60">
            <div class="max-w-7xl mx-auto">
                <div class="text-center max-w-3xl mx-auto mb-14 sm:mb-20">
                    <h2 class="text-xs font-bold uppercase tracking-widest text-cyan-400 mb-2">Mudah, Cepat &amp; Transparan</h2>
                    <h3 class="text-2xl sm:text-4xl font-extrabold text-white">Alur Pendaftaran Pokdakan</h3>
                    <p class="text-slate-400 text-sm sm:text-base mt-3">
                        Proses pendaftaran dilakukan secara daring mulai dari pengisian formulir hingga pengesahan SK Registrasi dan Kartu KUSUKA.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                    <!-- Card 1: Isi Formulir -->
                    <div class="bg-slate-900/40 border border-slate-800 rounded-3xl p-6 relative group hover:border-cyan-500/50 hover:bg-slate-900/70 transition-all flex flex-col justify-between">
                        <div>
                            <div class="w-10 h-10 rounded-2xl bg-blue-500/10 border border-blue-500/30 text-blue-400 font-extrabold flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                                1
                            </div>
                            <h4 class="text-lg font-bold text-white mb-2">Pengisian Formulir</h4>
                            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                                Pendaftar melengkapi identitas kelompok, daftar pengurus beserta jabatan, daftar luasan kolam budidaya, dan dokumen legalitas.
                            </p>
                        </div>
                        <div class="mt-6 pt-3 border-t border-slate-800/60 text-[11px] font-semibold text-blue-400">
                            Pendaftar Pokdakan (Online)
                        </div>
                    </div>

                    <!-- Card 2: Verifikasi Administrasi -->
                    <div class="bg-slate-900/40 border border-slate-800 rounded-3xl p-6 relative group hover:border-cyan-500/50 hover:bg-slate-900/70 transition-all flex flex-col justify-between">
                        <div>
                            <div class="w-10 h-10 rounded-2xl bg-indigo-500/10 border border-indigo-500/30 text-indigo-400 font-extrabold flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                                2
                            </div>
                            <h4 class="text-lg font-bold text-white mb-2">Verifikasi Administrasi</h4>
                            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                                Petugas kantor memeriksa kelengkapan berkas Berita Acara, SK Kelurahan, Surat Keterangan Usaha, data pengurus, dan kolam budidaya.
                            </p>
                        </div>
                        <div class="mt-6 pt-3 border-t border-slate-800/60 text-[11px] font-semibold text-indigo-400">
                            Verifikasi Kantor &amp; Kabid
                        </div>
                    </div>

                    <!-- Card 3: Pengesahan -->
                    <div class="bg-slate-900/40 border border-slate-800 rounded-3xl p-6 relative group hover:border-cyan-500/50 hover:bg-slate-900/70 transition-all flex flex-col justify-between">
                        <div>
                            <div class="w-10 h-10 rounded-2xl bg-purple-500/10 border border-purple-500/30 text-purple-400 font-extrabold flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                                3
                            </div>
                            <h4 class="text-lg font-bold text-white mb-2">Pengesahan Kadis</h4>
                            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                                Kepala Dinas mengesahkan pendaftaran dengan menerbitkan Nomor SK Registrasi resmi serta melampirkan Kartu KUSUKA.
                            </p>
                        </div>
                        <div class="mt-6 pt-3 border-t border-slate-800/60 text-[11px] font-semibold text-purple-400">
                            Kepala Dinas
                        </div>
                    </div>

                    <!-- Card 4: Hasil Akhir -->
                    <div class="bg-slate-900/40 border border-slate-800 rounded-3xl p-6 relative group hover:border-cyan-500/50 hover:bg-slate-900/70 transition-all flex flex-col justify-between">
                        <div>
                            <div class="w-10 h-10 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 font-extrabold flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                                4
                            </div>
                            <h4 class="text-lg font-bold text-white mb-2">SK, KUSUKA &amp; Output</h4>
                            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                                Kelompok resmi terdaftar. File SK dan Kartu KUSUKA tersedia di Cek Status, dilengkapi output berupa Formulir Cetak dan rekap Excel.
                            </p>
                        </div>
                        <div class="mt-6 pt-3 border-t border-slate-800/60 text-[11px] font-semibold text-emerald-400">
                            Selesai / Terdaftar
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- PERSYARATAN PENDAFTARAN SECTION -->
        <section id="persyaratan" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="text-center max-w-3xl mx-auto mb-14">
                    <h2 class="text-xs font-bold uppercase tracking-widest text-cyan-400 mb-2">Kelengkapan Pendaftaran</h2>
                    <h3 class="text-2xl sm:text-4xl font-extrabold text-white">Persyaratan Pendaftaran Pokdakan</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                    <div class="bg-gradient-to-b from-slate-900/60 to-slate-950 border border-slate-800 rounded-3xl p-8 relative overflow-hidden">
                        <div class="w-12 h-12 rounded-2xl bg-cyan-500/10 border border-cyan-500/30 flex items-center justify-center text-cyan-400 mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <h4 class="text-xl font-bold text-white mb-3">Struktur Pengurus &amp; Anggota</h4>
                        <p class="text-slate-400 text-sm leading-relaxed mb-4">
                            Seluruh personil kelompok (Ketua, Sekretaris, Bendahara, dan Anggota) didaftarkan dalam satu formulir terpadu sesuai pilihan Jabatan.
                        </p>
                        <div class="text-xs text-cyan-400 font-semibold flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Minimal 1 personil dengan Jabatan Ketua
                        </div>
                    </div>

                    <div class="bg-gradient-to-b from-slate-900/60 to-slate-950 border border-slate-800 rounded-3xl p-8 relative overflow-hidden">
                        <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/30 flex items-center justify-center text-amber-400 mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        </div>
                        <h4 class="text-xl font-bold text-white mb-3">Luasan Kolam Budidaya</h4>
                        <p class="text-slate-400 text-sm leading-relaxed mb-4">
                            Sertakan daftar kolam budidaya milik kelompok meliputi nama kolam, luas kolam (m&sup2;), komoditas budidaya, dan rata-rata produksi per bulan.
                        </p>
                        <div class="text-xs text-amber-400 font-semibold flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Dapat menambahkan lebih dari 1 kolam
                        </div>
                    </div>

                    <div class="bg-gradient-to-b from-slate-900/60 to-slate-950 border border-slate-800 rounded-3xl p-8 relative overflow-hidden">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center text-emerald-400 mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <h4 class="text-xl font-bold text-white mb-3">Dokumen &amp; Output Resmi</h4>
                        <p class="text-slate-400 text-sm leading-relaxed mb-4">
                            Lampirkan Berita Acara, SK Kelurahan, Surat Keterangan Usaha, serta dokumentasi. Hasil pendaftaran tersedia dalam bentuk Formulir Cetak, Excel, SK Resmi, dan Kartu KUSUKA.
                        </p>
                        <div class="text-xs text-emerald-400 font-semibold flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Output berupa Form &amp; Excel (.xlsx)
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- CTA CALLOUT BANNER -->
        <section class="py-16 sm:py-20 px-4 sm:px-6 lg:px-8">
            <div class="max-w-5xl mx-auto rounded-3xl bg-gradient-to-r from-cyan-900/40 via-blue-900/30 to-slate-900 border border-cyan-500/30 p-8 sm:p-12 md:p-16 text-center relative overflow-hidden shadow-2xl">
                <div class="absolute -right-20 -top-20 w-64 h-64 bg-cyan-500/20 rounded-full blur-3xl pointer-events-none"></div>
                <h3 class="text-2xl sm:text-4xl font-extrabold text-white mb-4">Siap Mendaftarkan Pokdakan Anda?</h3>
                <p class="text-slate-300 text-sm sm:text-base max-w-2xl mx-auto mb-8">
                    Proses pendaftaran mudah, cepat, dan digital. Daftarkan kelompok pembudidaya ikan Anda sekarang melalui Dinas Ketahanan Pangan, Perikanan, dan Pertanian Kota Bontang.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="/register"
                       class="w-full sm:w-auto px-8 py-3.5 rounded-xl font-extrabold text-sm sm:text-base text-slate-950 bg-cyan-400 hover:bg-cyan-300 shadow-[0_0_25px_rgba(34,211,238,0.5)] transition-all">
                        Mulai Pendaftaran Pokdakan &rarr;
                    </a>
                    <a href="/cek-status"
                       class="w-full sm:w-auto px-6 py-3.5 rounded-xl font-semibold text-sm sm:text-base text-white bg-slate-900/80 hover:bg-slate-800 border border-slate-700 transition-all">
                        Lacak Status Pendaftaran
                    </a>
                </div>
            </div>
        </section>

    </main>

    <!-- Professional Footer -->
    <footer class="relative z-10 border-t border-slate-900 bg-slate-950/90 backdrop-blur text-slate-400 text-sm">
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
