@extends('layouts.app')
@section('title', $trainer->exists ? 'Edit Instruktur' : 'Tambah Instruktur')
@section('heading', $trainer->exists ? 'Edit Instruktur' : 'Tambah Instruktur')
@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-8"><h2 class="text-3xl font-semibold text-slate-900">{{ $trainer->exists ? 'Perbarui instruktur' : 'Tambah instruktur baru' }}</h2><p class="mt-2 text-sm text-slate-500">Akun instruktur dapat mengakses jadwal mengajar dan daftar peserta.</p></div>
        <form method="POST" action="{{ $trainer->exists ? route('admin.trainers.update', $trainer) : route('admin.trainers.store') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @csrf
            @if($trainer->exists) @method('PUT') @endif
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label class="mb-2 block text-sm font-bold">Nama lengkap</label><input name="name" value="{{ old('name', $trainer->name) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-3"></div>
                <div><label class="mb-2 block text-sm font-bold">Email</label><input name="email" type="email" value="{{ old('email', $trainer->email) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-3"></div>
                <div><label class="mb-2 block text-sm font-bold">Nomor telepon</label><input name="phone" value="{{ old('phone', $trainer->phone) }}" class="w-full rounded-xl border border-slate-200 px-4 py-3"></div>
                <div><label class="mb-2 block text-sm font-bold">Password {{ $trainer->exists ? '(kosongkan jika tidak diubah)' : '' }}</label><input name="password" type="password" @required(!$trainer->exists) class="w-full rounded-xl border border-slate-200 px-4 py-3"></div>
                <div class="sm:col-span-2">
                    <label for="avatar" class="mb-2 block text-sm font-bold">Foto instruktur</label>
                    <select id="avatar" name="avatar" class="w-full rounded-xl border border-slate-200 px-4 py-3">
                        <option value="images/yogacwe.jpeg" @selected(old('avatar', $trainer->avatar ?: 'images/yogacwe.jpeg') === 'images/yogacwe.jpeg')>Instruktur wanita</option>
                        <option value="images/yogacwo.jpeg" @selected(old('avatar', $trainer->avatar) === 'images/yogacwo.jpeg')>Instruktur pria</option>
                    </select>
                </div>
                <div class="sm:col-span-2"><label class="mb-2 block text-sm font-bold">Profil / spesialisasi</label><textarea name="bio" rows="4" class="w-full rounded-xl border border-slate-200 px-4 py-3">{{ old('bio', $trainer->bio) }}</textarea></div>
                @if($trainer->exists)<label class="flex items-center gap-3 sm:col-span-2"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $trainer->is_active)) class="rounded text-emerald-700"><span class="text-sm font-semibold">Akun instruktur aktif</span></label>@endif
            </div>
            <div class="mt-8 flex justify-end gap-3"><a href="{{ route('admin.trainers.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-bold text-slate-600">Batal</a><button class="rounded-xl bg-[#102f2b] px-5 py-3 text-sm font-bold text-white">Simpan Instruktur</button></div>
        </form>
    </div>
@endsection
