<div class="min-h-screen bg-slate-950 text-slate-200 py-12 px-4 sm:px-6 lg:px-8 font-sans selection:bg-cyan-500 selection:text-white"
     x-data="{ step: @entangle('currentStep') }">
     
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-600 tracking-tight mb-4">
                Registrasi Pokdakan
            </h1>
            <p class="text-slate-400 text-lg font-light max-w-2xl mx-auto">
                Bentuk kelompok pembudidaya ikan Anda hari ini. Proses mudah, digital, dan terintegrasi dengan DKP3 Kota Bontang.
            </p>
        </div>

        <!-- Progress Indicators -->
        <div class="relative mb-12">
            <div class="absolute inset-0 flex items-center" aria-hidden="true">
                <div class="w-full border-t border-slate-800"></div>
            </div>
            <div class="relative flex justify-between">
                <!-- Step 1 -->
                <div class="flex flex-col items-center">
                    <div class="h-10 w-10 rounded-full flex items-center justify-center border-2 transition-colors duration-500"
                         :class="step >= 1 ? 'border-cyan-500 bg-cyan-900/50 text-cyan-400' : 'border-slate-700 bg-slate-900 text-slate-500'">
                        <span class="font-bold">1</span>
                    </div>
                    <span class="mt-3 text-sm font-medium transition-colors duration-500" :class="step >= 1 ? 'text-cyan-400' : 'text-slate-500'">Kelompok</span>
                </div>
                <!-- Step 2 -->
                <div class="flex flex-col items-center">
                    <div class="h-10 w-10 rounded-full flex items-center justify-center border-2 transition-colors duration-500"
                         :class="step >= 2 ? 'border-cyan-500 bg-cyan-900/50 text-cyan-400' : 'border-slate-700 bg-slate-900 text-slate-500'">
                        <span class="font-bold">2</span>
                    </div>
                    <span class="mt-3 text-sm font-medium transition-colors duration-500" :class="step >= 2 ? 'text-cyan-400' : 'text-slate-500'">Ketua</span>
                </div>
                <!-- Step 3 -->
                <div class="flex flex-col items-center">
                    <div class="h-10 w-10 rounded-full flex items-center justify-center border-2 transition-colors duration-500"
                         :class="step >= 3 ? 'border-cyan-500 bg-cyan-900/50 text-cyan-400' : 'border-slate-700 bg-slate-900 text-slate-500'">
                        <span class="font-bold">3</span>
                    </div>
                    <span class="mt-3 text-sm font-medium transition-colors duration-500" :class="step >= 3 ? 'text-cyan-400' : 'text-slate-500'">Anggota</span>
                </div>
                <!-- Step 4 -->
                <div class="flex flex-col items-center">
                    <div class="h-10 w-10 rounded-full flex items-center justify-center border-2 transition-colors duration-500"
                         :class="step >= 4 ? 'border-cyan-500 bg-cyan-900/50 text-cyan-400' : 'border-slate-700 bg-slate-900 text-slate-500'">
                        <span class="font-bold">4</span>
                    </div>
                    <span class="mt-3 text-sm font-medium transition-colors duration-500" :class="step >= 4 ? 'text-cyan-400' : 'text-slate-500'">Legalitas</span>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-slate-900/50 backdrop-blur-xl border border-slate-800 rounded-3xl p-8 md:p-12 shadow-2xl relative overflow-hidden">
            <!-- Glow effect -->
            <div class="absolute -top-24 -right-24 w-48 h-48 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>
            
            <form wire:submit="submit">
                
                <!-- Step 1: Data Kelompok -->
                <div x-show="step === 1" x-transition:enter="transition ease-out duration-500 delay-100" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 -translate-x-8" class="space-y-6" style="display: none;">
                    
                    <h3 class="text-2xl font-bold text-white mb-6">Informasi Kelompok</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="col-span-1 md:col-span-2 space-y-2">
                            <label class="block text-sm font-medium text-slate-300">Nama Kelompok</label>
                            <input type="text" wire:model="nama_kelompok" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all" placeholder="Contoh: Maju Bersama">
                            @error('nama_kelompok') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-slate-300">Bidang Usaha</label>
                            <input type="text" wire:model="bidang_usaha" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all" placeholder="Pembenihan / Pembesaran">
                            @error('bidang_usaha') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-slate-300">Jenis Usaha</label>
                            <input type="text" wire:model="jenis_usaha" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all" placeholder="Ikan Nila / Lele">
                            @error('jenis_usaha') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-slate-300">Tanggal Didirikan</label>
                            <input type="date" wire:model="tanggal_didirikan" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all">
                            @error('tanggal_didirikan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-slate-300">Kecamatan</label>
                            <input type="text" wire:model="kecamatan" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all" placeholder="Kecamatan">
                            @error('kecamatan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-span-1 md:col-span-2 space-y-2">
                            <label class="block text-sm font-medium text-slate-300">Alamat Sekretariat</label>
                            <textarea wire:model="alamat_sekretariat" rows="2" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all" placeholder="Jl. Pelabuhan No. 12..."></textarea>
                            @error('alamat_sekretariat') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-slate-300">RT</label>
                            <input type="text" wire:model="rt_kelompok" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all" placeholder="01">
                            @error('rt_kelompok') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-slate-300">Kelurahan</label>
                            <input type="text" wire:model="kelurahan_kelompok" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all" placeholder="Kelurahan">
                            @error('kelurahan_kelompok') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <!-- Step 2: Data Ketua -->
                <div x-show="step === 2" x-transition:enter="transition ease-out duration-500 delay-100" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 -translate-x-8" class="space-y-6" style="display: none;">
                    
                    <h3 class="text-2xl font-bold text-white mb-6">Profil Ketua Kelompok</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-slate-300">NIK (Nomor Induk Kependudukan)</label>
                            <input type="text" wire:model="nik" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all" placeholder="16 Digit NIK">
                            @error('nik') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-slate-300">No. KK (Kartu Keluarga)</label>
                            <input type="text" wire:model="no_kk" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all" placeholder="16 Digit No KK">
                            @error('no_kk') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-slate-300">Nama Lengkap Ketua</label>
                            <input type="text" wire:model="nama_ketua" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all" placeholder="Sesuai KTP">
                            @error('nama_ketua') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-slate-300">Nomor HP / WhatsApp</label>
                            <input type="text" wire:model="no_hp" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all" placeholder="08123456789">
                            @error('no_hp') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="col-span-1 md:col-span-2 space-y-2">
                            <label class="block text-sm font-medium text-slate-300">Alamat Rumah (Jalan)</label>
                            <textarea wire:model="alamat_jalan" rows="2" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all" placeholder="Jl. Kediaman Ketua..."></textarea>
                            @error('alamat_jalan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-slate-300">RT</label>
                            <input type="text" wire:model="rt_ketua" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all" placeholder="02">
                            @error('rt_ketua') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-slate-300">Kelurahan</label>
                            <input type="text" wire:model="kelurahan_ketua" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all" placeholder="Kelurahan">
                            @error('kelurahan_ketua') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <!-- Step 3: Anggota Kelompok -->
                <div x-show="step === 3" x-transition:enter="transition ease-out duration-500 delay-100" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 -translate-x-8" class="space-y-6" style="display: none;">
                    
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-white">Daftar Anggota Kelompok</h3>
                        <button type="button" wire:click="addAnggota" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-cyan-400 text-sm font-medium rounded-lg border border-slate-700 transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Tambah Anggota
                        </button>
                    </div>
                    
                    <div class="space-y-4">
                        @foreach($anggota as $index => $agt)
                        <div class="bg-slate-950/50 border border-slate-800 rounded-xl p-6 relative group transition-colors hover:border-slate-700">
                            <!-- Tombol Hapus -->
                            <button type="button" wire:click="removeAnggota({{ $index }})" class="absolute top-4 right-4 text-slate-500 hover:text-red-400 transition-colors" title="Hapus Anggota">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                <div class="space-y-2">
                                    <label class="block text-xs font-medium text-slate-400">NIK (16 Digit)</label>
                                    <input type="text" wire:model="anggota.{{ $index }}.nik" class="w-full bg-slate-900 border border-slate-800 rounded-lg px-3 py-2 text-sm text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-cyan-500" placeholder="NIK Anggota">
                                    @error('anggota.'.$index.'.nik') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-medium text-slate-400">Nama Lengkap</label>
                                    <input type="text" wire:model="anggota.{{ $index }}.nama" class="w-full bg-slate-900 border border-slate-800 rounded-lg px-3 py-2 text-sm text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-cyan-500" placeholder="Sesuai KTP">
                                    @error('anggota.'.$index.'.nama') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-medium text-slate-400">Jabatan</label>
                                    <select wire:model="anggota.{{ $index }}.jabatan" class="w-full bg-slate-900 border border-slate-800 rounded-lg px-3 py-2 text-sm text-slate-200 focus:outline-none focus:ring-1 focus:ring-cyan-500">
                                        <option value="Anggota">Anggota</option>
                                        <option value="Sekretaris">Sekretaris</option>
                                        <option value="Bendahara">Bendahara</option>
                                    </select>
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-medium text-slate-400">Nomor HP</label>
                                    <input type="text" wire:model="anggota.{{ $index }}.no_hp" class="w-full bg-slate-900 border border-slate-800 rounded-lg px-3 py-2 text-sm text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-cyan-500" placeholder="Opsional">
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Step 4: Legalitas -->
                <div x-show="step === 4" x-transition:enter="transition ease-out duration-500 delay-100" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 -translate-x-8" class="space-y-6" style="display: none;">
                    
                    <h3 class="text-2xl font-bold text-white mb-6">Dokumen Legalitas</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- File Upload 1: Berita Acara -->
                        <div class="space-y-3">
                            <label class="block text-sm font-medium text-slate-300">Berita Acara Pembentukan</label>
                            <div class="relative group">
                                <input type="file" wire:model="berkas_berita_acara" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept=".pdf,.jpg,.png">
                                <div class="border-2 border-dashed border-slate-700 bg-slate-950 rounded-2xl p-6 flex flex-col items-center justify-center group-hover:border-cyan-500 transition-colors">
                                    <svg class="w-8 h-8 text-slate-500 group-hover:text-cyan-400 mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                    <span class="text-slate-400 text-xs text-center">Drag & drop / klik</span>
                                </div>
                            </div>
                            <div wire:loading wire:target="berkas_berita_acara" class="text-cyan-400 text-sm mt-2 flex items-center">
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-cyan-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                Mengunggah...
                            </div>
                            @if ($berkas_berita_acara)
                                <div class="text-green-400 text-xs mt-2 truncate">File siap: {{ $berkas_berita_acara->getClientOriginalName() }}</div>
                            @endif
                            @error('berkas_berita_acara') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- File Upload 2: SK Kelurahan -->
                        <div class="space-y-3">
                            <label class="block text-sm font-medium text-slate-300">SK Kelurahan (Bila Ada)</label>
                            <div class="relative group">
                                <input type="file" wire:model="berkas_sk_kelurahan" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept=".pdf,.jpg,.png">
                                <div class="border-2 border-dashed border-slate-700 bg-slate-950 rounded-2xl p-6 flex flex-col items-center justify-center group-hover:border-cyan-500 transition-colors">
                                    <svg class="w-8 h-8 text-slate-500 group-hover:text-cyan-400 mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                    <span class="text-slate-400 text-xs text-center">Drag & drop / klik</span>
                                </div>
                            </div>
                            <div wire:loading wire:target="berkas_sk_kelurahan" class="text-cyan-400 text-sm mt-2 flex items-center">
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-cyan-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                Mengunggah...
                            </div>
                            @if ($berkas_sk_kelurahan)
                                <div class="text-green-400 text-xs mt-2 truncate">File siap: {{ $berkas_sk_kelurahan->getClientOriginalName() }}</div>
                            @endif
                            @error('berkas_sk_kelurahan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- File Upload 3: Keterangan Usaha -->
                        <div class="space-y-3">
                            <label class="block text-sm font-medium text-slate-300">Surat Keterangan Usaha</label>
                            <div class="relative group">
                                <input type="file" wire:model="berkas_keterangan_usaha" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept=".pdf,.jpg,.png">
                                <div class="border-2 border-dashed border-slate-700 bg-slate-950 rounded-2xl p-6 flex flex-col items-center justify-center group-hover:border-cyan-500 transition-colors">
                                    <svg class="w-8 h-8 text-slate-500 group-hover:text-cyan-400 mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                    <span class="text-slate-400 text-xs text-center">Drag & drop / klik</span>
                                </div>
                            </div>
                            <div wire:loading wire:target="berkas_keterangan_usaha" class="text-cyan-400 text-sm mt-2 flex items-center">
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-cyan-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                Mengunggah...
                            </div>
                            @if ($berkas_keterangan_usaha)
                                <div class="text-green-400 text-xs mt-2 truncate">File siap: {{ $berkas_keterangan_usaha->getClientOriginalName() }}</div>
                            @endif
                            @error('berkas_keterangan_usaha') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- File Upload 4: Profil Dokumentasi -->
                        <div class="space-y-3">
                            <label class="block text-sm font-medium text-slate-300">Profil & Dokumentasi</label>
                            <div class="relative group">
                                <input type="file" wire:model="berkas_profil_dokumentasi" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept=".pdf,.jpg,.png">
                                <div class="border-2 border-dashed border-slate-700 bg-slate-950 rounded-2xl p-6 flex flex-col items-center justify-center group-hover:border-cyan-500 transition-colors">
                                    <svg class="w-8 h-8 text-slate-500 group-hover:text-cyan-400 mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                    <span class="text-slate-400 text-xs text-center">Drag & drop / klik</span>
                                </div>
                            </div>
                            <div wire:loading wire:target="berkas_profil_dokumentasi" class="text-cyan-400 text-sm mt-2 flex items-center">
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-cyan-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                Mengunggah...
                            </div>
                            @if ($berkas_profil_dokumentasi)
                                <div class="text-green-400 text-xs mt-2 truncate">File siap: {{ $berkas_profil_dokumentasi->getClientOriginalName() }}</div>
                            @endif
                            @error('berkas_profil_dokumentasi') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="mt-10 pt-6 border-t border-slate-800 flex justify-between items-center">
                    <div>
                        <button type="button" wire:click="previousStep" x-show="step > 1" 
                                class="px-6 py-3 rounded-xl font-medium text-slate-300 hover:text-white hover:bg-slate-800 transition-colors focus:outline-none focus:ring-2 focus:ring-slate-700">
                            ← Kembali
                        </button>
                    </div>
                    
                    <div>
                        <button type="button" wire:click="nextStep" x-show="step < 4"
                                class="px-8 py-3 rounded-xl font-bold text-slate-900 bg-cyan-400 hover:bg-cyan-300 shadow-[0_0_20px_rgba(34,211,238,0.4)] hover:shadow-[0_0_30px_rgba(34,211,238,0.6)] transition-all focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 focus:ring-offset-slate-900">
                            Selanjutnya →
                        </button>

                        <button type="submit" x-show="step === 4"
                                class="px-8 py-3 rounded-xl font-bold text-white bg-blue-600 hover:bg-blue-500 shadow-[0_0_20px_rgba(37,99,235,0.4)] hover:shadow-[0_0_30px_rgba(37,99,235,0.6)] transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-slate-900">
                            Kirim Registrasi
                        </button>
                    </div>
                </div>
                
                <!-- Success Message -->
                @if (session()->has('success'))
                    <div class="mt-6 p-4 rounded-xl bg-green-500/10 border border-green-500/20 text-green-400 flex items-center gap-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        {{ session('success') }}
                    </div>
                @endif
                
            </form>
        </div>

        <!-- Footer / Link to Cek Status -->
        <div class="mt-8 text-center animate-fade-in-up">
            <p class="text-slate-400 text-sm">Ingin melihat progres pengajuan Kelompok Anda?</p>
            <a href="/cek-status" wire:navigate class="inline-flex items-center gap-2 mt-2 px-5 py-2 bg-slate-900/80 backdrop-blur border border-slate-700 rounded-xl text-cyan-400 hover:text-cyan-300 hover:border-cyan-500 hover:shadow-[0_0_15px_rgba(34,211,238,0.2)] transition-all text-sm font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                Cek Status Pendaftaran di Sini
            </a>
        </div>
    </div>
</div>
