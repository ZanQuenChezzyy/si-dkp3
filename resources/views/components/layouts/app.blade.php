<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DKP3 Bontang - Registrasi Pokdakan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 font-sans antialiased">
    <nav class="w-full z-50 bg-slate-950/80 backdrop-blur-md border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="/" class="flex items-center gap-2">
                    <span class="font-bold text-lg text-white">DKP3<span class="text-cyan-400">Bontang</span></span>
                </a>
                <a href="/" class="text-sm font-medium text-slate-300 hover:text-white transition-colors">Kembali ke Beranda</a>
            </div>
        </div>
    </nav>
    {{ $slot }}
</body>
</html>
