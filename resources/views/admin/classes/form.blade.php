@extends('layouts.app')
@section('title', $gymClass->exists ? 'Edit Kelas' : 'Tambah Kelas')
@section('heading', $gymClass->exists ? 'Edit Kelas' : 'Tambah Kelas')
@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-8"><h2 class="text-3xl font-semibold text-slate-900">{{ $gymClass->exists ? 'Perbarui kelas' : 'Buat kelas baru' }}</h2><p class="mt-2 text-sm text-slate-500">Lengkapi informasi kelas untuk ditampilkan kepada member.</p></div>
        <form method="POST" action="{{ $gymClass->exists ? route('admin.classes.update', $gymClass) : route('admin.classes.store') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @csrf
            @if($gymClass->exists) @method('PUT') @endif
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2"><label class="mb-2 block text-sm font-bold">Nama kelas</label><input name="name" value="{{ old('name', $gymClass->name) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-emerald-600"></div>
                <div><label class="mb-2 block text-sm font-bold">Kategori</label><select name="category" required class="w-full rounded-xl border border-slate-200 px-4 py-3"><option value="">Pilih kategori</option><option value="Yoga" @selected(old('category', $gymClass->category) === 'Yoga')>Yoga</option><option value="Gym" @selected(old('category', $gymClass->category) === 'Gym')>Gym</option></select></div>
                <div><label class="mb-2 block text-sm font-bold">Level</label><input name="level" value="{{ old('level', $gymClass->level ?: 'All Level') }}" required class="w-full rounded-xl border border-slate-200 px-4 py-3"></div>
                <div><label class="mb-2 block text-sm font-bold">Durasi (menit)</label><input name="duration" type="number" min="15" max="240" value="{{ old('duration', $gymClass->duration ?: 60) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-3"></div>
                <div><label class="mb-2 block text-sm font-bold">Kapasitas</label><input name="capacity" type="number" min="1" max="100" value="{{ old('capacity', $gymClass->capacity ?: 20) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-3"></div>
                <div class="sm:col-span-2"><label class="mb-2 block text-sm font-bold">Deskripsi</label><textarea name="description" rows="4" class="w-full rounded-xl border border-slate-200 px-4 py-3">{{ old('description', $gymClass->description) }}</textarea></div>
                <label class="flex items-center gap-3 sm:col-span-2"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $gymClass->exists ? $gymClass->is_active : true)) class="rounded border-slate-300 text-emerald-700"><span class="text-sm font-semibold">Kelas aktif dan dapat dijadwalkan</span></label>
            </div>
            <div class="mt-8 flex justify-end gap-3"><a href="{{ route('admin.classes.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-bold text-slate-600">Batal</a><button class="rounded-xl bg-[#102f2b] px-5 py-3 text-sm font-bold text-white">Simpan Kelas</button></div>
        </form>
    </div>
@endsection
