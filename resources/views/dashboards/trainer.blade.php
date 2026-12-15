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

    <section class="mb-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div><p class="text-xs font-bold uppercase tracking-wider text-slate-400">Ulasan member</p><h2 class="mt-1 text-2xl font-bold">{{ $averageRating ? number_format($averageRating, 1) : '—' }} <span class="text-amber-500">★</span></h2></div>
            <p class="text-sm text-slate-500">{{ $reviews->total() }} ulasan</p>
        </div>
        <div class="mt-5 grid gap-3 md:grid-cols-2">
            @forelse($reviews as $review)
                <article class="rounded-xl bg-slate-50 p-4">
                    <div class="flex justify-between gap-3"><p class="font-bold text-slate-800">{{ $review->member->name }}</p><span class="text-sm font-bold text-amber-600">{{ $review->rating }}/5 ★</span></div>
                    <p class="mt-2 text-sm text-slate-600">{{ $review->review_text ?: 'Tanpa komentar.' }}</p>
                    <p class="mt-2 text-xs text-slate-400">{{ $review->created_at->translatedFormat('d M Y') }}@if($review->schedule?->gymClass) · {{ $review->schedule->gymClass->name }}@endif</p>
                </article>
            @empty
                <p class="text-sm text-slate-500">Belum ada ulasan dari member.</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $reviews->links() }}</div>
    </section>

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
                <div class="mt-6 grid gap-6 border-t border-slate-100 pt-5 lg:grid-cols-2">
                    <div>
                        <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-400">Peserta & absensi</p>
                        @forelse($schedule->confirmedBookings as $booking)
                            <div class="mb-3 flex flex-wrap items-center justify-between gap-3 rounded-xl bg-slate-50 p-3">
                                <div><p class="text-sm font-bold text-slate-800">{{ $booking->user->name }}</p><p class="text-xs text-slate-500">{{ $booking->user->email }}</p></div>
                                <form method="POST" action="{{ route('trainer.schedule.attendance', [$schedule, $booking]) }}" class="flex items-center gap-2">@csrf @method('PATCH')
                                    <select name="attendance_status" class="rounded-lg border border-slate-200 bg-white px-2 py-2 text-xs">
                                        <option value="" @selected(!$booking->attendance_status)>Belum diabsen</option>
                                        <option value="present" @selected($booking->attendance_status === 'present')>Hadir</option>
                                        <option value="absent" @selected($booking->attendance_status === 'absent')>Tidak hadir</option>
                                        <option value="excused" @selected($booking->attendance_status === 'excused')>Izin</option>
                                    </select>
                                    <button class="rounded-lg bg-[#102f2b] px-3 py-2 text-xs font-bold text-white">Simpan</button>
                                </form>
                            </div>
                        @empty
                            <p class="text-sm text-slate-400">Belum ada peserta yang booking.</p>
                        @endforelse
                    </div>
                    <form method="POST" action="{{ route('trainer.schedule.notes', $schedule) }}" class="space-y-3">@csrf @method('PUT')
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Catatan sesi & perlengkapan</p>
                        <div><label class="mb-1 block text-xs font-semibold text-slate-600">Fokus latihan / catatan sesi</label><textarea name="session_focus" rows="3" class="w-full rounded-xl border border-slate-200 p-3 text-sm" placeholder="Contoh: latihan keseimbangan dan pernapasan">{{ old('session_focus', $schedule->session_focus) }}</textarea></div>
                        <div><label class="mb-1 block text-xs font-semibold text-slate-600">Perlengkapan yang perlu dibawa</label><textarea name="equipment_required" rows="2" class="w-full rounded-xl border border-slate-200 p-3 text-sm" placeholder="Contoh: matras dan resistance band">{{ old('equipment_required', $schedule->equipment_required) }}</textarea></div>
                        <button class="rounded-xl bg-[#102f2b] px-4 py-2.5 text-sm font-bold text-white">Simpan Catatan Kelas</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <p class="text-lg font-bold text-slate-700">Belum ada jadwal mengajar</p>
                <p class="mt-2 text-sm text-slate-400">Jadwal baru akan muncul setelah admin menambahkan kelas Anda.</p>
            </div>
        @endforelse
    </div>
@endsection
