<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DKP3 Bontang - Layanan Pokdakan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-200 font-sans antialiased selection:bg-cyan-500 selection:text-white">

    <nav class="fixed w-full z-50 bg-slate-950/80 backdrop-blur-md border-b border-slate-800 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-cyan-500 to-blue-600 flex items-center justify-center shadow-lg shadow-cyan-500/20">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <span class="font-bold text-xl tracking-tight text-white">DKP3<span class="text-cyan-400">Bontang</span></span>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="text-sm font-medium text-slate-300 hover:text-white transition-colors">Beranda</a>
                    <a href="#" class="text-sm font-medium text-slate-300 hover:text-white transition-colors">Panduan</a>
                    <a href="/register" class="text-sm font-bold text-cyan-400 hover:text-cyan-300 transition-colors">Daftar Pokdakan</a>
                    <a href="/cek-status" class="text-sm font-medium text-slate-300 hover:text-white transition-colors">Cek Status</a>
                    <a href="/admin" class="px-5 py-2.5 rounded-lg text-sm font-semibold text-white bg-slate-800 hover:bg-slate-700 border border-slate-700 transition-all focus:ring-2 focus:ring-slate-500">
                        Login
                    </a>
                </div>
                
                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button class="text-slate-300 hover:text-white p-2">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <main class="relative min-h-screen flex items-center justify-center pt-20 overflow-hidden">
        <!-- Ambient Background -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-cyan-500/20 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-blue-600/10 rounded-full blur-[100px] pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center z-10">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-900/50 border border-slate-800 text-sm font-medium text-cyan-400 mb-8 backdrop-blur-sm">
                <span class="flex h-2 w-2 rounded-full bg-cyan-400 animate-pulse"></span>
                Sistem Informasi Pengelolaan Data Perikanan
            </div>
            
            <h1 class="text-5xl md:text-7xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-white via-slate-200 to-slate-400 tracking-tight mb-8 leading-tight">
                Modernisasi Pendataan <br />
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500">Pembudidaya Ikan</span>
            </h1>
            
            <p class="mt-4 max-w-2xl text-lg md:text-xl text-slate-400 mx-auto font-light leading-relaxed mb-12">
                Platform digital resmi DKP3 Kota Bontang untuk mempermudah proses pembentukan, registrasi, dan pendataan Kelompok Pembudidaya Ikan (Pokdakan) secara terintegrasi.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="/register" class="w-full sm:w-auto px-8 py-4 rounded-xl font-bold text-slate-900 bg-cyan-400 hover:bg-cyan-300 shadow-[0_0_30px_rgba(34,211,238,0.3)] hover:shadow-[0_0_40px_rgba(34,211,238,0.5)] transition-all transform hover:-translate-y-1 text-center">
                    Daftar Pokdakan
                </a>
                <a href="/cek-status" class="w-full sm:w-auto px-8 py-4 rounded-xl font-bold text-cyan-400 bg-slate-900/50 hover:bg-slate-800 border border-slate-700 hover:border-cyan-500/50 transition-all text-center">
                    Cek Status Pendaftaran
                </a>
                <a href="/admin" class="w-full sm:w-auto px-8 py-4 rounded-xl font-bold text-white bg-slate-900 hover:bg-slate-800 border border-slate-800 hover:border-slate-700 transition-all text-center">
                    Login Sistem
                </a>
            </div>
        </div>
    </main>

</body>
</html>
