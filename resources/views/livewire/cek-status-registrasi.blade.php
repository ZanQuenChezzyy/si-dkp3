<div class="min-h-screen py-8 sm:py-12 px-3 sm:px-6 lg:px-8 font-sans selection:bg-cyan-500 selection:text-white"
     x-data="{ copied: false }">
    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-8 sm:mb-12">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-cyan-500/10 border border-cyan-500/30 text-xs font-semibold text-cyan-700 dark:text-cyan-400 mb-4 backdrop-blur-sm">
                <span class="w-2 h-2 rounded-full bg-cyan-500 dark:bg-cyan-400 animate-pulse"></span>
                <span>Pelacakan Status &amp; Hasil Akhir Pendaftaran</span>
            </div>
            <h1 class="text-2xl sm:text-4xl md:text-5xl font-black text-slate-900 dark:text-transparent dark:bg-clip-text dark:bg-gradient-to-r dark:from-white dark:via-slate-100 dark:to-slate-400 tracking-tight mb-3">
                Lacak Status Pendaftaran
            </h1>
            <p class="text-slate-600 dark:text-slate-400 text-xs sm:text-base font-normal max-w-xl mx-auto leading-relaxed px-2">
                Pantau proses pendaftaran Pokdakan Anda mulai dari verifikasi administrasi hingga penerbitan SK Resmi dan Kartu KUSUKA.
            </p>
        </div>

        <!-- Form Pencarian -->
        <div class="bg-white/95 dark:bg-slate-900/60 backdrop-blur-xl border border-slate-200 dark:border-slate-800/80 rounded-2xl sm:rounded-3xl p-5 sm:p-8 shadow-xl dark:shadow-2xl relative overflow-hidden mb-8">
            <div class="absolute -top-24 -right-24 w-48 h-48 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <form wire:submit="cari" class="space-y-4">
                <div class="space-y-2">
                    <label class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-300">
                        NIK Ketua Kelompok (16 Digit)
                    </label>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="relative flex-1">
                            <input type="text" wire:model="nik" maxlength="25" inputmode="numeric"
                                   class="w-full bg-slate-50 dark:bg-slate-950/80 border border-slate-300 dark:border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all font-mono tracking-wider"
                                   placeholder="Contoh: 6474010101010001">
                        </div>
                        <button type="submit"
                                class="px-6 py-3 rounded-xl font-extrabold text-sm text-white dark:text-slate-950 bg-cyan-600 hover:bg-cyan-500 dark:bg-cyan-400 dark:hover:bg-cyan-300 shadow-md dark:shadow-[0_0_20px_rgba(34,211,238,0.4)] transition-all flex justify-center items-center gap-2">
                            <span wire:loading.remove wire:target="cari" class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                <span>Cari Data</span>
                            </span>
                            <span wire:loading wire:target="cari" class="flex items-center gap-2">
                                <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                <span>Mencari...</span>
                            </span>
                        </button>
                    </div>
                    @error('nik') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </form>
        </div>

        <!-- Alert Error -->
        @if($errorMessage)
            <div class="bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/30 rounded-2xl p-5 text-red-700 dark:text-red-400 flex items-start gap-3.5 mb-8 animate-fade-in-up">
                <svg class="w-5 h-5 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <div>
                    <h4 class="font-bold text-sm sm:text-base text-red-800 dark:text-red-300 mb-0.5">Data Tidak Ditemukan</h4>
                    <p class="text-xs sm:text-sm text-red-700 dark:text-red-400/90 leading-relaxed">{{ $errorMessage }}</p>
                </div>
            </div>
        @endif

        <!-- Card Hasil Pencarian -->
        @if($hasil)
            @php
                $statusOrder = [
                    'Proses' => 1,
                    'Verifikasi Staf' => 1,
                    'Persetujuan Kabid' => 2,
                    'Menunggu TTD Kadis' => 3,
                    'Selesai' => 4,
                    'Diterima' => 4,
                    'Ditolak' => 0,
                ];
                $currentStepNum = $statusOrder[$hasil['status']] ?? 1;
                $isCompleted = in_array($hasil['status'], ['Selesai', 'Diterima']);
                $isRejected = ($hasil['status'] === 'Ditolak');
                $isApprovedByKadis = !empty($hasil['is_approved_by_kadis']);
            @endphp

            <div wire:poll.5s="refreshStatus" class="bg-white/95 dark:bg-slate-900/70 backdrop-blur-xl border border-slate-200 dark:border-slate-800/80 rounded-2xl sm:rounded-3xl p-5 sm:p-8 shadow-xl dark:shadow-2xl space-y-6 animate-fade-in-up">

                <!-- Hasil Top Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-200 dark:border-slate-800">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ $hasil['nama_kelompok'] }}</h2>
                            @if(!empty($hasil['status_kelompok']))
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $hasil['status_kelompok'] === 'Aktif' ? 'bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-500/30' : 'bg-amber-100 dark:bg-amber-500/20 text-amber-700 dark:text-amber-300 border border-amber-300 dark:border-amber-500/30' }}">
                                    {{ $hasil['status_kelompok'] }}
                                </span>
                            @endif
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-500/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                Realtime @if($lastSyncedAt) &bull; {{ $lastSyncedAt }} @endif
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                            Tanggal Pengajuan: <span class="text-slate-800 dark:text-slate-200 font-medium">{{ \Carbon\Carbon::parse($hasil['tanggal'])->format('d M Y') }}</span>
                            @if(($hasil['jumlah_kolam'] ?? 0) > 0)
                                &bull; <span class="text-slate-800 dark:text-slate-200 font-medium">{{ $hasil['jumlah_kolam'] }} Kolam ({{ number_format($hasil['total_luas_kolam'] ?? 0, 2, ',', '.') }} m&sup2;)</span>
                            @endif
                        </p>
                        @if($isApprovedByKadis && !empty($hasil['tanggal_pengesahan']))
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                Tanggal Pengesahan: <span class="text-emerald-700 dark:text-emerald-400 font-semibold">{{ \Carbon\Carbon::parse($hasil['tanggal_pengesahan'])->format('d M Y') }}</span>
                            </p>
                        @endif
                        @if($isApprovedByKadis && !empty($hasil['nomor_sk']))
                            <p class="text-xs text-cyan-700 dark:text-cyan-400 font-mono mt-0.5">
                                No. SK: <span class="font-bold">{{ $hasil['nomor_sk'] }}</span>
                            </p>
                        @endif
                        @if($isApprovedByKadis && !empty($hasil['nomor_kartu_kusuka']))
                            <p class="text-xs text-emerald-700 dark:text-emerald-400 font-mono mt-0.5">
                                No. Kartu KUSUKA: <span class="font-bold">{{ $hasil['nomor_kartu_kusuka'] }}</span>
                            </p>
                        @endif
                    </div>

                    <div class="flex flex-col items-start sm:items-end gap-2">
                        @if($isCompleted)
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 border border-emerald-300 dark:border-emerald-500/40 font-extrabold text-xs tracking-wider">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                SELESAI / TERDAFTAR
                            </span>
                        @elseif($isRejected)
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-400 border border-red-300 dark:border-red-500/40 font-extrabold text-xs tracking-wider">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                DITOLAK
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-cyan-100 dark:bg-cyan-500/20 text-cyan-800 dark:text-cyan-300 border border-cyan-300 dark:border-cyan-500/40 font-extrabold text-xs tracking-wider">
                                <span class="w-2 h-2 rounded-full bg-cyan-500 dark:bg-cyan-400 animate-ping"></span>
                                {{ strtoupper($hasil['status']) }}
                            </span>
                        @endif

                        @if(!empty($hasil['kelompok_id']) && $isApprovedByKadis)
                            <a href="{{ route('pokdakan.formulir', $hasil['kelompok_id']) }}" target="_blank"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-900 dark:bg-slate-800 hover:bg-slate-800 dark:hover:bg-slate-700 text-cyan-300 border border-slate-700 text-xs font-semibold transition-all">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                Cetak Output Formulir
                            </a>
                        @elseif(!$isRejected)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-300 border border-amber-300 dark:border-amber-500/30 text-[11px] font-semibold">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                Cetak formulir menunggu persetujuan Kepala Dinas
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Interactive Workflow Timeline Stepper -->
                @if(!$isRejected)
                <div class="py-4">
                    <h4 class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-4">Progres Pendaftaran:</h4>

                    <!-- Desktop / Tablet Timeline (>= sm) -->
                    <div class="hidden sm:grid grid-cols-4 gap-3 relative">
                        <div class="flex flex-col items-center text-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold mb-2 transition-all {{ $currentStepNum > 1 ? 'bg-emerald-600 dark:bg-emerald-500 text-white dark:text-slate-950 shadow-md shadow-emerald-500/30' : 'bg-cyan-600 dark:bg-cyan-500 text-white dark:text-slate-950 ring-4 ring-cyan-500/30 animate-pulse' }}">
                                {{ $currentStepNum > 1 ? '✓' : '1' }}
                            </div>
                            <span class="text-[11px] font-semibold {{ $currentStepNum >= 1 ? 'text-cyan-700 dark:text-cyan-300' : 'text-slate-500' }}">Verifikasi Staf</span>
                            <span class="text-[10px] text-slate-500">Staf Kantor</span>
                        </div>

                        <div class="flex flex-col items-center text-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold mb-2 transition-all {{ $currentStepNum > 2 ? 'bg-emerald-600 dark:bg-emerald-500 text-white dark:text-slate-950 shadow-md shadow-emerald-500/30' : ($currentStepNum === 2 ? 'bg-cyan-600 dark:bg-cyan-500 text-white dark:text-slate-950 ring-4 ring-cyan-500/30 animate-pulse' : 'bg-slate-200 dark:bg-slate-800 text-slate-500') }}">
                                {{ $currentStepNum > 2 ? '✓' : '2' }}
                            </div>
                            <span class="text-[11px] font-semibold {{ $currentStepNum >= 2 ? 'text-cyan-700 dark:text-cyan-300' : 'text-slate-500' }}">Persetujuan Kabid</span>
                            <span class="text-[10px] text-slate-500">Kepala Bidang</span>
                        </div>

                        <div class="flex flex-col items-center text-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold mb-2 transition-all {{ $currentStepNum > 3 ? 'bg-emerald-600 dark:bg-emerald-500 text-white dark:text-slate-950 shadow-md shadow-emerald-500/30' : ($currentStepNum === 3 ? 'bg-cyan-600 dark:bg-cyan-500 text-white dark:text-slate-950 ring-4 ring-cyan-500/30 animate-pulse' : 'bg-slate-200 dark:bg-slate-800 text-slate-500') }}">
                                {{ $currentStepNum > 3 ? '✓' : '3' }}
                            </div>
                            <span class="text-[11px] font-semibold {{ $currentStepNum >= 3 ? 'text-cyan-700 dark:text-cyan-300' : 'text-slate-500' }}">Menunggu TTD Kadis</span>
                            <span class="text-[10px] text-slate-500">Kepala Dinas</span>
                        </div>

                        <div class="flex flex-col items-center text-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold mb-2 transition-all {{ $currentStepNum >= 4 ? 'bg-emerald-600 dark:bg-emerald-500 text-white dark:text-slate-950 shadow-md shadow-emerald-500/30' : 'bg-slate-200 dark:bg-slate-800 text-slate-500' }}">
                                {{ $currentStepNum >= 4 ? '✓' : '4' }}
                            </div>
                            <span class="text-[11px] font-semibold {{ $currentStepNum >= 4 ? 'text-emerald-700 dark:text-emerald-300' : 'text-slate-500' }}">Selesai</span>
                            <span class="text-[10px] text-slate-500">SK &amp; Kartu KUSUKA</span>
                        </div>
                    </div>

                    <!-- Mobile Vertical Stepper (< sm) -->
                    <div class="sm:hidden space-y-3">
                        <div class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 {{ $currentStepNum === 1 ? 'ring-1 ring-cyan-500/50' : '' }}">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold {{ $currentStepNum > 1 ? 'bg-emerald-600 text-white' : 'bg-cyan-600 text-white animate-pulse' }}">{{ $currentStepNum > 1 ? '✓' : '1' }}</span>
                            <div class="text-xs">
                                <p class="font-bold text-slate-900 dark:text-white">1. Verifikasi Staf</p>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400">Pemeriksaan berkas &amp; kelengkapan SK/KUSUKA oleh Staf Kantor.</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 {{ $currentStepNum === 2 ? 'ring-1 ring-cyan-500/50' : '' }}">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold {{ $currentStepNum > 2 ? 'bg-emerald-600 text-white' : ($currentStepNum === 2 ? 'bg-cyan-600 text-white animate-pulse' : 'bg-slate-200 dark:bg-slate-800 text-slate-500') }}">{{ $currentStepNum > 2 ? '✓' : '2' }}</span>
                            <div class="text-xs">
                                <p class="font-bold text-slate-900 dark:text-white">2. Persetujuan Kabid</p>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400">Menunggu persetujuan Kepala Bidang.</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 {{ $currentStepNum === 3 ? 'ring-1 ring-cyan-500/50' : '' }}">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold {{ $currentStepNum > 3 ? 'bg-emerald-600 text-white' : ($currentStepNum === 3 ? 'bg-cyan-600 text-white animate-pulse' : 'bg-slate-200 dark:bg-slate-800 text-slate-500') }}">{{ $currentStepNum > 3 ? '✓' : '3' }}</span>
                            <div class="text-xs">
                                <p class="font-bold text-slate-900 dark:text-white">3. Menunggu TTD Kadis</p>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400">Menunggu persetujuan &amp; pengesahan Kepala Dinas.</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 {{ $currentStepNum >= 4 ? 'ring-1 ring-emerald-500/50' : '' }}">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold {{ $currentStepNum >= 4 ? 'bg-emerald-600 text-white' : 'bg-slate-200 dark:bg-slate-800 text-slate-500' }}">{{ $currentStepNum >= 4 ? '✓' : '4' }}</span>
                            <div class="text-xs">
                                <p class="font-bold text-slate-900 dark:text-white">4. Selesai (SK &amp; Kartu KUSUKA Terbit)</p>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400">Kelompok aktif, SK, Kartu KUSUKA, dan cetak formulir tersedia.</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Status Explanations -->
                @if(!$isCompleted && !$isRejected)
                    <div class="flex gap-3.5 items-start text-cyan-900 dark:text-cyan-200 bg-cyan-50 dark:bg-cyan-500/10 p-4 sm:p-5 rounded-2xl border border-cyan-200 dark:border-cyan-500/20">
                        <svg class="w-5 h-5 shrink-0 mt-0.5 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <div class="text-xs sm:text-sm">
                            <p class="font-bold text-slate-900 dark:text-white mb-1">Status: {{ $hasil['status'] }}</p>
                            <p class="text-slate-700 dark:text-slate-300 leading-relaxed">
                                Berkas pendaftaran Anda sedang diproses oleh petugas Dinas Ketahanan Pangan, Perikanan, dan Pertanian Kota Bontang. Nomor Kartu KUSUKA, Tanggal Pengesahan, dan cetak formulir akan muncul setelah diverifikasi dan disetujui oleh Kepala Dinas.
                            </p>
                        </div>
                    </div>
                @elseif($isRejected)
                    <div class="flex gap-3.5 items-start text-red-800 dark:text-red-200 bg-red-50 dark:bg-red-500/10 p-4 sm:p-5 rounded-2xl border border-red-200 dark:border-red-500/20">
                        <svg class="w-5 h-5 shrink-0 mt-0.5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <div class="text-xs sm:text-sm">
                            <p class="font-bold text-red-800 dark:text-red-300 mb-1">Permohonan Belum Dapat Disetujui</p>
                            <p class="text-red-700 dark:text-red-400/90 leading-relaxed">
                                {{ $hasil['catatan_penolakan'] ?? 'Berkas persyaratan dinyatakan tidak valid atau kurang lengkap. Silakan ajukan pendaftaran ulang dengan melampirkan berkas yang sesuai.' }}
                            </p>
                        </div>
                    </div>
                @elseif($isCompleted)
                    <div class="flex gap-3.5 items-start text-emerald-900 dark:text-emerald-200 bg-emerald-50 dark:bg-emerald-500/10 p-4 sm:p-5 rounded-2xl border border-emerald-200 dark:border-emerald-500/20">
                        <svg class="w-5 h-5 shrink-0 mt-0.5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <div class="text-xs sm:text-sm w-full">
                            <p class="font-bold text-emerald-800 dark:text-emerald-300 mb-1">Selamat! Kelompok Anda Telah Resmi Terdaftar</p>
                            <p class="text-slate-700 dark:text-slate-300 leading-relaxed">
                                SK Registrasi Pokdakan telah disahkan oleh Kepala Dinas Ketahanan Pangan, Perikanan, dan Pertanian Kota Bontang. Berikut hasil akhir dokumen pendaftaran Anda:
                            </p>

                            <div class="mt-4 flex flex-wrap gap-2.5">
                                @if($isApprovedByKadis && !empty($hasil['berkas_sk_final']))
                                    <a href="{{ asset('storage/' . $hasil['berkas_sk_final']) }}" target="_blank"
                                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 dark:bg-emerald-500 dark:hover:bg-emerald-400 text-white dark:text-slate-950 font-bold text-xs shadow-md transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                        Unduh File SK Resmi
                                    </a>
                                @endif

                                @if($isApprovedByKadis && !empty($hasil['berkas_kartu_kusuka']))
                                    <a href="{{ asset('storage/' . $hasil['berkas_kartu_kusuka']) }}" target="_blank"
                                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-cyan-600 hover:bg-cyan-500 dark:bg-cyan-400 dark:hover:bg-cyan-300 text-white dark:text-slate-950 font-bold text-xs shadow-md transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                                        Unduh Kartu KUSUKA
                                    </a>
                                @endif

                                @if(!empty($hasil['kelompok_id']) && $isApprovedByKadis)
                                    <a href="{{ route('pokdakan.formulir', $hasil['kelompok_id']) }}" target="_blank"
                                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-900 dark:bg-slate-800 hover:bg-slate-800 dark:hover:bg-slate-700 text-white border border-slate-700 font-bold text-xs shadow-md transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                        Cetak Formulir Pendaftaran
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($isApprovedByKadis)
                        <!-- Kartu KUSUKA Hasil Akhir (Hanya tampil setelah diverifikasi Kepala Dinas) -->
                        <div class="bg-gradient-to-br from-cyan-50 via-white to-blue-50 dark:from-cyan-950/60 dark:via-slate-950 dark:to-blue-950/50 rounded-2xl p-5 sm:p-6 border border-cyan-300 dark:border-cyan-500/30 shadow-md dark:shadow-lg">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="space-y-1">
                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-cyan-700 dark:text-cyan-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                                        Kartu KUSUKA (Hasil Akhir Pendaftaran)
                                    </span>
                                    <h4 class="text-slate-900 dark:text-white font-extrabold text-base sm:text-lg font-mono">
                                        {{ $hasil['nomor_kartu_kusuka'] ?: 'Belum diterbitkan' }}
                                    </h4>
                                    <p class="text-xs text-slate-600 dark:text-slate-400">
                                        Kartu Pelaku Usaha Kelautan dan Perikanan — {{ $hasil['nama_kelompok'] }}
                                    </p>
                                </div>
                                @if(!empty($hasil['berkas_kartu_kusuka']))
                                    <a href="{{ asset('storage/' . $hasil['berkas_kartu_kusuka']) }}" target="_blank"
                                       class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-cyan-600 hover:bg-cyan-500 dark:bg-cyan-400 dark:hover:bg-cyan-300 text-white dark:text-slate-950 font-extrabold text-xs shadow-md transition-all shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                        Lihat / Unduh Kartu KUSUKA
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Informasi Akun Portal Mandiri -->
                    <div class="bg-slate-50 dark:bg-slate-950/80 rounded-2xl p-5 sm:p-6 border border-slate-200 dark:border-slate-800">
                        <h4 class="text-slate-900 dark:text-white font-bold text-sm sm:text-base mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                            Akses Portal Ketua Kelompok
                        </h4>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mb-4 leading-relaxed">
                            Ketua kelompok dapat login ke portal sistem untuk melihat data kelompok dan riwayat pendaftaran:
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                            <div class="bg-white dark:bg-slate-900 p-3.5 rounded-xl border border-slate-200 dark:border-slate-800">
                                <span class="block text-[11px] font-medium text-slate-500 dark:text-slate-400 mb-1">Email Login</span>
                                <code class="text-cyan-700 dark:text-cyan-300 font-mono text-xs sm:text-sm break-all font-bold">{{ $hasil['email'] }}</code>
                            </div>
                            <div class="bg-white dark:bg-slate-900 p-3.5 rounded-xl border border-slate-200 dark:border-slate-800">
                                <span class="block text-[11px] font-medium text-slate-500 dark:text-slate-400 mb-1">Password Default</span>
                                <code class="text-cyan-700 dark:text-cyan-300 font-mono text-xs sm:text-sm break-all font-bold">{{ $hasil['nik'] }}</code>
                            </div>
                        </div>

                        <div class="mt-5 text-center sm:text-left">
                            <a href="/admin" target="_blank"
                               class="inline-flex items-center gap-2 px-6 py-2.5 bg-slate-900 hover:bg-slate-800 dark:bg-slate-800 dark:hover:bg-slate-700 text-white rounded-xl transition-all border border-slate-800 dark:border-slate-700 text-xs sm:text-sm font-semibold shadow-sm">
                                Buka Halaman Login Portal &rarr;
                            </a>
                        </div>
                    </div>
                @endif

            </div>
        @endif

        <div class="text-center mt-10">
            <a href="/register" wire:navigate class="text-slate-600 dark:text-slate-400 hover:text-cyan-600 dark:hover:text-cyan-400 text-xs sm:text-sm font-semibold transition-colors inline-flex items-center gap-1.5">
                &larr; Kembali ke Formulir Pendaftaran
            </a>
        </div>
    </div>
</div>
