@extends('layouts.app')
@section('title', 'Jadwal Kelas')
@section('heading', 'Jadwal Kelas')
@section('content')
    <div class="mb-8">
        <h2 class="text-3xl font-semibold tracking-tight text-slate-900">Pilih kelas favorit Anda</h2>
        <p class="mt-2 text-sm text-slate-500">Booking langsung dan nikmati pengalaman latihan bersama instruktur terbaik.</p>
    </div>
    <form method="GET" action="{{ route('schedules.index') }}" class="mb-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-[1fr_1fr_auto]">
        <div>
            <label for="category" class="mb-1 block text-xs font-bold text-slate-500">Kategori</label>
            <select id="category" name="category" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                <option value="">Semua kategori</option>
                <option value="Yoga" @selected(($filters['category'] ?? '') === 'Yoga')>Yoga</option>
                <option value="Gym" @selected(($filters['category'] ?? '') === 'Gym')>Gym</option>
            </select>
        </div>
        <div>
            <label for="date" class="mb-1 block text-xs font-bold text-slate-500">Tanggal</label>
            <input id="date" name="date" type="date" value="{{ $filters['date'] ?? '' }}" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
        </div>
        <div class="flex items-end gap-2">
            <button class="rounded-xl bg-[#102f2b] px-5 py-2.5 text-sm font-bold text-white">Filter</button>
            @if($filters)
                <a href="{{ route('schedules.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-500">Reset</a>
            @endif
        </div>
    </form>
    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse($schedules as $schedule)
            @php($isBooked = $bookedIds->contains($schedule->id))
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-700">{{ $schedule->gymClass->category }}</span>
                    <span class="text-xs font-semibold {{ $schedule->available_slots ? 'text-emerald-700' : 'text-red-600' }}">{{ $schedule->available_slots ? $schedule->available_slots . ' slot tersedia' : 'Penuh' }}</span>
                </div>
                <h3 class="mt-5 text-xl font-bold text-slate-900">{{ $schedule->gymClass->name }}</h3>
                <p class="mt-2 text-sm leading-6 text-slate-500">{{ $schedule->gymClass->description }}</p>
                <div class="mt-5 space-y-3 border-y border-slate-100 py-4 text-xs text-slate-500">
                    <div class="flex items-center gap-3"><x-trainer-avatar :trainer="$schedule->trainer" /><p><strong class="block text-slate-700">{{ $schedule->trainer->name }}</strong><span>Instruktur</span></p></div>
                    <p><strong class="text-slate-700">Waktu:</strong> {{ $schedule->starts_at->translatedFormat('l, d M · H:i') }}</p>
                    <p><strong class="text-slate-700">Lokasi:</strong> {{ $schedule->location }}</p>
                </div>
                @if($schedule->session_focus || $schedule->equipment_required)
                    <div class="mt-4 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-950">
                        @if($schedule->session_focus)<p><strong>Fokus sesi:</strong> {{ $schedule->session_focus }}</p>@endif
                        @if($schedule->equipment_required)<p class="mt-2"><strong>Perlengkapan:</strong> {{ $schedule->equipment_required }}</p>@endif
                    </div>
                @endif
                @if($isBooked)
                    <button disabled class="mt-5 w-full rounded-xl bg-slate-100 py-3 text-sm font-bold text-slate-400">Sudah dibooking</button>
                @else
                    <form method="POST" action="{{ route('member.book', $schedule) }}" class="mt-5">
                        @csrf
                        <button @disabled($schedule->available_slots < 1) class="w-full rounded-xl bg-[#102f2b] py-3 text-sm font-bold text-white disabled:bg-slate-200 disabled:text-slate-400">{{ $schedule->available_slots < 1 ? 'Penuh' : 'Booking Sekarang' }}</button>
                    </form>
                @endif
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-slate-300 p-12 text-center text-slate-400">Belum ada jadwal kelas.</div>
        @endforelse
    </div>
    <div class="mt-8">{{ $schedules->links() }}</div>
@endsection
