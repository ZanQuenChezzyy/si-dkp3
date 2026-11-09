<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>DKP3 Bontang - Layanan Pokdakan Terintegrasi</title>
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
    <header class="fixed top-0 w-full z-50 bg-slate-950/80 backdrop-blur-xl border-b border-slate-800/80 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 sm:h-20">
                <!-- Logo -->
                <a href="/" class="flex-shrink-0 flex items-center gap-3 group focus:outline-none">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-cyan-500 to-blue-600 flex items-center justify-center shadow-lg shadow-cyan-500/25 group-hover:scale-105 transition-transform duration-300">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div class="flex flex-col text-left">
                        <span class="font-extrabold text-lg sm:text-xl tracking-tight text-white leading-none">
                            DKP3<span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500">Bontang</span>
                        </span>
                        <span class="text-[10px] text-slate-400 font-medium tracking-wider uppercase mt-1">SI Pengelolaan Pokdakan</span>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <nav class="hidden md:flex items-center space-x-2">
                    <a href="#beranda" class="px-3.5 py-2 rounded-xl text-sm font-medium text-cyan-400 bg-cyan-500/10">Beranda</a>
                    <a href="#alur" class="px-3.5 py-2 rounded-xl text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-900/60 transition-colors">Alur Verifikasi</a>
                    <a href="#ketentuan" class="px-3.5 py-2 rounded-xl text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-900/60 transition-colors">Ketentuan</a>
                    <a href="/register" class="px-4 py-2 rounded-xl text-sm font-bold text-cyan-400 hover:text-cyan-300 bg-cyan-500/10 hover:bg-cyan-500/20 border border-cyan-500/30 transition-all">
                        Daftar Pokdakan
                    </a>
                    <a href="/cek-status" class="px-3.5 py-2 rounded-xl text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-900/60 transition-colors">
                        Cek Status
                    </a>
                    <a href="/admin" class="ml-2 inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold text-white bg-slate-900 hover:bg-slate-800 border border-slate-700/80 shadow-sm transition-all">
                        Login Portal
                    </a>
                </nav>
                
                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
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
             class="md:hidden border-b border-slate-800 bg-slate-950/95 backdrop-blur-2xl px-4 pt-3 pb-6 space-y-2 shadow-2xl"
             style="display: none;">
            <a href="#beranda" @click="mobileNav = false" class="block px-4 py-3 rounded-xl text-base font-semibold text-cyan-400 bg-cyan-500/10">Beranda</a>
            <a href="#alur" @click="mobileNav = false" class="block px-4 py-3 rounded-xl text-base font-medium text-slate-300 hover:bg-slate-900">Alur Verifikasi</a>
            <a href="#ketentuan" @click="mobileNav = false" class="block px-4 py-3 rounded-xl text-base font-medium text-slate-300 hover:bg-slate-900">Ketentuan & Mutasi</a>
            <a href="/register" class="block px-4 py-3 rounded-xl text-base font-bold text-cyan-300 bg-cyan-900/30 border border-cyan-500/30">Daftar Pokdakan Sekarang</a>
            <a href="/cek-status" class="block px-4 py-3 rounded-xl text-base font-medium text-slate-300 hover:bg-slate-900">Cek Status Pendaftaran</a>
            <div class="pt-2">
                <a href="/admin" class="flex items-center justify-center gap-2 w-full py-3 rounded-xl text-base font-bold text-white bg-slate-900 border border-slate-700">
                    Login Portal DKP3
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
                    <span>Sistem Informasi Pengelolaan Data Perikanan Kota Bontang</span>
                </div>
                
                <!-- Hero Heading -->
                <h1 class="text-3xl sm:text-5xl md:text-6xl lg:text-7xl font-black text-transparent bg-clip-text bg-gradient-to-b from-white via-slate-100 to-slate-400 tracking-tight leading-[1.15] sm:leading-[1.12]">
                    Registrasi Digital & Tata Kelola <br class="hidden sm:inline" />
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-sky-400 to-blue-500">
                        Pokdakan Kota Bontang
                    </span>
                </h1>
                
                <!-- Hero Subtitle -->
                <p class="max-w-3xl mx-auto text-sm sm:text-lg md:text-xl text-slate-300/90 font-normal leading-relaxed sm:leading-relaxed">
                    Solusi terpadu pembentukan, verifikasi berjenjang oleh Penyuluh hingga pengesahan SK Kepala Dinas, serta pencatatan mutasi kelompok pembudidaya ikan secara transparan dan akurat.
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
                        <div class="text-xl sm:text-2xl font-bold text-white mb-1">5 Tahapan</div>
                        <div class="text-xs text-slate-400">Verifikasi Berjenjang Resmi</div>
                    </div>
                    <div class="bg-slate-900/40 border border-slate-800/60 rounded-2xl p-4 sm:p-5">
                        <div class="text-xl sm:text-2xl font-bold text-cyan-400 mb-1">1 Pintu</div>
                        <div class="text-xs text-slate-400">Ketua & Anggota Terpadu</div>
                    </div>
                    <div class="bg-slate-900/40 border border-slate-800/60 rounded-2xl p-4 sm:p-5">
                        <div class="text-xl sm:text-2xl font-bold text-emerald-400 mb-1">Min. 1 Tahun</div>
                        <div class="text-xs text-slate-400">Syarat Pengajuan Mutasi</div>
                    </div>
                    <div class="bg-slate-900/40 border border-slate-800/60 rounded-2xl p-4 sm:p-5">
                        <div class="text-xl sm:text-2xl font-bold text-blue-400 mb-1">Excel Ready</div>
                        <div class="text-xs text-slate-400">Rekapitulasi Staf Kantor</div>
                    </div>
                </div>

            </div>
        </section>

        <!-- ALUR VERIFIKASI SECTION -->
        <section id="alur" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 border-t border-slate-900 bg-slate-950/60">
            <div class="max-w-7xl mx-auto">
                <div class="text-center max-w-3xl mx-auto mb-14 sm:mb-20">
                    <h2 class="text-xs font-bold uppercase tracking-widest text-cyan-400 mb-2">Proses Transparan & Terarah</h2>
                    <h3 class="text-2xl sm:text-4xl font-extrabold text-white">Alur Verifikasi Pendaftaran Pokdakan</h3>
                    <p class="text-slate-400 text-sm sm:text-base mt-3">
                        Setiap pendaftaran diperiksa secara berjenjang mulai dari fakta lapangan hingga pengesahan tanda tangan Kepala Dinas.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6">
                    
                    <!-- Card 1: Penyuluh -->
                    <div class="bg-slate-900/40 border border-slate-800 rounded-3xl p-6 relative group hover:border-cyan-500/50 hover:bg-slate-900/70 transition-all flex flex-col justify-between">
                        <div>
                            <div class="w-10 h-10 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-400 font-extrabold flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                                1
                            </div>
                            <h4 class="text-lg font-bold text-white mb-2">Verifikasi Lapangan</h4>
                            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                                Penyuluh turun ke lokasi budidaya untuk mengecek fisik sarana, kebenaran kelompok, dan personil.
                            </p>
                        </div>
                        <div class="mt-6 pt-3 border-t border-slate-800/60 text-[11px] font-semibold text-amber-400">
                            Penyuluh Lapangan
                        </div>
                    </div>

                    <!-- Card 2: Staf Kantor -->
                    <div class="bg-slate-900/40 border border-slate-800 rounded-3xl p-6 relative group hover:border-cyan-500/50 hover:bg-slate-900/70 transition-all flex flex-col justify-between">
                        <div>
                            <div class="w-10 h-10 rounded-2xl bg-blue-500/10 border border-blue-500/30 text-blue-400 font-extrabold flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                                2
                            </div>
                            <h4 class="text-lg font-bold text-white mb-2">Verifikasi Kantor</h4>
                            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                                Staf pembudidaya di kantor memeriksa keabsahan berkas Berita Acara, SK Kelurahan, dan NIK pengurus.
                            </p>
                        </div>
                        <div class="mt-6 pt-3 border-t border-slate-800/60 text-[11px] font-semibold text-blue-400">
                            Staf Pembudidaya
                        </div>
                    </div>

                    <!-- Card 3: Kabid -->
                    <div class="bg-slate-900/40 border border-slate-800 rounded-3xl p-6 relative group hover:border-cyan-500/50 hover:bg-slate-900/70 transition-all flex flex-col justify-between">
                        <div>
                            <div class="w-10 h-10 rounded-2xl bg-indigo-500/10 border border-indigo-500/30 text-indigo-400 font-extrabold flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                                3
                            </div>
                            <h4 class="text-lg font-bold text-white mb-2">Persetujuan Kabid</h4>
                            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                                Kepala Bidang menelaah kelayakan kelompok dan memberikan rekomendasi disposisi persetujuan.
                            </p>
                        </div>
                        <div class="mt-6 pt-3 border-t border-slate-800/60 text-[11px] font-semibold text-indigo-400">
                            Kepala Bidang (Kabid)
                        </div>
                    </div>

                    <!-- Card 4: Kadis -->
                    <div class="bg-slate-900/40 border border-slate-800 rounded-3xl p-6 relative group hover:border-cyan-500/50 hover:bg-slate-900/70 transition-all flex flex-col justify-between">
                        <div>
                            <div class="w-10 h-10 rounded-2xl bg-purple-500/10 border border-purple-500/30 text-purple-400 font-extrabold flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                                4
                            </div>
                            <h4 class="text-lg font-bold text-white mb-2">Pengesahan Kadis</h4>
                            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                                Kepala Dinas menerbitkan dan menandatangani SK Registrasi resmi untuk kelompok yang disetujui.
                            </p>
                        </div>
                        <div class="mt-6 pt-3 border-t border-slate-800/60 text-[11px] font-semibold text-purple-400">
                            Kepala Dinas (Kadis)
                        </div>
                    </div>

                    <!-- Card 5: Rekap -->
                    <div class="bg-slate-900/40 border border-slate-800 rounded-3xl p-6 relative group hover:border-cyan-500/50 hover:bg-slate-900/70 transition-all flex flex-col justify-between">
                        <div>
                            <div class="w-10 h-10 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 font-extrabold flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                                5
                            </div>
                            <h4 class="text-lg font-bold text-white mb-2">SK Terbit & Rekap</h4>
                            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                                Dokumen kembali ke staf kantor, status kelompok AKTIF, akun portal dibuat, dan data masuk rekap laporan.
                            </p>
                        </div>
                        <div class="mt-6 pt-3 border-t border-slate-800/60 text-[11px] font-semibold text-emerald-400">
                            Selesai / Terdaftar
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- KETENTUAN POKDAKAN SECTION -->
        <section id="ketentuan" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="text-center max-w-3xl mx-auto mb-14">
                    <h2 class="text-xs font-bold uppercase tracking-widest text-cyan-400 mb-2">Aturan & Tata Tertib</h2>
                    <h3 class="text-2xl sm:text-4xl font-extrabold text-white">Ketentuan Registrasi & Pengelolaan Pokdakan</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    
                    <div class="bg-gradient-to-b from-slate-900/60 to-slate-950 border border-slate-800 rounded-3xl p-8 relative overflow-hidden">
                        <div class="w-12 h-12 rounded-2xl bg-cyan-500/10 border border-cyan-500/30 flex items-center justify-center text-cyan-400 mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <h4 class="text-xl font-bold text-white mb-3">Keanggotaan Terpadu</h4>
                        <p class="text-slate-400 text-sm leading-relaxed mb-4">
                            Seluruh personil kelompok (Ketua, Sekretaris, Bendahara, dan Anggota) didaftarkan dalam satu formulir terpadu yang dibedakan berdasarkan pilihan Profesi.
                        </p>
                        <div class="text-xs text-cyan-400 font-semibold flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Minimal 1 personil berprofesi Ketua
                        </div>
                    </div>

                    <div class="bg-gradient-to-b from-slate-900/60 to-slate-950 border border-slate-800 rounded-3xl p-8 relative overflow-hidden">
                        <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/30 flex items-center justify-center text-amber-400 mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h4 class="text-xl font-bold text-white mb-3">Ketentuan Mutasi (1 Tahun)</h4>
                        <p class="text-slate-400 text-sm leading-relaxed mb-4">
                            Pengajuan perubahan data (pergantian ketua, penambahan/pengurangan anggota) baru diperbolehkan setelah masa registrasi awal berjalan minimal 1 tahun (365 hari).
                        </p>
                        <div class="text-xs text-amber-400 font-semibold flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Wajib melampirkan berkas perubahan baru
                        </div>
                    </div>

                    <div class="bg-gradient-to-b from-slate-900/60 to-slate-950 border border-slate-800 rounded-3xl p-8 relative overflow-hidden">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center text-emerald-400 mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <h4 class="text-xl font-bold text-white mb-3">Tata Kelola Status</h4>
                        <p class="text-slate-400 text-sm leading-relaxed mb-4">
                            Kelompok vakum tetap disimpan dengan catatan status tidak aktif. Sedangkan kelompok yang bubar resmi akan dihapus permanen dari sistem untuk menjaga integritas data.
                        </p>
                        <div class="text-xs text-emerald-400 font-semibold flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Rekapitulasi otomatis berkala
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
                    Proses mudah, cepat, dan digital. Daftarkan kelompok pembudidaya ikan Anda sekarang untuk mendapatkan pembinaan dan legalitas resmi dari DKP3 Kota Bontang.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="/register" 
                       class="w-full sm:w-auto px-8 py-3.5 rounded-xl font-extrabold text-sm sm:text-base text-slate-950 bg-cyan-400 hover:bg-cyan-300 shadow-[0_0_25px_rgba(34,211,238,0.5)] transition-all">
                        Mulai Registrasi Pokdakan &rarr;
                    </a>
                    <a href="/cek-status" 
                       class="w-full sm:w-auto px-6 py-3.5 rounded-xl font-semibold text-sm sm:text-base text-white bg-slate-900/80 hover:bg-slate-800 border border-slate-700 transition-all">
                        Lacak Status Pengajuan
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
                        <div class="w-7 h-7 rounded-lg bg-gradient-to-tr from-cyan-500 to-blue-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <span class="font-bold text-white text-base">DKP3 Kota Bontang</span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-400 leading-relaxed max-w-sm">
                        Dinas Ketahanan Pangan, Perikanan dan Pertanian Kota Bontang. Sistem Informasi Pengelolaan Data Perikanan Budidaya dan Kelompok Pembudidaya Ikan (Pokdakan).
                    </p>
                </div>

                <div class="space-y-2.5">
                    <h5 class="text-xs font-semibold text-white tracking-wider uppercase">Layanan Cepat</h5>
                    <ul class="space-y-1.5 text-xs sm:text-sm">
                        <li><a href="/register" class="hover:text-cyan-400 transition-colors">Formulir Pendaftaran</a></li>
                        <li><a href="/cek-status" class="hover:text-cyan-400 transition-colors">Lacak Status Pengajuan</a></li>
                        <li><a href="/admin" class="hover:text-cyan-400 transition-colors">Portal Staf & Administrator</a></li>
                    </ul>
                </div>

                <div class="space-y-2.5">
                    <h5 class="text-xs font-semibold text-white tracking-wider uppercase">Alur Verifikasi</h5>
                    <ul class="space-y-1 text-[11px] sm:text-xs text-slate-400">
                        <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span> 1. Verifikasi Penyuluh Lapangan</li>
                        <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span> 2. Verifikasi Staf Kantor</li>
                        <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-indigo-400"></span> 3. Persetujuan Kabid</li>
                        <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> 4. Pengesahan SK & TTD Kadis</li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-900 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} DKP3 Kota Bontang. Seluruh hak cipta dilindungi.</p>
                <p class="text-slate-400">Pemberdayaan Perikanan Budidaya Mandiri</p>
            </div>
        </div>
    </footer>

</body>
</html>
