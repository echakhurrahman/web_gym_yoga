@extends('layouts.app')
@section('title', 'Kelola Kelas')
@section('heading', 'Kelola Kelas')
@section('content')
    <div class="mb-8 flex items-end justify-between">
        <div><h2 class="text-3xl font-semibold text-slate-900">Daftar Kelas</h2><p class="mt-2 text-sm text-slate-500">Atur kelas yoga dan gym yang tersedia.</p></div>
        <a href="{{ route('admin.classes.create') }}" class="rounded-xl bg-[#102f2b] px-5 py-3 text-sm font-bold text-white">+ Tambah Kelas</a>
    </div>
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-400"><tr><th class="px-6 py-4">Nama</th><th class="px-6 py-4">Kategori</th><th class="px-6 py-4">Level</th><th class="px-6 py-4">Durasi</th><th class="px-6 py-4">Jadwal</th><th class="px-6 py-4">Status</th><th class="px-6 py-4"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($classes as $class)
                        <tr>
                            <td class="px-6 py-5"><p class="font-bold text-slate-800">{{ $class->name }}</p><p class="mt-1 max-w-xs truncate text-xs text-slate-400">{{ $class->description }}</p></td>
                            <td class="px-6 py-5 text-slate-500">{{ $class->category }}</td>
                            <td class="px-6 py-5 text-slate-500">{{ $class->level }}</td>
                            <td class="px-6 py-5 text-slate-500">{{ $class->duration }} menit</td>
                            <td class="px-6 py-5 text-slate-500">{{ $class->schedules_count }}</td>
                            <td class="px-6 py-5"><span class="rounded-full px-3 py-1 text-xs font-bold {{ $class->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $class->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="px-6 py-5">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('admin.classes.edit', $class) }}" class="text-xs font-bold text-emerald-700">Edit</a>
                                    <form method="POST" action="{{ route('admin.classes.destroy', $class) }}" onsubmit="return confirm('Hapus kelas ini?')">@csrf @method('DELETE')<button class="text-xs font-bold text-red-600">Hapus</button></form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-14 text-center text-slate-400">Belum ada kelas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">{{ $classes->links() }}</div>
@endsection
