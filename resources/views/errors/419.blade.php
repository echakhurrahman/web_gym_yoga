<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sesi Berakhir · Ready to Yoga</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-[#f6f7f2] px-5 text-slate-800">
    <main class="w-full max-w-lg rounded-3xl border border-slate-200 bg-white p-8 text-center shadow-sm sm:p-12">
        <x-brand-logo />
        <p class="mt-8 text-sm font-bold uppercase tracking-[0.2em] text-emerald-700">Kode 419</p>
        <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Sesi Anda telah berakhir</h1>
        <p class="mt-4 text-sm leading-6 text-slate-600">Muat ulang halaman, lalu kirim kembali formulir Anda. Jika diminta masuk, silakan login kembali.</p>
        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            <button onclick="window.location.reload()" class="rounded-xl bg-[#102f2b] px-5 py-3 text-sm font-bold text-white hover:bg-emerald-900">Muat ulang halaman</button>
            <a href="{{ route('login') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-50">Ke halaman login</a>
        </div>
    </main>
</body>
</html>
