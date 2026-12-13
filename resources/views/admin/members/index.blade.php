@extends('layouts.app')
@section('title', 'Kelola Member')
@section('heading', 'Kelola Member')
@section('content')
    <div class="mb-8"><h2 class="text-3xl font-semibold text-slate-900">Daftar Member</h2><p class="mt-2 text-sm text-slate-500">Pantau akun member dan status keaktifannya.</p></div>
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-400"><tr><th class="px-6 py-4">Member</th><th class="px-6 py-4">Kontak</th><th class="px-6 py-4">Total Booking</th><th class="px-6 py-4">Bergabung</th><th class="px-6 py-4">Status</th><th class="px-6 py-4"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($members as $member)
                        <tr>
                            <td class="px-6 py-5"><div class="flex items-center gap-3"><div class="grid h-9 w-9 place-items-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-800">{{ strtoupper(substr($member->name, 0, 1)) }}</div><span class="font-bold text-slate-800">{{ $member->name }}</span></div></td>
                            <td class="px-6 py-5"><p class="text-slate-600">{{ $member->email }}</p><p class="mt-1 text-xs text-slate-400">{{ $member->phone ?: '-' }}</p></td>
                            <td class="px-6 py-5 text-slate-500">{{ $member->bookings_count }}</td>
                            <td class="px-6 py-5 text-slate-500">{{ $member->created_at->translatedFormat('d M Y') }}</td>
                            <td class="px-6 py-5"><span class="rounded-full px-3 py-1 text-xs font-bold {{ $member->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $member->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="px-6 py-5 text-right">
                                <form method="POST" action="{{ route('admin.members.update', $member) }}">@csrf @method('PATCH')<input type="hidden" name="is_active" value="{{ $member->is_active ? 0 : 1 }}"><button class="text-xs font-bold {{ $member->is_active ? 'text-red-600' : 'text-emerald-700' }}">{{ $member->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-14 text-center text-slate-400">Belum ada member.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">{{ $members->links() }}</div>
@endsection
