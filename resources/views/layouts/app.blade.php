<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Ready to Yoga</title>
    <script>
        (() => {
            try {
                if (localStorage.getItem('ready-yoga-theme') === 'dark') document.documentElement.classList.add('dark');
            } catch (_) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f6f7f2] text-slate-800">
    <div class="flex min-h-screen overflow-x-hidden">
        <aside class="hidden w-72 shrink-0 bg-[#102f2b] text-white lg:flex lg:flex-col">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-8 py-7">
                <x-brand-logo light />
            </a>

            <nav class="flex-1 space-y-1 px-4">
                <p class="px-4 pb-2 pt-4 text-[10px] font-bold uppercase tracking-[0.25em] text-emerald-100/40">Menu utama</p>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('dashboard') ? 'bg-white/10 text-[#dff46b]' : 'text-emerald-50/70 hover:bg-white/5 hover:text-white' }}">
                    <span>⌂</span> Dashboard
                </a>
                <a href="{{ route('chat.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('chat.*') ? 'bg-white/10 text-[#dff46b]' : 'text-emerald-50/70 hover:bg-white/5 hover:text-white' }}">
                    <span>✉</span> Live Chat
                </a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.plans.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('admin.plans.*') ? 'bg-white/10 text-[#dff46b]' : 'text-emerald-50/70 hover:bg-white/5 hover:text-white' }}">Paket Langganan</a>
                    <a href="{{ route('admin.subscriptions.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('admin.subscriptions.*') ? 'bg-white/10 text-[#dff46b]' : 'text-emerald-50/70 hover:bg-white/5 hover:text-white' }}">Pengajuan Paket</a>
                    <a href="{{ route('admin.classes.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('admin.classes.*') ? 'bg-white/10 text-[#dff46b]' : 'text-emerald-50/70 hover:bg-white/5 hover:text-white' }}">
                        <span>◇</span> Kelola Kelas
                    </a>
                    <a href="{{ route('admin.schedules.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('admin.schedules.*') ? 'bg-white/10 text-[#dff46b]' : 'text-emerald-50/70 hover:bg-white/5 hover:text-white' }}">
                        <span>◷</span> Jadwal
                    </a>
                    <a href="{{ route('admin.trainers.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('admin.trainers.*') ? 'bg-white/10 text-[#dff46b]' : 'text-emerald-50/70 hover:bg-white/5 hover:text-white' }}">
                        <span>♙</span> Instruktur
                    </a>
                    <a href="{{ route('admin.members.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('admin.members.*') ? 'bg-white/10 text-[#dff46b]' : 'text-emerald-50/70 hover:bg-white/5 hover:text-white' }}">
                        <span>◎</span> Member
                    </a>
                @elseif(auth()->user()->isTrainer())
                    <a href="{{ route('trainer.profile.edit') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('trainer.profile.*') ? 'bg-white/10 text-[#dff46b]' : 'text-emerald-50/70 hover:bg-white/5 hover:text-white' }}">Profil Trainer</a>
                    <a href="{{ route('trainer.schedule') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('trainer.schedule') ? 'bg-white/10 text-[#dff46b]' : 'text-emerald-50/70 hover:bg-white/5 hover:text-white' }}">
                        <span>◷</span> Jadwal Mengajar
                    </a>
                @else
                    <a href="{{ route('trainers.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('trainers.*') ? 'bg-white/10 text-[#dff46b]' : 'text-emerald-50/70 hover:bg-white/5 hover:text-white' }}">Trainer</a>
                    <a href="{{ route('plans.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('plans.*') ? 'bg-white/10 text-[#dff46b]' : 'text-emerald-50/70 hover:bg-white/5 hover:text-white' }}">Paket Langganan</a>
                    <a href="{{ route('member.subscriptions.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('member.subscriptions.*') ? 'bg-white/10 text-[#dff46b]' : 'text-emerald-50/70 hover:bg-white/5 hover:text-white' }}">Langganan Saya</a>
                    <a href="{{ route('schedules.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('schedules.index', 'member.schedule') ? 'bg-white/10 text-[#dff46b]' : 'text-emerald-50/70 hover:bg-white/5 hover:text-white' }}">
                        <span>◷</span> Jadwal Kelas
                    </a>
                    <a href="{{ route('member.history') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('member.history') ? 'bg-white/10 text-[#dff46b]' : 'text-emerald-50/70 hover:bg-white/5 hover:text-white' }}">
                        <span>↺</span> Riwayat Booking
                    </a>
                @endif
            </nav>

            <div class="m-4 rounded-2xl border border-white/10 bg-white/5 p-4">
                <a href="{{ route('profile.edit') }}" class="mb-3 block text-xs font-bold text-[#dff46b]">Kelola Profil</a>
                <div class="flex items-center gap-3">
                    <div class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#dff46b] font-bold text-[#102f2b]">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold">{{ auth()->user()->name }}</p>
                        <p class="text-xs capitalize text-emerald-100/50">{{ auth()->user()->role }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button class="w-full rounded-xl border border-white/10 py-2 text-xs font-bold text-emerald-50/70 hover:bg-white/10 hover:text-white">Keluar</button>
                </form>
            </div>
        </aside>

        <main class="min-w-0 flex-1 overflow-x-hidden">
            <header class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200/70 bg-white/80 px-5 py-4 backdrop-blur lg:px-10">
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-emerald-700">Ready to Yoga</p>
                    <h1 class="text-xl font-bold tracking-tight text-slate-900">@yield('heading')</h1>
                </div>
                <div class="flex items-center gap-3">
                    <button type="button" id="theme-toggle" aria-label="Aktifkan mode gelap" aria-pressed="false" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50"><span id="theme-toggle-label">Mode gelap</span></button>
                    <span class="shrink-0 rounded-full bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-700 sm:px-4">{{ now()->translatedFormat('l, d M Y') }}</span>
                </div>
            </header>

            <div class="min-w-0 p-5 lg:p-10">
                @if(session('success'))
                    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
