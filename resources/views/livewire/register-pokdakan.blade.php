<div class="min-h-screen py-8 sm:py-12 px-3 sm:px-6 lg:px-8 font-sans selection:bg-cyan-500 selection:text-white"
     x-data="{ step: @entangle('currentStep') }">

    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-8 sm:mb-12">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-cyan-500/10 border border-cyan-500/30 text-xs font-semibold text-cyan-700 dark:text-cyan-400 mb-4 backdrop-blur-sm">
                <span class="w-2 h-2 rounded-full bg-cyan-500 dark:bg-cyan-400 animate-pulse"></span>
                <span>Dinas Ketahanan Pangan, Perikanan, dan Pertanian Kota Bontang</span>
            </div>
            <h1 class="text-2xl sm:text-4xl md:text-5xl font-black text-slate-900 dark:text-transparent dark:bg-clip-text dark:bg-gradient-to-r dark:from-white dark:via-slate-100 dark:to-slate-400 tracking-tight mb-3">
                Formulir Pendaftaran Pokdakan
            </h1>
            <p class="text-slate-600 dark:text-slate-400 text-xs sm:text-base font-normal max-w-2xl mx-auto leading-relaxed px-2">
                Daftarkan Kelompok Pembudidaya Ikan Anda. Lengkapi identitas kelompok, minimal {{ $minPersonil }} personil pengurus sesuai jabatan, daftar luasan kolam budidaya air tawar, dan dokumen legalitas.
            </p>
        </div>

        <!-- Progress Indicators -->
        <div class="mb-8 sm:mb-12">
            <!-- Mobile Step Indicator (< sm) -->
            <div class="sm:hidden bg-white dark:bg-slate-900/70 border border-slate-200 dark:border-slate-800 rounded-2xl p-4 backdrop-blur-md shadow-sm">
                <div class="flex justify-between items-center text-xs mb-2.5">
                    <span class="text-slate-500 dark:text-slate-400 font-medium">Progres Pendaftaran</span>
                    <span class="text-cyan-700 dark:text-cyan-400 font-bold" x-text="'Langkah ' + step + ' dari 4'"></span>
                </div>
                <div class="w-full bg-slate-200 dark:bg-slate-800 h-2 rounded-full overflow-hidden">
                    <div class="bg-gradient-to-r from-cyan-500 to-blue-600 dark:from-cyan-400 dark:to-blue-500 h-full rounded-full transition-all duration-500"
                         :style="'width: ' + ((step / 4) * 100) + '%'"></div>
                </div>
                <div class="mt-2.5 text-xs font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-cyan-500 dark:bg-cyan-400"></span>
                    <span x-text="step === 1 ? '1. Informasi Kelompok' : (step === 2 ? '2. Pengurus & Anggota' : (step === 3 ? '3. Luasan Kolam Budidaya' : '4. Dokumen Legalitas'))"></span>
                </div>
            </div>

            <!-- Tablet & Desktop Step Indicator (>= sm) -->
            <div class="hidden sm:block relative">
                <div class="absolute inset-0 flex items-center" aria-hidden="true">
                    <div class="w-full border-t border-slate-300 dark:border-slate-800"></div>
                </div>
                <div class="relative flex justify-between">
                    <div class="flex flex-col items-center">
                        <div class="h-10 w-10 rounded-full flex items-center justify-center border-2 transition-all duration-300 shadow-md"
                             :class="step >= 1 ? 'border-cyan-600 dark:border-cyan-500 bg-cyan-50 dark:bg-cyan-950/80 text-cyan-700 dark:text-cyan-400 ring-4 ring-cyan-500/20' : 'border-slate-300 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-500'">
                            <span class="font-extrabold text-sm">1</span>
                        </div>
                        <span class="mt-2.5 text-xs font-semibold tracking-wide transition-colors duration-300"
                              :class="step >= 1 ? 'text-cyan-700 dark:text-cyan-400' : 'text-slate-500'">Informasi Kelompok</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="h-10 w-10 rounded-full flex items-center justify-center border-2 transition-all duration-300 shadow-md"
                             :class="step >= 2 ? 'border-cyan-600 dark:border-cyan-500 bg-cyan-50 dark:bg-cyan-950/80 text-cyan-700 dark:text-cyan-400 ring-4 ring-cyan-500/20' : 'border-slate-300 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-500'">
                            <span class="font-extrabold text-sm">2</span>
                        </div>
                        <span class="mt-2.5 text-xs font-semibold tracking-wide transition-colors duration-300"
                              :class="step >= 2 ? 'text-cyan-700 dark:text-cyan-400' : 'text-slate-500'">Pengurus &amp; Anggota</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="h-10 w-10 rounded-full flex items-center justify-center border-2 transition-all duration-300 shadow-md"
                             :class="step >= 3 ? 'border-cyan-600 dark:border-cyan-500 bg-cyan-50 dark:bg-cyan-950/80 text-cyan-700 dark:text-cyan-400 ring-4 ring-cyan-500/20' : 'border-slate-300 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-500'">
                            <span class="font-extrabold text-sm">3</span>
                        </div>
                        <span class="mt-2.5 text-xs font-semibold tracking-wide transition-colors duration-300"
                              :class="step >= 3 ? 'text-cyan-700 dark:text-cyan-400' : 'text-slate-500'">Luasan Kolam</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="h-10 w-10 rounded-full flex items-center justify-center border-2 transition-all duration-300 shadow-md"
                             :class="step >= 4 ? 'border-cyan-600 dark:border-cyan-500 bg-cyan-50 dark:bg-cyan-950/80 text-cyan-700 dark:text-cyan-400 ring-4 ring-cyan-500/20' : 'border-slate-300 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-500'">
                            <span class="font-extrabold text-sm">4</span>
                        </div>
                        <span class="mt-2.5 text-xs font-semibold tracking-wide transition-colors duration-300"
                              :class="step >= 4 ? 'text-cyan-700 dark:text-cyan-400' : 'text-slate-500'">Dokumen Legalitas</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Card Container -->
        <div class="bg-white/95 dark:bg-slate-900/60 backdrop-blur-xl border border-slate-200 dark:border-slate-800/80 rounded-2xl sm:rounded-3xl p-5 sm:p-8 md:p-12 shadow-xl dark:shadow-2xl relative overflow-hidden">
            <div class="absolute -top-24 -right-24 w-48 h-48 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <form wire:submit="submit">

                <!-- STEP 1: Data Kelompok -->
                <div x-show="step === 1"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-x-4"
                     x-transition:enter-end="opacity-100 translate-x-0"
                     class="space-y-6"
                     style="display: none;">

                    <div class="border-b border-slate-200 dark:border-slate-800 pb-4 mb-6">
                        <h3 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">Identitas Kelompok</h3>
                        <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">Masukkan informasi dasar kelompok pembudidaya ikan air tawar yang akan didaftarkan.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                        <div class="sm:col-span-2 space-y-1.5">
                            <label class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-300">
                                Nama Kelompok <span class="text-red-500 dark:text-red-400">*</span>
                            </label>
                            <input type="text" wire:model="nama_kelompok"
                                   class="w-full bg-slate-50 dark:bg-slate-950/80 border border-slate-300 dark:border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all"
                                   placeholder="Contoh: Pokdakan Harapan Maju">
                            @error('nama_kelompok') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Bidang Usaha (Select + Lainnya) -->
                        <div class="space-y-2">
                            <label class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-300">
                                Bidang Usaha <span class="text-red-500 dark:text-red-400">*</span>
                            </label>
                            <select wire:model.live="bidang_usaha"
                                    class="w-full bg-slate-50 dark:bg-slate-950/80 border border-slate-300 dark:border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all">
                                <option value="">-- Pilih Bidang Usaha --</option>
                                @foreach($bidangUsahaOptions as $opsiBidang)
                                    <option value="{{ $opsiBidang }}">{{ $opsiBidang }}</option>
                                @endforeach
                            </select>
                            @error('bidang_usaha') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror

                            @if($bidang_usaha === 'Lainnya')
                                <div class="pt-1">
                                    <input type="text" wire:model="bidang_usaha_lainnya"
                                           class="w-full bg-white dark:bg-slate-950 border border-cyan-500/60 rounded-xl px-4 py-2.5 text-sm text-slate-900 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all"
                                           placeholder="Tuliskan bidang usaha lainnya secara manual...">
                                    @error('bidang_usaha_lainnya') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            @endif
                        </div>

                        <!-- Jenis Usaha / Komoditas Air Tawar (Select + Lainnya) -->
                        <div class="space-y-2">
                            <label class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-300">
                                Jenis Usaha / Komoditas (Air Tawar) <span class="text-red-500 dark:text-red-400">*</span>
                            </label>
                            <select wire:model.live="jenis_usaha"
                                    class="w-full bg-slate-50 dark:bg-slate-950/80 border border-slate-300 dark:border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all">
                                <option value="">-- Pilih Jenis Usaha / Komoditas --</option>
                                @foreach($komoditasOptions as $opsiKomoditas)
                                    <option value="{{ $opsiKomoditas }}">{{ $opsiKomoditas }}</option>
                                @endforeach
                            </select>
                            @error('jenis_usaha') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror

                            @if($jenis_usaha === 'Lainnya')
                                <div class="pt-1">
                                    <input type="text" wire:model="jenis_usaha_lainnya"
                                           class="w-full bg-white dark:bg-slate-950 border border-cyan-500/60 rounded-xl px-4 py-2.5 text-sm text-slate-900 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all"
                                           placeholder="Tuliskan jenis usaha / komoditas lainnya secara manual...">
                                    @error('jenis_usaha_lainnya') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            @endif
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-300">Tanggal Didirikan</label>
                            <input type="date" wire:model="tanggal_didirikan"
                                   class="w-full bg-slate-50 dark:bg-slate-950/80 border border-slate-300 dark:border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all">
                            @error('tanggal_didirikan') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-300">Kecamatan</label>
                            <input type="text" wire:model="kecamatan"
                                   class="w-full bg-slate-50 dark:bg-slate-950/80 border border-slate-300 dark:border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all"
                                   placeholder="Contoh: Bontang Selatan">
                            @error('kecamatan') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="sm:col-span-2 space-y-1.5">
                            <label class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-300">Alamat Sekretariat</label>
                            <textarea wire:model="alamat_sekretariat" rows="2"
                                      class="w-full bg-slate-50 dark:bg-slate-950/80 border border-slate-300 dark:border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all"
                                      placeholder="Jl. Pelabuhan No. 12..."></textarea>
                            @error('alamat_sekretariat') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-300">
                                RT <span class="text-red-500 dark:text-red-400">*</span>
                            </label>
                            <input type="text" wire:model="rt_kelompok"
                                   class="w-full bg-slate-50 dark:bg-slate-950/80 border border-slate-300 dark:border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all"
                                   placeholder="01">
                            @error('rt_kelompok') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-300">
                                Kelurahan <span class="text-red-500 dark:text-red-400">*</span>
                            </label>
                            <input type="text" wire:model="kelurahan_kelompok"
                                   class="w-full bg-slate-50 dark:bg-slate-950/80 border border-slate-300 dark:border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all"
                                   placeholder="Contoh: Tanjung Laut Indah">
                            @error('kelurahan_kelompok') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <!-- STEP 2: Data Pengurus & Anggota Kelompok (Minimal 4 Personil + No. BPJS) -->
                <div x-show="step === 2"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-x-4"
                     x-transition:enter-end="opacity-100 translate-x-0"
                     class="space-y-6"
                     style="display: none;">

                    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3 border-b border-slate-200 dark:border-slate-800 pb-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">Daftar Pengurus &amp; Anggota</h3>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-cyan-100 dark:bg-cyan-500/20 text-cyan-800 dark:text-cyan-300 border border-cyan-300 dark:border-cyan-500/30">
                                    {{ count($anggota) }} Personil (Min. {{ $minPersonil }})
                                </span>
                            </div>
                            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                                Wajib mengisi minimal <span class="text-cyan-700 dark:text-cyan-400 font-semibold">{{ $minPersonil }} personil</span> (termasuk minimal 1 Ketua). Pembeda peran ditentukan dari pilihan <span class="text-cyan-700 dark:text-cyan-400 font-semibold">Jabatan</span>.
                            </p>
                        </div>

                        <button type="button" wire:click="addAnggota"
                                class="w-full sm:w-auto px-4 py-2.5 bg-cyan-50 dark:bg-cyan-500/10 hover:bg-cyan-100 dark:hover:bg-cyan-500/20 text-cyan-700 dark:text-cyan-400 hover:text-cyan-800 dark:hover:text-cyan-300 text-xs sm:text-sm font-bold rounded-xl border border-cyan-300 dark:border-cyan-500/30 transition-all flex items-center justify-center gap-2 shadow-sm shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                            Tambah Anggota
                        </button>
                    </div>

                    @error('anggota')
                        <div class="p-3.5 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/30 rounded-xl text-red-700 dark:text-red-400 text-xs flex items-center gap-2.5">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror

                    <div class="space-y-5">
                        @foreach($anggota as $index => $agt)
                        @php
                            $isKetua = in_array($agt['profesi_id'] ?? null, $ketuaProfesiIds);
                        @endphp
                        <div wire:key="anggota-{{ $index }}" class="bg-slate-50 dark:bg-slate-950/60 border rounded-2xl p-4 sm:p-6 relative group transition-all duration-300 {{ $isKetua ? 'border-cyan-500/70 shadow-md dark:shadow-[0_0_25px_rgba(6,182,212,0.12)] ring-1 ring-cyan-500/30' : 'border-slate-200 dark:border-slate-800 hover:border-slate-300 dark:hover:border-slate-700' }}">

                            <!-- Personil Card Top Bar -->
                            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-200 dark:border-slate-800/80">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-xs font-bold flex items-center justify-center">
                                        {{ $index + 1 }}
                                    </span>
                                    <span class="text-xs sm:text-sm font-semibold text-slate-900 dark:text-slate-200 truncate max-w-[150px] sm:max-w-none">
                                        {{ !empty($agt['nama']) ? $agt['nama'] : 'Personil #' . ($index + 1) }}
                                    </span>
                                    @if($isKetua)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] sm:text-xs font-bold bg-cyan-100 dark:bg-cyan-500/20 text-cyan-800 dark:text-cyan-300 border border-cyan-300 dark:border-cyan-500/40">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                            Ketua (Penanggung Jawab)
                                        </span>
                                    @endif
                                </div>

                                @if(count($anggota) > $minPersonil)
                                <button type="button" wire:click="removeAnggota({{ $index }})"
                                        class="text-slate-400 hover:text-red-500 dark:text-slate-500 dark:hover:text-red-400 p-1.5 rounded-lg hover:bg-slate-200 dark:hover:bg-slate-900 transition-colors"
                                        title="Hapus Personil">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                                @endif
                            </div>

                            <!-- Personil Inputs -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                                <div class="space-y-1">
                                    <label class="block text-xs font-medium text-slate-700 dark:text-slate-300">
                                        NIK (16 Digit) <span class="text-red-500 dark:text-red-400">*</span>
                                    </label>
                                    <input type="text" wire:model="anggota.{{ $index }}.nik" maxlength="16"
                                           class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 rounded-xl px-3 py-2 text-xs sm:text-sm text-slate-900 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-cyan-500"
                                           placeholder="16 Digit NIK">
                                    @error('anggota.'.$index.'.nik') <span class="text-red-500 dark:text-red-400 text-[11px] block">{{ $message }}</span> @enderror
                                </div>

                                <div class="space-y-1">
                                    <label class="block text-xs font-medium text-slate-700 dark:text-slate-300">
                                        Nama Lengkap <span class="text-red-500 dark:text-red-400">*</span>
                                    </label>
                                    <input type="text" wire:model="anggota.{{ $index }}.nama"
                                           class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 rounded-xl px-3 py-2 text-xs sm:text-sm text-slate-900 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-cyan-500"
                                           placeholder="Sesuai KTP">
                                    @error('anggota.'.$index.'.nama') <span class="text-red-500 dark:text-red-400 text-[11px] block">{{ $message }}</span> @enderror
                                </div>

                                <div class="space-y-1">
                                    <label class="block text-xs font-medium text-slate-700 dark:text-slate-300">
                                        Jabatan <span class="text-red-500 dark:text-red-400">*</span>
                                    </label>
                                    <select wire:model.live="anggota.{{ $index }}.profesi_id"
                                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 rounded-xl px-3 py-2 text-xs sm:text-sm text-slate-900 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-cyan-500">
                                        <option value="">-- Pilih Jabatan --</option>
                                        @foreach($daftarJabatan as $jabatan)
                                            <option value="{{ $jabatan->id }}">{{ $jabatan->nama_profesi }}</option>
                                        @endforeach
                                    </select>
                                    @error('anggota.'.$index.'.profesi_id') <span class="text-red-500 dark:text-red-400 text-[11px] block">{{ $message }}</span> @enderror
                                </div>

                                <div class="space-y-1">
                                    <label class="block text-xs font-medium text-slate-700 dark:text-slate-300">
                                        No. WhatsApp / HP <span class="text-red-500 dark:text-red-400">*</span>
                                    </label>
                                    <input type="text" wire:model="anggota.{{ $index }}.no_hp"
                                           class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 rounded-xl px-3 py-2 text-xs sm:text-sm text-slate-900 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-cyan-500"
                                           placeholder="08123456789">
                                    @error('anggota.'.$index.'.no_hp') <span class="text-red-500 dark:text-red-400 text-[11px] block">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Baris KK, No. BPJS, Alamat, RT, Kelurahan -->
                            <div class="mt-4 pt-3.5 border-t border-slate-200 dark:border-slate-800/60 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 sm:gap-4">
                                <div class="sm:col-span-1 lg:col-span-2 space-y-1">
                                    <label class="block text-xs font-medium text-slate-600 dark:text-slate-400">
                                        No. Kartu Keluarga (KK) <span class="text-red-500 dark:text-red-400">*</span>
                                    </label>
                                    <input type="text" wire:model="anggota.{{ $index }}.no_kk" maxlength="16"
                                           class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-900 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-cyan-500"
                                           placeholder="16 Digit No. KK">
                                    @error('anggota.'.$index.'.no_kk') <span class="text-red-500 dark:text-red-400 text-[11px] block">{{ $message }}</span> @enderror
                                </div>

                                <div class="sm:col-span-1 lg:col-span-2 space-y-1">
                                    <label class="block text-xs font-medium text-slate-600 dark:text-slate-400">No. BPJS Ketenagakerjaan</label>
                                    <input type="text" wire:model="anggota.{{ $index }}.no_bpjs_ketenagakerjaan"
                                           class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-900 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-cyan-500"
                                           placeholder="Nomor BPJS (Bila Ada)">
                                    @error('anggota.'.$index.'.no_bpjs_ketenagakerjaan') <span class="text-red-500 dark:text-red-400 text-[11px] block">{{ $message }}</span> @enderror
                                </div>

                                <div class="sm:col-span-2 lg:col-span-2 space-y-1">
                                    <label class="block text-xs font-medium text-slate-600 dark:text-slate-400">
                                        Alamat Domisili {!! $isKetua ? '<span class="text-red-500 dark:text-red-400">*</span>' : '<span class="text-slate-400 dark:text-slate-600">(Opsional)</span>' !!}
                                    </label>
                                    <input type="text" wire:model="anggota.{{ $index }}.alamat_jalan"
                                           class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-900 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-cyan-500"
                                           placeholder="Jl. Contoh No. 123">
                                    @error('anggota.'.$index.'.alamat_jalan') <span class="text-red-500 dark:text-red-400 text-[11px] block">{{ $message }}</span> @enderror
                                </div>

                                <div class="sm:col-span-1 lg:col-span-2 space-y-1">
                                    <label class="block text-xs font-medium text-slate-600 dark:text-slate-400">
                                        RT <span class="text-red-500 dark:text-red-400">*</span>
                                    </label>
                                    <input type="text" wire:model="anggota.{{ $index }}.rt"
                                           class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-900 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-cyan-500"
                                           placeholder="01">
                                    @error('anggota.'.$index.'.rt') <span class="text-red-500 dark:text-red-400 text-[11px] block">{{ $message }}</span> @enderror
                                </div>

                                <div class="sm:col-span-1 lg:col-span-4 space-y-1">
                                    <label class="block text-xs font-medium text-slate-600 dark:text-slate-400">
                                        Kelurahan <span class="text-red-500 dark:text-red-400">*</span>
                                    </label>
                                    <input type="text" wire:model="anggota.{{ $index }}.kelurahan"
                                           class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-900 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-cyan-500"
                                           placeholder="Kelurahan">
                                    @error('anggota.'.$index.'.kelurahan') <span class="text-red-500 dark:text-red-400 text-[11px] block">{{ $message }}</span> @enderror
                                </div>
                            </div>

                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- STEP 3: Daftar Luasan Kolam Budidaya (Layout 2 Kolom x 2 Baris + Select Komoditas Air Tawar) -->
                <div x-show="step === 3"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-x-4"
                     x-transition:enter-end="opacity-100 translate-x-0"
                     class="space-y-6"
                     style="display: none;">

                    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3 border-b border-slate-200 dark:border-slate-800 pb-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">Daftar Luasan Kolam Budidaya</h3>
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-cyan-100 dark:bg-cyan-500/20 text-cyan-800 dark:text-cyan-300 border border-cyan-300 dark:border-cyan-500/30">
                                    {{ count($kolam) }} Kolam
                                </span>
                            </div>
                            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                                Masukkan rincian kolam budidaya air tawar yang dikelola kelompok beserta luasan, komoditas, dan rata-rata produksi per bulan.
                            </p>
                        </div>

                        <button type="button" wire:click="addKolam"
                                class="w-full sm:w-auto px-4 py-2.5 bg-cyan-50 dark:bg-cyan-500/10 hover:bg-cyan-100 dark:hover:bg-cyan-500/20 text-cyan-700 dark:text-cyan-400 hover:text-cyan-800 dark:hover:text-cyan-300 text-xs sm:text-sm font-bold rounded-xl border border-cyan-300 dark:border-cyan-500/30 transition-all flex items-center justify-center gap-2 shadow-sm shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                            Tambah Kolam
                        </button>
                    </div>

                    @php
                        $totalLuas = collect($kolam)->sum(fn ($item) => is_numeric($item['luas_kolam'] ?? null) ? (float) $item['luas_kolam'] : 0);
                        $totalProduksi = collect($kolam)->sum(fn ($item) => is_numeric($item['rata_rata_produksi_per_bulan'] ?? null) ? (float) $item['rata_rata_produksi_per_bulan'] : 0);
                    @endphp
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="bg-slate-50 dark:bg-slate-950/70 border border-slate-200 dark:border-slate-800 rounded-xl px-4 py-3 flex items-center justify-between">
                            <span class="text-xs text-slate-500 dark:text-slate-400">Total Luas Kolam</span>
                            <span class="text-sm font-bold text-cyan-700 dark:text-cyan-300">{{ number_format($totalLuas, 2, ',', '.') }} m&sup2;</span>
                        </div>
                        <div class="bg-slate-50 dark:bg-slate-950/70 border border-slate-200 dark:border-slate-800 rounded-xl px-4 py-3 flex items-center justify-between">
                            <span class="text-xs text-slate-500 dark:text-slate-400">Total Rata-rata Produksi / Bulan</span>
                            <span class="text-sm font-bold text-emerald-700 dark:text-emerald-300">{{ number_format($totalProduksi, 2, ',', '.') }} kg</span>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @foreach($kolam as $index => $klm)
                        <div wire:key="kolam-{{ $index }}" class="bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 hover:border-slate-300 dark:hover:border-slate-700 rounded-2xl p-5 sm:p-6 transition-all">
                            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-200 dark:border-slate-800/80">
                                <div class="flex items-center gap-2">
                                    <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-cyan-700 dark:text-cyan-300 text-xs font-bold flex items-center justify-center">
                                        {{ $index + 1 }}
                                    </span>
                                    <span class="text-xs sm:text-sm font-semibold text-slate-900 dark:text-slate-200">
                                        {{ !empty($klm['nama_kolam']) ? $klm['nama_kolam'] : 'Kolam Budidaya #' . ($index + 1) }}
                                    </span>
                                </div>

                                @if(count($kolam) > 1)
                                <button type="button" wire:click="removeKolam({{ $index }})"
                                        class="text-slate-400 hover:text-red-500 dark:text-slate-500 dark:hover:text-red-400 p-1.5 rounded-lg hover:bg-slate-200 dark:hover:bg-slate-900 transition-colors"
                                        title="Hapus Kolam">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                                @endif
                            </div>

                            <!-- 2 Kolom x 2 Baris -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                                <!-- Row 1, Col 1 -->
                                <div class="space-y-1.5">
                                    <label class="block text-xs sm:text-sm font-medium text-slate-700 dark:text-slate-300">
                                        Nama Kolam <span class="text-red-500 dark:text-red-400">*</span>
                                    </label>
                                    <input type="text" wire:model.live="kolam.{{ $index }}.nama_kolam"
                                           class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 rounded-xl px-4 py-2.5 text-sm text-slate-900 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500"
                                           placeholder="Contoh: Kolam Bioflok 1">
                                    @error('kolam.'.$index.'.nama_kolam') <span class="text-red-500 dark:text-red-400 text-xs block">{{ $message }}</span> @enderror
                                </div>

                                <!-- Row 1, Col 2 -->
                                <div class="space-y-1.5">
                                    <label class="block text-xs sm:text-sm font-medium text-slate-700 dark:text-slate-300">
                                        Luas Kolam (m&sup2;) <span class="text-red-500 dark:text-red-400">*</span>
                                    </label>
                                    <input type="number" step="0.01" min="0" wire:model.live="kolam.{{ $index }}.luas_kolam"
                                           class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 rounded-xl px-4 py-2.5 text-sm text-slate-900 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500"
                                           placeholder="Contoh: 120">
                                    @error('kolam.'.$index.'.luas_kolam') <span class="text-red-500 dark:text-red-400 text-xs block">{{ $message }}</span> @enderror
                                </div>

                                <!-- Row 2, Col 1: Select Komoditas Air Tawar + Lainnya -->
                                <div class="space-y-2">
                                    <label class="block text-xs sm:text-sm font-medium text-slate-700 dark:text-slate-300">
                                        Komoditas Budidaya <span class="text-red-500 dark:text-red-400">*</span>
                                    </label>
                                    <select wire:model.live="kolam.{{ $index }}.komoditas_budidaya"
                                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 rounded-xl px-4 py-2.5 text-sm text-slate-900 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-cyan-500">
                                        <option value="">-- Pilih Komoditas Budidaya --</option>
                                        @foreach($komoditasOptions as $opsiKomoditas)
                                            <option value="{{ $opsiKomoditas }}">{{ $opsiKomoditas }}</option>
                                        @endforeach
                                    </select>
                                    @error('kolam.'.$index.'.komoditas_budidaya') <span class="text-red-500 dark:text-red-400 text-xs block">{{ $message }}</span> @enderror

                                    @if(($klm['komoditas_budidaya'] ?? '') === 'Lainnya')
                                        <div class="pt-1">
                                            <input type="text" wire:model="kolam.{{ $index }}.komoditas_budidaya_lainnya"
                                                   class="w-full bg-white dark:bg-slate-950 border border-cyan-500/60 rounded-xl px-4 py-2 text-sm text-slate-900 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500"
                                                   placeholder="Tuliskan komoditas budidaya lainnya secara manual...">
                                            @error('kolam.'.$index.'.komoditas_budidaya_lainnya') <span class="text-red-500 dark:text-red-400 text-xs block mt-1">{{ $message }}</span> @enderror
                                        </div>
                                    @endif
                                </div>

                                <!-- Row 2, Col 2 -->
                                <div class="space-y-1.5">
                                    <label class="block text-xs sm:text-sm font-medium text-slate-700 dark:text-slate-300">
                                        Rata-rata Produksi / Bulan (kg) <span class="text-red-500 dark:text-red-400">*</span>
                                    </label>
                                    <input type="number" step="0.01" min="0" wire:model.live="kolam.{{ $index }}.rata_rata_produksi_per_bulan"
                                           class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 rounded-xl px-4 py-2.5 text-sm text-slate-900 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500"
                                           placeholder="Contoh: 250">
                                    @error('kolam.'.$index.'.rata_rata_produksi_per_bulan') <span class="text-red-500 dark:text-red-400 text-xs block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- STEP 4: Dokumen Legalitas -->
                <div x-show="step === 4"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-x-4"
                     x-transition:enter-end="opacity-100 translate-x-0"
                     class="space-y-6"
                     style="display: none;">

                    <div class="border-b border-slate-200 dark:border-slate-800 pb-4 mb-6">
                        <h3 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">Unggah Dokumen Legalitas</h3>
                        <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">Semua dokumen legalitas di bawah ini <strong>wajib diunggah</strong> dalam format PDF atau Gambar (JPG/PNG, Maks. 2MB).</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">

                        <!-- File Upload 1: Berita Acara -->
                        <div class="space-y-2">
                            <label class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-300">
                                Berita Acara Pembentukan Kelompok <span class="text-red-500 dark:text-red-400">*</span>
                            </label>
                            <div class="relative group">
                                <input type="file" wire:model="berkas_berita_acara"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                       accept=".pdf,.jpg,.jpeg,.png">
                                <div class="border-2 border-dashed border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950/70 rounded-2xl p-5 sm:p-6 flex flex-col items-center justify-center group-hover:border-cyan-500 group-hover:bg-white dark:group-hover:bg-slate-950 transition-all text-center">
                                    <svg class="w-8 h-8 text-slate-400 dark:text-slate-500 group-hover:text-cyan-600 dark:group-hover:text-cyan-400 mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                    <span class="text-xs sm:text-sm font-medium text-slate-700 dark:text-slate-300">Klik / Ketuk untuk Memilih File</span>
                                    <span class="text-[11px] text-slate-500 mt-0.5">PDF, PNG, JPG (Maks 2MB)</span>
                                </div>
                            </div>
                            <div wire:loading wire:target="berkas_berita_acara" class="text-cyan-600 dark:text-cyan-400 text-xs mt-1.5 flex items-center gap-2">
                                <svg class="animate-spin h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                Mengunggah...
                            </div>
                            @if ($berkas_berita_acara)
                                <div class="text-emerald-600 dark:text-emerald-400 text-xs mt-1.5 flex items-center gap-1.5 truncate">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="truncate">{{ $berkas_berita_acara->getClientOriginalName() }}</span>
                                </div>
                            @endif
                            @error('berkas_berita_acara') <span class="text-red-500 dark:text-red-400 text-xs block mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- File Upload 2: SK Kelurahan -->
                        <div class="space-y-2">
                            <label class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-300">
                                Surat Keputusan (SK) Kelurahan <span class="text-red-500 dark:text-red-400">*</span>
                            </label>
                            <div class="relative group">
                                <input type="file" wire:model="berkas_sk_kelurahan"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                       accept=".pdf,.jpg,.jpeg,.png">
                                <div class="border-2 border-dashed border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950/70 rounded-2xl p-5 sm:p-6 flex flex-col items-center justify-center group-hover:border-cyan-500 group-hover:bg-white dark:group-hover:bg-slate-950 transition-all text-center">
                                    <svg class="w-8 h-8 text-slate-400 dark:text-slate-500 group-hover:text-cyan-600 dark:group-hover:text-cyan-400 mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                    <span class="text-xs sm:text-sm font-medium text-slate-700 dark:text-slate-300">Klik / Ketuk untuk Memilih File</span>
                                    <span class="text-[11px] text-slate-500 mt-0.5">PDF, PNG, JPG (Maks 2MB)</span>
                                </div>
                            </div>
                            <div wire:loading wire:target="berkas_sk_kelurahan" class="text-cyan-600 dark:text-cyan-400 text-xs mt-1.5 flex items-center gap-2">
                                <svg class="animate-spin h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                Mengunggah...
                            </div>
                            @if ($berkas_sk_kelurahan)
                                <div class="text-emerald-600 dark:text-emerald-400 text-xs mt-1.5 flex items-center gap-1.5 truncate">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="truncate">{{ $berkas_sk_kelurahan->getClientOriginalName() }}</span>
                                </div>
                            @endif
                            @error('berkas_sk_kelurahan') <span class="text-red-500 dark:text-red-400 text-xs block mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- File Upload 3: Keterangan Usaha -->
                        <div class="space-y-2">
                            <label class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-300">
                                Surat Keterangan Usaha <span class="text-red-500 dark:text-red-400">*</span>
                            </label>
                            <div class="relative group">
                                <input type="file" wire:model="berkas_keterangan_usaha"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                       accept=".pdf,.jpg,.jpeg,.png">
                                <div class="border-2 border-dashed border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950/70 rounded-2xl p-5 sm:p-6 flex flex-col items-center justify-center group-hover:border-cyan-500 group-hover:bg-white dark:group-hover:bg-slate-950 transition-all text-center">
                                    <svg class="w-8 h-8 text-slate-400 dark:text-slate-500 group-hover:text-cyan-600 dark:group-hover:text-cyan-400 mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                    <span class="text-xs sm:text-sm font-medium text-slate-700 dark:text-slate-300">Klik / Ketuk untuk Memilih File</span>
                                    <span class="text-[11px] text-slate-500 mt-0.5">PDF, PNG, JPG (Maks 2MB)</span>
                                </div>
                            </div>
                            <div wire:loading wire:target="berkas_keterangan_usaha" class="text-cyan-600 dark:text-cyan-400 text-xs mt-1.5 flex items-center gap-2">
                                <svg class="animate-spin h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                Mengunggah...
                            </div>
                            @if ($berkas_keterangan_usaha)
                                <div class="text-emerald-600 dark:text-emerald-400 text-xs mt-1.5 flex items-center gap-1.5 truncate">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="truncate">{{ $berkas_keterangan_usaha->getClientOriginalName() }}</span>
                                </div>
                            @endif
                            @error('berkas_keterangan_usaha') <span class="text-red-500 dark:text-red-400 text-xs block mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- File Upload 4: Profil Dokumentasi -->
                        <div class="space-y-2">
                            <label class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-300">
                                Profil &amp; Dokumentasi Sarana <span class="text-red-500 dark:text-red-400">*</span>
                            </label>
                            <div class="relative group">
                                <input type="file" wire:model="berkas_profil_dokumentasi"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                       accept=".pdf,.jpg,.jpeg,.png">
                                <div class="border-2 border-dashed border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950/70 rounded-2xl p-5 sm:p-6 flex flex-col items-center justify-center group-hover:border-cyan-500 group-hover:bg-white dark:group-hover:bg-slate-950 transition-all text-center">
                                    <svg class="w-8 h-8 text-slate-400 dark:text-slate-500 group-hover:text-cyan-600 dark:group-hover:text-cyan-400 mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                    <span class="text-xs sm:text-sm font-medium text-slate-700 dark:text-slate-300">Klik / Ketuk untuk Memilih File</span>
                                    <span class="text-[11px] text-slate-500 mt-0.5">PDF, PNG, JPG (Maks 2MB)</span>
                                </div>
                            </div>
                            <div wire:loading wire:target="berkas_profil_dokumentasi" class="text-cyan-600 dark:text-cyan-400 text-xs mt-1.5 flex items-center gap-2">
                                <svg class="animate-spin h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                Mengunggah...
                            </div>
                            @if ($berkas_profil_dokumentasi)
                                <div class="text-emerald-600 dark:text-emerald-400 text-xs mt-1.5 flex items-center gap-1.5 truncate">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="truncate">{{ $berkas_profil_dokumentasi->getClientOriginalName() }}</span>
                                </div>
                            @endif
                            @error('berkas_profil_dokumentasi') <span class="text-red-500 dark:text-red-400 text-xs block mt-1">{{ $message }}</span> @enderror
                        </div>

                    </div>
                </div>

                <!-- Responsive Navigation Action Buttons -->
                <div class="mt-8 sm:mt-10 pt-6 border-t border-slate-200 dark:border-slate-800 flex flex-col-reverse sm:flex-row justify-between items-center gap-3">
                    <div class="w-full sm:w-auto">
                        <button type="button" wire:click="previousStep" x-show="step > 1"
                                class="w-full sm:w-auto px-6 py-3 rounded-xl font-semibold text-sm text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white bg-slate-100 dark:bg-slate-900 sm:bg-transparent hover:bg-slate-200 dark:hover:bg-slate-800 transition-colors focus:outline-none focus:ring-2 focus:ring-slate-400 dark:focus:ring-slate-700">
                            &larr; Kembali
                        </button>
                    </div>

                    <div class="w-full sm:w-auto">
                        <button type="button" wire:click="nextStep" x-show="step < 4"
                                class="w-full sm:w-auto px-8 py-3.5 rounded-xl font-extrabold text-sm text-white dark:text-slate-950 bg-cyan-600 hover:bg-cyan-500 dark:bg-cyan-400 dark:hover:bg-cyan-300 shadow-lg shadow-cyan-500/30 transition-all focus:outline-none focus:ring-2 focus:ring-cyan-500">
                            Lanjutkan Langkah &rarr;
                        </button>

                        <button type="submit" x-show="step === 4"
                                class="w-full sm:w-auto px-8 py-3.5 rounded-xl font-extrabold text-sm text-white bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-500 hover:to-cyan-400 shadow-lg shadow-blue-500/30 transition-all focus:outline-none focus:ring-2 focus:ring-cyan-400">
                            Kirim Pendaftaran Pokdakan
                        </button>
                    </div>
                </div>

            </form>
        </div>

        <!-- Footer Link: Cek Status -->
        <div class="mt-8 text-center">
            <p class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm">Sudah pernah mendaftarkan kelompok sebelumnya?</p>
            <a href="/cek-status" wire:navigate class="inline-flex items-center gap-2 mt-2 px-5 py-2.5 bg-white dark:bg-slate-900/80 backdrop-blur border border-slate-300 dark:border-slate-700/80 rounded-xl text-cyan-700 dark:text-cyan-400 hover:text-cyan-800 dark:hover:text-cyan-300 hover:border-cyan-500 shadow-sm transition-all text-xs sm:text-sm font-semibold">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                Lacak Status Pendaftaran di Sini
            </a>
        </div>
    </div>

    <!-- LARGE SUCCESS MODAL SETELAH PENDAFTARAN BERHASIL -->
    @if($showSuccessModal && $submittedSummary)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-slate-950/75 dark:bg-slate-950/85 backdrop-blur-md"
             role="dialog"
             aria-modal="true"
             aria-labelledby="modal-success-title">
            <div class="w-full max-w-3xl bg-white dark:bg-slate-900 border border-cyan-400/50 dark:border-cyan-500/40 rounded-3xl p-6 sm:p-10 shadow-2xl dark:shadow-[0_0_60px_rgba(6,182,212,0.25)] relative overflow-hidden">
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-cyan-500/15 rounded-full blur-3xl pointer-events-none"></div>

                <div class="relative z-10 space-y-6">
                    <!-- Icon & Heading -->
                    <div class="text-center space-y-3">
                        <div class="mx-auto w-20 h-20 rounded-full bg-emerald-100 dark:bg-emerald-500/20 border-2 border-emerald-500/50 dark:border-emerald-400/50 flex items-center justify-center shadow-lg shadow-emerald-500/20">
                            <svg class="w-11 h-11 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <h2 id="modal-success-title" class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">
                            Pendaftaran Pokdakan Berhasil Dikirim!
                        </h2>
                        <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 max-w-xl mx-auto leading-relaxed">
                            Terima kasih. Data pendaftaran kelompok Anda telah tersimpan di sistem <strong class="text-cyan-700 dark:text-cyan-300">Dinas Ketahanan Pangan, Perikanan, dan Pertanian Kota Bontang</strong>.
                        </p>
                    </div>

                    <!-- Ringkasan Pendaftaran -->
                    <div class="bg-slate-50 dark:bg-slate-950/80 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 sm:p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="block text-xs text-slate-500 dark:text-slate-400">Nama Kelompok</span>
                            <span class="font-bold text-slate-900 dark:text-white text-base">{{ $submittedSummary['nama_kelompok'] }}</span>
                        </div>
                        <div>
                            <span class="block text-xs text-slate-500 dark:text-slate-400">Tanggal Pengajuan</span>
                            <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $submittedSummary['tanggal_pengajuan'] }}</span>
                        </div>
                        <div>
                            <span class="block text-xs text-slate-500 dark:text-slate-400">Ketua Kelompok &amp; NIK</span>
                            <span class="font-semibold text-cyan-700 dark:text-cyan-300">{{ $submittedSummary['nama_ketua'] }} ({{ $submittedSummary['nik_ketua'] }})</span>
                        </div>
                        <div>
                            <span class="block text-xs text-slate-500 dark:text-slate-400">Bidang &amp; Komoditas</span>
                            <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $submittedSummary['bidang_usaha'] }} &bull; {{ $submittedSummary['jenis_usaha'] }}</span>
                        </div>
                        <div>
                            <span class="block text-xs text-slate-500 dark:text-slate-400">Total Personil Terdaftar</span>
                            <span class="font-bold text-emerald-600 dark:text-emerald-400">{{ $submittedSummary['jumlah_anggota'] }} Orang</span>
                        </div>
                        <div>
                            <span class="block text-xs text-slate-500 dark:text-slate-400">Total Kolam Budidaya</span>
                            <span class="font-bold text-cyan-700 dark:text-cyan-400">{{ $submittedSummary['jumlah_kolam'] }} Kolam</span>
                        </div>
                    </div>

                    <!-- Pemberitahuan Verifikasi Kepala Dinas -->
                    <div class="p-4 sm:p-5 rounded-2xl bg-amber-50 dark:bg-amber-500/10 border border-amber-300 dark:border-amber-500/30 text-amber-900 dark:text-amber-200 flex items-start gap-3.5">
                        <svg class="w-6 h-6 shrink-0 text-amber-600 dark:text-amber-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        <div class="text-xs sm:text-sm leading-relaxed">
                            <p class="font-bold text-amber-800 dark:text-amber-300 mb-1">Cetak Dokumen Formulir Menunggu Verifikasi Kepala Dinas</p>
                            <p class="text-slate-700 dark:text-slate-300">
                                Dokumen output formulir pendaftaran (berisi tanda tangan barcode resmi Kepala Dinas), Nomor Kartu KUSUKA, dan Tanggal Pengesahan <strong>belum tersedia</strong> sebelum pengajuan diverifikasi dan disetujui oleh <strong>Kepala Dinas</strong>. Silakan pantau status pengajuan Anda melalui menu <strong>Cek Status</strong> menggunakan NIK Ketua.
                            </p>
                        </div>
                    </div>

                    <!-- Modal Action Buttons -->
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
                        <a href="{{ url('/cek-status?nik=' . urlencode($submittedSummary['nik_ketua'] ?? '')) }}" wire:navigate
                           class="w-full sm:w-auto px-7 py-3.5 rounded-xl font-extrabold text-sm text-white dark:text-slate-950 bg-cyan-600 hover:bg-cyan-500 dark:bg-cyan-400 dark:hover:bg-cyan-300 shadow-lg shadow-cyan-500/30 transition-all text-center">
                            Lacak Status Pendaftaran &rarr;
                        </a>
                        <button type="button" wire:click="closeSuccessModal"
                                class="w-full sm:w-auto px-7 py-3.5 rounded-xl font-bold text-sm text-slate-700 dark:text-slate-200 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-300 dark:border-slate-700 transition-all">
                            Tutup &amp; Kembali ke Formulir
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
