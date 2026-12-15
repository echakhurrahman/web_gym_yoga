@extends('layouts.app')
@section('title', 'Kelola Instruktur')
@section('heading', 'Kelola Instruktur')
@section('content')
    <div class="mb-8 flex items-end justify-between">
        <div><h2 class="text-3xl font-semibold text-slate-900">Daftar Instruktur</h2><p class="mt-2 text-sm text-slate-500">Kelola akun dan profil instruktur.</p></div>
        <a href="{{ route('admin.trainers.create') }}" class="rounded-xl bg-[#102f2b] px-5 py-3 text-sm font-bold text-white">+ Tambah Instruktur</a>
    </div>
    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse($trainers as $trainer)
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between">
                    <x-trainer-avatar :trainer="$trainer" />
                    <span class="rounded-full px-3 py-1 text-xs font-bold {{ $trainer->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $trainer->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                </div>
                <h3 class="mt-5 text-lg font-bold text-slate-900">{{ $trainer->name }}</h3>
                <p class="mt-1 text-sm text-slate-500">{{ $trainer->email }}</p>
                <p class="mt-4 line-clamp-2 text-xs leading-6 text-slate-400">{{ $trainer->bio ?: 'Belum ada profil instruktur.' }}</p>
                <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4"><span class="text-xs text-slate-400">{{ $trainer->schedules_count }} jadwal mengajar</span><div class="flex gap-3"><a href="{{ route('admin.trainers.edit', $trainer) }}" class="text-xs font-bold text-emerald-700">{{ $trainer->is_active ? 'Edit' : 'Aktifkan / Edit' }}</a>@if($trainer->is_active)<form method="POST" action="{{ route('admin.trainers.destroy', $trainer) }}">@csrf @method('DELETE')<button class="text-xs font-bold text-red-600">Nonaktifkan</button></form>@endif</div></div>
            </article>
        @empty
            <p class="col-span-full rounded-2xl border border-dashed border-slate-300 p-12 text-center text-slate-400">Belum ada instruktur.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $trainers->links() }}</div>
@endsection
