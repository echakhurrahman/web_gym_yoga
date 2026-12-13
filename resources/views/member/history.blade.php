@extends('layouts.app')
@section('title', 'Riwayat Booking')
@section('heading', 'Riwayat Booking')
@section('content')
    <div class="mb-8">
        <h2 class="text-3xl font-semibold tracking-tight text-slate-900">Aktivitas kelas Anda</h2>
        <p class="mt-2 text-sm text-slate-500">Pantau semua booking dan status kehadiran Anda.</p>
    </div>
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-400">
                    <tr><th class="px-6 py-4">Kelas</th><th class="px-6 py-4">Jadwal</th><th class="px-6 py-4">Instruktur</th><th class="px-6 py-4">Status</th><th class="px-6 py-4"></th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($bookings as $booking)
                        <tr>
                            <td class="px-6 py-5 font-bold text-slate-800">{{ $booking->schedule->gymClass->name }}</td>
                            <td class="px-6 py-5 text-slate-500">{{ $booking->schedule->starts_at->translatedFormat('d M Y, H:i') }}</td>
                            <td class="px-6 py-5"><div class="flex items-center gap-3"><x-trainer-avatar :trainer="$booking->schedule->trainer" /><span class="text-slate-500">{{ $booking->schedule->trainer->name }}</span></div></td>
                            <td class="px-6 py-5"><span class="rounded-full px-3 py-1 text-xs font-bold {{ $booking->display_status === 'confirmed' ? 'bg-emerald-50 text-emerald-700' : ($booking->display_status === 'completed' ? 'bg-sky-50 text-sky-700' : 'bg-slate-100 text-slate-500') }}">{{ ['confirmed' => 'Terkonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'][$booking->display_status] ?? ucfirst($booking->display_status) }}</span></td>
                            <td class="px-6 py-5 text-right">
                                @if($booking->status === 'confirmed' && $booking->schedule->starts_at->isFuture())
                                    <form method="POST" action="{{ route('member.bookings.cancel', $booking) }}" onsubmit="return confirm('Batalkan booking ini?')">
                                        @csrf @method('PATCH')
                                        <button class="text-xs font-bold text-red-600 hover:underline">Batalkan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-14 text-center text-slate-400">Belum ada riwayat booking.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">{{ $bookings->links() }}</div>
@endsection
