@extends('layouts.app')
@section('title', 'Dashboard Member')
@section('heading')
    Halo, {{ auth()->user()->name }}
@endsection
@section('content')
    <div class="relative overflow-hidden rounded-[2rem] bg-[#102f2b] p-8 text-white sm:p-10">
        <img src="{{ asset('images/ruangyoga.jpeg') }}" alt="Studio yoga Ready to Yoga" class="absolute inset-0 h-full w-full object-cover" onerror="this.style.display='none'">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0B2620]/90 via-[#0B2620]/65 to-transparent"></div>
        <div class="relative max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#dff46b]">Your wellness journey</p>
            <h2 class="mt-4 text-3xl font-semibold leading-tight sm:text-4xl">Waktunya bergerak dan merasa lebih baik.</h2>
            <p class="mt-4 text-sm leading-7 text-emerald-50/60">Temukan kelas yang cocok dan amankan tempat Anda hari ini.</p>
            <a href="{{ route('schedules.index') }}" class="mt-7 inline-flex rounded-full bg-[#dff46b] px-6 py-3 text-sm font-bold text-[#102f2b]">Lihat Jadwal Kelas</a>
        </div>
    </div>

    <div class="mt-10 flex flex-wrap items-end justify-between gap-3">
        <div><h3 class="text-xl font-bold text-slate-900">Kelas Mendatang</h3><p class="text-sm text-slate-500">Pilihan terbaik minggu ini</p></div>
        <a href="{{ route('schedules.index') }}" class="shrink-0 text-xs font-bold text-emerald-700">Lihat semua</a>
    </div>
    <div class="mt-5 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @foreach($schedules as $schedule)
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-700">{{ $schedule->gymClass->category }}</span>
                    <span class="text-xs text-slate-400">{{ $schedule->available_slots }} slot</span>
                </div>
                <h4 class="mt-5 text-lg font-bold text-slate-900">{{ $schedule->gymClass->name }}</h4>
                <div class="mt-2 flex items-center gap-2"><x-trainer-avatar :trainer="$schedule->trainer" /><span class="text-sm text-slate-500">{{ $schedule->trainer->name }}</span></div>
                <div class="mt-5 border-t border-slate-100 pt-4 text-xs font-semibold text-slate-500">
                    {{ $schedule->starts_at->translatedFormat('D, d M · H:i') }} · {{ $schedule->location }}
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-10 rounded-2xl border border-slate-200 bg-white p-6">
        <div class="flex items-center justify-between">
            <h3 class="font-bold text-slate-900">Booking Terakhir</h3>
            <a href="{{ route('member.history') }}" class="text-xs font-bold text-emerald-700">Riwayat</a>
        </div>
        <div class="mt-4 divide-y divide-slate-100">
            @forelse($bookings as $booking)
                <div class="flex flex-wrap items-center justify-between gap-3 py-4">
                    <div><p class="font-semibold text-slate-800">{{ $booking->schedule->gymClass->name }}</p><p class="mt-1 text-xs text-slate-400">{{ $booking->schedule->starts_at->translatedFormat('d M Y, H:i') }}</p></div>
                    <span class="rounded-full px-3 py-1 text-xs font-bold {{ $booking->display_status === 'confirmed' ? 'bg-emerald-50 text-emerald-700' : ($booking->display_status === 'completed' ? 'bg-sky-50 text-sky-700' : 'bg-slate-100 text-slate-500') }}">{{ ucfirst($booking->display_status) }}</span>
                </div>
            @empty
                <p class="py-8 text-center text-sm text-slate-400">Anda belum memiliki booking.</p>
            @endforelse
        </div>
    </div>
@endsection
