@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('heading', 'Ringkasan Studio')
@section('content')
    <div class="relative mb-8 min-h-52 overflow-hidden rounded-[2rem] bg-[#102f2b] p-8 text-white sm:p-10">
        <img src="{{ asset('images/ruangyoga.jpeg') }}" alt="Studio yoga Ready to Yoga" class="absolute inset-0 h-full w-full object-cover" onerror="this.style.display='none'">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0B2620]/90 via-[#0B2620]/65 to-transparent"></div>
        <div class="relative flex h-full flex-col justify-between gap-6 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm text-emerald-50/70">Selamat datang kembali, {{ auth()->user()->name }}.</p>
                <h2 class="mt-2 text-3xl font-semibold tracking-tight">Operasional hari ini</h2>
            </div>
            <a href="{{ route('admin.schedules.create') }}" class="shrink-0 rounded-xl bg-[#dff46b] px-5 py-3 text-sm font-bold text-[#102f2b]">+ Tambah Jadwal</a>
        </div>
    </div>

    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach([
            ['Member Aktif', $stats['members'], '◎', 'bg-emerald-50 text-emerald-700'],
            ['Instruktur', $stats['trainers'], '♙', 'bg-sky-50 text-sky-700'],
            ['Kelas Aktif', $stats['classes'], '◇', 'bg-violet-50 text-violet-700'],
            ['Total Booking', $stats['bookings'], '✓', 'bg-amber-50 text-amber-700']
        ] as [$label, $value, $icon, $color])
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="grid h-11 w-11 place-items-center rounded-xl {{ $color }} text-lg">{{ $icon }}</span>
                    <span class="text-xs font-bold text-emerald-600">Live</span>
                </div>
                <p class="mt-6 text-3xl font-bold text-slate-900">{{ $value }}</p>
                <p class="mt-1 text-sm text-slate-500">{{ $label }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-5">
            <div><h3 class="font-bold text-slate-900">Jadwal Mendatang</h3><p class="text-xs text-slate-500">5 jadwal terdekat</p></div>
            <a href="{{ route('admin.schedules.index') }}" class="text-xs font-bold text-emerald-700">Lihat semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-400">
                    <tr><th class="px-6 py-3">Kelas</th><th class="px-6 py-3">Instruktur</th><th class="px-6 py-3">Waktu</th><th class="px-6 py-3">Lokasi</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($upcomingSchedules as $schedule)
                        <tr>
                            <td class="px-6 py-4 font-bold text-slate-800">{{ $schedule->gymClass->name }}</td>
                            <td class="px-6 py-4"><div class="flex items-center gap-3"><x-trainer-avatar :trainer="$schedule->trainer" /><span class="text-slate-500">{{ $schedule->trainer->name }}</span></div></td>
                            <td class="px-6 py-4 text-slate-500">{{ $schedule->starts_at->translatedFormat('d M, H:i') }}</td>
                            <td class="px-6 py-4 text-slate-500">{{ $schedule->location }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-10 text-center text-slate-400">Belum ada jadwal mendatang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
