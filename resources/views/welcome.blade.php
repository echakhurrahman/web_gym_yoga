<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ready to Yoga — Yoga & Gym Studio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f8f2] text-slate-800">
    <header class="absolute inset-x-0 top-0 z-20">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3 text-white">
                <x-brand-logo light />
            </a>
            <div class="hidden items-center gap-8 text-sm font-semibold text-white/70 md:flex">
                <a href="#classes" class="hover:text-white">Kelas</a>
                <a href="#about" class="hover:text-white">Tentang Kami</a>
                <a href="#schedule" class="hover:text-white">Jadwal</a>
            </div>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-full bg-[#dff46b] px-5 py-2.5 text-sm font-bold text-[#102f2b]">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hidden text-sm font-bold text-white sm:block">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-full bg-[#dff46b] px-5 py-2.5 text-sm font-bold text-[#102f2b]">Mulai Sekarang</a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        <section class="relative min-h-[760px] overflow-hidden bg-[#102f2b] text-white">
            <img src="{{ asset('images/ruangyoga.jpeg') }}" alt="Studio yoga Ready to Yoga" class="absolute inset-0 h-full w-full object-cover" onerror="this.style.display='none'">
            <div class="absolute inset-0 bg-gradient-to-r from-[#0B2620]/90 via-[#0B2620]/65 to-[#0B2620]/20"></div>
            <div class="absolute -right-40 top-16 h-[550px] w-[550px] rounded-full border border-white/10"></div>
            <div class="absolute -right-16 top-40 h-[380px] w-[380px] rounded-full border border-[#dff46b]/25"></div>
            <div class="absolute bottom-0 left-0 h-72 w-72 rounded-full bg-emerald-700/20 blur-3xl"></div>
            <div class="mx-auto grid min-h-[760px] max-w-7xl items-center gap-16 px-6 pb-24 pt-36 lg:grid-cols-[1.1fr_.9fr] lg:px-8">
                <div class="relative">
                    <p class="mb-6 inline-flex rounded-full border border-white/10 bg-white/5 px-4 py-2 text-xs font-bold uppercase tracking-[0.22em] text-[#dff46b]">Yoga · Fitness · Mindfulness</p>
                    <h1 class="max-w-3xl text-5xl font-semibold leading-[1.04] tracking-tight sm:text-7xl">Gerakan yang membawa Anda <span class="text-[#dff46b]">lebih hidup.</span></h1>
                    <p class="mt-7 max-w-xl text-lg leading-8 text-emerald-50/65">Ruang untuk bergerak, bernapas, dan tumbuh. Nikmati kelas yoga dan gym dengan instruktur berpengalaman dalam suasana yang hangat dan suportif.</p>
                    <div class="mt-10 flex flex-wrap gap-4">
                        <a href="{{ route('register') }}" class="rounded-full bg-[#dff46b] px-7 py-4 text-sm font-bold text-[#102f2b] shadow-xl shadow-black/10 transition hover:-translate-y-1">Lihat Jadwal Kelas</a>
                        <a href="#about" class="rounded-full border border-white/20 px-7 py-4 text-sm font-bold text-white transition hover:bg-white/10">Kenali Kami</a>
                    </div>
                    <div class="mt-14 flex gap-10 text-sm">
                        <div><strong class="block text-2xl text-white">12+</strong><span class="text-emerald-50/50">Kelas mingguan</span></div>
                        <div><strong class="block text-2xl text-white">8</strong><span class="text-emerald-50/50">Instruktur pro</span></div>
                        <div><strong class="block text-2xl text-white">4.9</strong><span class="text-emerald-50/50">Rating member</span></div>
                    </div>
                </div>
                <div class="relative hidden lg:block">
                    <div class="ml-auto aspect-[4/5] max-w-md rounded-[3rem] border border-white/10 bg-gradient-to-b from-emerald-700/60 to-[#081e1b] p-8">
                        <div class="flex h-full flex-col justify-between rounded-[2.3rem] border border-white/10 bg-white/5 p-8 backdrop-blur">
                            <span class="text-7xl font-light text-[#dff46b]">“</span>
                            <div>
                                <p class="text-2xl font-medium leading-relaxed">Kekuatan hadir ketika tubuh dan pikiran bergerak bersama.</p>
                                <p class="mt-6 text-xs font-bold uppercase tracking-[0.2em] text-emerald-100/50">Ready to Yoga philosophy</p>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -left-10 bottom-12 rounded-2xl bg-[#dff46b] px-6 py-5 text-[#102f2b] shadow-2xl">
                        <p class="text-xs font-bold uppercase tracking-widest">Next class</p>
                        <p class="mt-1 font-bold">Morning Flow · 07:00</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="classes" class="mx-auto max-w-7xl px-6 py-24 lg:px-8">
            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.22em] text-emerald-700">Temukan kelasmu</p>
                    <h2 class="mt-3 text-4xl font-semibold tracking-tight text-[#102f2b]">Gerakan untuk setiap tujuan.</h2>
                </div>
                <p class="max-w-md text-sm leading-7 text-slate-500">Dari relaksasi hingga kekuatan, pilih kelas yang sesuai dengan ritme dan kebutuhan tubuh Anda.</p>
            </div>
            <div class="mt-12 grid gap-5 md:grid-cols-3">
                @foreach([
                    ['01', 'Yoga Flow', 'Kelas dinamis untuk membangun fleksibilitas, kekuatan inti, dan ketenangan.', 'Beginner — Advanced'],
                    ['02', 'Strength Gym', 'Latihan terarah dengan fokus pada kekuatan, mobilitas, dan performa tubuh.', 'All Level'],
                    ['03', 'Mindful Rest', 'Pose lembut dan pernapasan untuk meredakan stres serta memulihkan energi.', 'Beginner']
                ] as [$number, $title, $description, $level])
                    <article class="group rounded-[2rem] border border-slate-200 bg-white p-7 transition hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-200/60">
                        <div class="flex items-start justify-between">
                            <span class="text-5xl font-light text-emerald-100">{{ $number }}</span>
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-700">{{ $level }}</span>
                        </div>
                        <h3 class="mt-10 text-2xl font-bold text-[#102f2b]">{{ $title }}</h3>
                        <p class="mt-4 text-sm leading-7 text-slate-500">{{ $description }}</p>
                        <a href="{{ route('register') }}" class="mt-7 inline-flex text-sm font-bold text-emerald-700">Eksplorasi kelas →</a>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="about" class="bg-[#e9eee3]">
            <div class="mx-auto grid max-w-7xl gap-14 px-6 py-24 lg:grid-cols-2 lg:px-8">
                <div class="rounded-[2.5rem] bg-[#102f2b] p-10 text-white">
                    <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#dff46b]">Why Ready to Yoga?</p>
                    <p class="mt-8 text-3xl font-medium leading-snug">Kami percaya kebugaran bukan tentang menjadi sempurna, melainkan tentang menjadi lebih baik setiap hari.</p>
                </div>
                <div class="flex flex-col justify-center">
                    <h2 class="text-4xl font-semibold tracking-tight text-[#102f2b]">Lebih dari sekadar studio.</h2>
                    <p class="mt-6 leading-8 text-slate-600">Setiap kelas dirancang untuk membantu Anda mengenal batas, membangun kebiasaan sehat, dan menemukan komunitas yang bergerak bersama.</p>
                    <div class="mt-8 grid grid-cols-2 gap-5">
                        <div class="border-l-2 border-emerald-700 pl-5"><strong class="block text-lg">Instruktur bersertifikat</strong><span class="mt-1 block text-sm text-slate-500">Pendampingan aman dan personal.</span></div>
                        <div class="border-l-2 border-emerald-700 pl-5"><strong class="block text-lg">Booking mudah</strong><span class="mt-1 block text-sm text-slate-500">Pilih kelas kapan pun Anda siap.</span></div>
                    </div>
                </div>
            </div>
        </section>

        <section id="schedule" class="mx-auto max-w-7xl px-6 py-24 text-center lg:px-8">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-emerald-700">Mulai hari ini</p>
            <h2 class="mx-auto mt-4 max-w-2xl text-4xl font-semibold tracking-tight text-[#102f2b]">Waktunya membuat ruang untuk diri Anda.</h2>
            <p class="mx-auto mt-5 max-w-xl text-sm leading-7 text-slate-500">Daftar sebagai member dan nikmati kemudahan melihat jadwal, booking kelas, serta memantau riwayat latihan.</p>
            <a href="{{ route('register') }}" class="mt-8 inline-flex rounded-full bg-[#102f2b] px-8 py-4 text-sm font-bold text-white transition hover:bg-emerald-900">Buat Akun Gratis</a>
        </section>
    </main>

    <footer class="bg-[#102f2b] px-6 py-10 text-emerald-50/50">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 text-sm sm:flex-row sm:items-center sm:justify-between">
            <span class="font-bold text-white">Ready to Yoga</span>
            <span>Move · Breathe · Grow · © {{ date('Y') }}</span>
        </div>
    </footer>
</body>
</html>
