@extends('layouts.app')
@section('title', 'Kelola Jadwal')
@section('heading', 'Kelola Jadwal')
@section('content')
    <div class="mb-8 flex items-end justify-between">
        <div><h2 class="text-3xl font-semibold text-slate-900">Jadwal Kelas</h2><p class="mt-2 text-sm text-slate-500">Atur waktu, instruktur, dan kapasitas kelas.</p></div>
        <a href="{{ route('admin.schedules.create') }}" class="rounded-xl bg-[#102f2b] px-5 py-3 text-sm font-bold text-white">+ Tambah Jadwal</a>
    </div>
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-400"><tr><th class="px-6 py-4">Kelas</th><th class="px-6 py-4">Instruktur</th><th class="px-6 py-4">Waktu</th><th class="px-6 py-4">Peserta</th><th class="px-6 py-4">Status</th><th class="px-6 py-4"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($schedules as $schedule)
                        <tr>
                            <td class="px-6 py-5"><p class="font-bold text-slate-800">{{ $schedule->gymClass->name }}</p><p class="mt-1 text-xs text-slate-400">{{ $schedule->location }}</p></td>
                            <td class="px-6 py-5"><div class="flex items-center gap-3"><x-trainer-avatar :trainer="$schedule->trainer" /><span class="text-slate-500">{{ $schedule->trainer->name }}</span></div></td>
                            <td class="px-6 py-5 text-slate-500">{{ $schedule->starts_at->translatedFormat('d M Y, H:i') }}</td>
                            <td class="px-6 py-5 text-slate-500">{{ $schedule->confirmed_bookings_count }} / {{ $schedule->capacity }}</td>
                            <td class="px-6 py-5"><span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">{{ ucfirst($schedule->status) }}</span></td>
                            <td class="px-6 py-5"><div class="flex justify-end gap-3"><a href="{{ route('admin.schedules.edit', $schedule) }}" class="text-xs font-bold text-emerald-700">Edit</a><form method="POST" action="{{ route('admin.schedules.destroy', $schedule) }}" onsubmit="return confirm('Hapus jadwal ini?')">@csrf @method('DELETE')<button class="text-xs font-bold text-red-600">Hapus</button></form></div></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-14 text-center text-slate-400">Belum ada jadwal.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">{{ $schedules->links() }}</div>
@endsection
