<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Ready to Yoga</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f3f5ed] text-slate-800">
    <div class="grid min-h-screen lg:grid-cols-2">
        <div class="hidden overflow-hidden bg-[#102f2b] lg:block">
            <div class="relative flex h-full flex-col justify-between p-14 text-white">
                <div class="absolute -right-24 top-24 h-80 w-80 rounded-full border border-white/10"></div>
                <div class="absolute -right-10 top-40 h-52 w-52 rounded-full border border-[#dff46b]/30"></div>
                <a href="{{ route('home') }}" class="relative flex items-center gap-3">
                    <x-brand-logo light />
                </a>
                <div class="relative max-w-md">
                    <p class="mb-5 text-sm font-bold uppercase tracking-[0.22em] text-[#dff46b]">Your wellness journey</p>
                    <h2 class="text-5xl font-semibold leading-tight">Temukan keseimbangan dalam setiap gerakan.</h2>
                    <p class="mt-6 leading-7 text-emerald-50/60">Kelas yoga dan gym yang dipandu instruktur profesional, disusun untuk membangun tubuh dan pikiran yang lebih kuat.</p>
                </div>
                <p class="relative text-xs text-emerald-50/40">© {{ date('Y') }} Ready to Yoga</p>
            </div>
        </div>
        <div class="flex items-center justify-center p-6 sm:p-12">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-10 flex items-center gap-3 lg:hidden">
                    <x-brand-logo />
                </a>
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
