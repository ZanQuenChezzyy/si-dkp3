<div class="min-h-screen bg-slate-950 text-slate-200 py-12 px-4 sm:px-6 lg:px-8 font-sans selection:bg-cyan-500 selection:text-white">
    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-600 tracking-tight mb-4">
                Cek Status Pendaftaran
            </h1>
            <p class="text-slate-400 text-lg font-light max-w-2xl mx-auto">
                Lacak status registrasi Kelompok Pembudidaya Ikan Anda menggunakan NIK Ketua Kelompok.
            </p>
        </div>

        <!-- Form Pencarian -->
        <div class="bg-slate-900/50 backdrop-blur-xl border border-slate-800 rounded-3xl p-8 shadow-2xl relative overflow-hidden mb-8">
            <div class="absolute -top-24 -right-24 w-48 h-48 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>
            
            <form wire:submit="cari" class="space-y-6">
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-300">NIK Ketua Kelompok</label>
                    <div class="flex gap-4">
                        <input type="text" wire:model="nik" class="flex-1 bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all" placeholder="Masukkan 16 digit NIK">
                        <button type="submit" class="px-6 py-3 rounded-xl font-bold text-slate-900 bg-cyan-400 hover:bg-cyan-300 shadow-[0_0_20px_rgba(34,211,238,0.4)] transition-all flex gap-2 items-center">
                            <span wire:loading.remove wire:target="cari">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </span>
                            <span wire:loading wire:target="cari">
                                <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            </span>
                            Cari
                        </button>
                    </div>
                    @error('nik') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </form>
        </div>

        <!-- Hasil / Pesan Error -->
        @if($errorMessage)
            <div class="bg-red-500/10 border border-red-500/20 rounded-2xl p-6 text-red-400 flex items-start gap-4 animate-fade-in-up">
                <svg class="w-6 h-6 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <div>
                    <h4 class="font-semibold text-lg mb-1">Data Tidak Ditemukan</h4>
                    <p class="text-sm opacity-90">{{ $errorMessage }}</p>
                </div>
            </div>
        @endif

        @if($hasil)
            <div class="bg-slate-900/80 backdrop-blur border border-slate-800 rounded-3xl p-8 shadow-2xl animate-fade-in-up">
                <div class="flex items-center justify-between mb-8 border-b border-slate-800 pb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-white mb-1">{{ $hasil['nama_kelompok'] }}</h2>
                        <p class="text-slate-400 text-sm">Tgl Pendaftaran: {{ \Carbon\Carbon::parse($hasil['tanggal'])->format('d M Y') }}</p>
                    </div>
                    
                    @if($hasil['status'] === 'Diterima')
                        <span class="px-4 py-2 rounded-full bg-green-500/20 text-green-400 border border-green-500/30 font-bold text-sm tracking-wide flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            DITERIMA
                        </span>
                    @elseif($hasil['status'] === 'Ditolak')
                        <span class="px-4 py-2 rounded-full bg-red-500/20 text-red-400 border border-red-500/30 font-bold text-sm tracking-wide flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            DITOLAK
                        </span>
                    @else
                        <span class="px-4 py-2 rounded-full bg-amber-500/20 text-amber-400 border border-amber-500/30 font-bold text-sm tracking-wide flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            PROSES
                        </span>
                    @endif
                </div>

                <div class="space-y-6">
                    @if($hasil['status'] === 'Proses')
                        <div class="flex gap-4 items-start text-amber-200 bg-amber-500/10 p-5 rounded-2xl border border-amber-500/20">
                            <svg class="w-6 h-6 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p class="text-sm leading-relaxed">
                                Berkas pendaftaran kelompok Anda telah kami terima dan saat ini sedang dalam proses verifikasi oleh tim DKP3. Mohon periksa kembali halaman ini secara berkala.
                            </p>
                        </div>
                    @elseif($hasil['status'] === 'Ditolak')
                        <div class="flex gap-4 items-start text-red-200 bg-red-500/10 p-5 rounded-2xl border border-red-500/20">
                            <svg class="w-6 h-6 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            <p class="text-sm leading-relaxed">
                                Mohon maaf, pendaftaran Anda ditolak. Ini biasanya terjadi karena berkas legalitas tidak valid atau kurang lengkap. Silakan ajukan pendaftaran ulang dengan data yang benar.
                            </p>
                        </div>
                    @elseif($hasil['status'] === 'Diterima')
                        <div class="flex gap-4 items-start text-green-200 bg-green-500/10 p-5 rounded-2xl border border-green-500/20 mb-6">
                            <svg class="w-6 h-6 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p class="text-sm leading-relaxed font-medium">
                                Selamat! Pendaftaran Kelompok Anda telah disetujui. Data Anda telah resmi tercatat di sistem DKP3.
                            </p>
                        </div>
                        
                        <!-- Informasi Akses Login -->
                        <div class="bg-slate-950 rounded-2xl p-6 border border-slate-800">
                            <h4 class="text-slate-300 font-semibold mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                                Akses Panel Ketua Kelompok
                            </h4>
                            <p class="text-sm text-slate-400 mb-4 leading-relaxed">
                                Anda sekarang dapat login ke Panel Admin DKP3 untuk mengelola data anggota secara mandiri. Gunakan kredensial di bawah ini:
                            </p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="bg-slate-900 p-4 rounded-xl border border-slate-800 flex flex-col justify-center">
                                    <span class="block text-xs font-medium text-slate-500 mb-1">Email Login</span>
                                    <code class="text-cyan-400 font-mono text-sm break-all leading-tight">{{ $hasil['email'] }}</code>
                                </div>
                                <div class="bg-slate-900 p-4 rounded-xl border border-slate-800 flex flex-col justify-center">
                                    <span class="block text-xs font-medium text-slate-500 mb-1">Password Default</span>
                                    <code class="text-cyan-400 font-mono text-sm break-all leading-tight">{{ $hasil['nik'] }}</code>
                                </div>
                            </div>
                            
                            <div class="mt-6 text-center">
                                <a href="/admin" target="_blank" class="inline-block px-6 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg transition-colors border border-slate-700 text-sm font-medium">
                                    Buka Halaman Login Admin &rarr;
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif
        
        <div class="text-center mt-12">
            <a href="/register" wire:navigate class="text-slate-400 hover:text-cyan-400 text-sm font-medium transition-colors">
                &larr; Kembali ke Form Pendaftaran
            </a>
        </div>
    </div>
    
    <style>
        .animate-fade-in-up {
            animation: fadeInUp 0.5s ease-out forwards;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</div>
