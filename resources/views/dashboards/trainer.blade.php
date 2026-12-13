@extends('layouts.app')
@section('title', 'Dashboard Instruktur')
@section('heading', 'Jadwal Mengajar')
@section('content')
    <div class="relative mb-8 min-h-52 overflow-hidden rounded-[2rem] bg-[#102f2b] p-8 text-white sm:p-10">
        <img src="{{ asset('images/ruangyoga.jpeg') }}" alt="Studio yoga Ready to Yoga" class="absolute inset-0 h-full w-full object-cover" onerror="this.style.display='none'">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0B2620]/90 via-[#0B2620]/65 to-transparent"></div>
        <div class="relative">
            <p class="text-sm text-emerald-50/70">Halo, {{ auth()->user()->name }}.</p>
            <h2 class="mt-2 text-3xl font-semibold tracking-tight">Kelas yang akan Anda pimpin</h2>
        </div>
    </div>

    <div class="grid gap-6">
        @forelse($schedules as $schedule)
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col justify-between gap-5 lg:flex-row lg:items-start">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">{{ $schedule->gymClass->category }}</span>
                            <span class="text-xs text-slate-400">{{ $schedule->gymClass->level }}</span>
                        </div>
                        <h3 class="mt-4 text-2xl font-bold text-slate-900">{{ $schedule->gymClass->name }}</h3>
                        <p class="mt-2 text-sm text-slate-500">{{ $schedule->starts_at->translatedFormat('l, d F Y · H:i') }} — {{ $schedule->location }}</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 px-5 py-3 text-right">
                        <p class="text-2xl font-bold text-slate-900">{{ $schedule->confirmedBookings->count() }}</p>
                        <p class="text-xs text-slate-500">peserta terdaftar</p>
                    </div>
                </div>
                @if($schedule->confirmedBookings->isNotEmpty())
                    <div class="mt-6 border-t border-slate-100 pt-5">
                        <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-400">Daftar peserta</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($schedule->confirmedBookings as $booking)
                                <span class="rounded-full border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600">{{ $booking->user->name }}</span>
                            @endforeach
                        </div>
                    </div>
                @else
                    <p class="mt-6 border-t border-slate-100 pt-5 text-sm text-slate-400">Belum ada peserta yang booking.</p>
                @endif
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <p class="text-lg font-bold text-slate-700">Belum ada jadwal mengajar</p>
                <p class="mt-2 text-sm text-slate-400">Jadwal baru akan muncul setelah admin menambahkan kelas Anda.</p>
            </div>
        @endforelse
    </div>
@endsection
