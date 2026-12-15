@extends('layouts.app')
@section('title', 'Profil Saya')
@section('heading', 'Profil Saya')
@section('content')
<div class="mx-auto max-w-2xl rounded-2xl border border-slate-200 bg-white p-6">
    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">@csrf @method('PUT')
        <div class="flex items-center gap-4"><x-trainer-avatar :trainer="$user" size="h-16 w-16"/><div><p class="font-bold">{{ $user->name }}</p><p class="text-sm text-slate-500">{{ ucfirst($user->role) }}</p></div></div>
        <div><label class="mb-2 block text-sm font-bold">Nama</label><input name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border p-3"></div>
        <div><label class="mb-2 block text-sm font-bold">Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border p-3"></div>
        <div><label class="mb-2 block text-sm font-bold">Telepon</label><input name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-xl border p-3"></div>
        <div><label class="mb-2 block text-sm font-bold">Foto profil (JPG, PNG, atau WEBP; maks. 3 MB)</label><input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="w-full rounded-xl border p-3"></div>
        <div><label class="mb-2 block text-sm font-bold">Sertifikat keahlian (PDF, JPG, atau PNG; maks. 5 MB)</label><input type="file" name="certificate" accept="application/pdf,image/jpeg,image/png" class="w-full rounded-xl border p-3">@if($user->certificate_url)<div class="mt-2 flex gap-4"><a class="text-sm font-bold text-emerald-700" href="{{ $user->certificate_url }}" target="_blank" rel="noopener">Lihat sertifikat</a><a class="text-sm font-bold text-emerald-700" href="{{ route('profile.certificate', ['download' => 1]) }}">Unduh</a></div>@endif</div>
        <div class="border-t border-slate-200 pt-5"><h2 class="font-bold">Ganti password</h2><p class="mt-1 text-sm text-slate-500">Kosongkan jika tidak ingin mengganti password.</p></div>
        <div><label class="mb-2 block text-sm font-bold">Password saat ini</label><input type="password" name="current_password" autocomplete="current-password" class="w-full rounded-xl border p-3"></div>
        <div><label class="mb-2 block text-sm font-bold">Password baru</label><input type="password" name="password" autocomplete="new-password" class="w-full rounded-xl border p-3"></div>
        <div><label class="mb-2 block text-sm font-bold">Konfirmasi password baru</label><input type="password" name="password_confirmation" autocomplete="new-password" class="w-full rounded-xl border p-3"></div>
        <button class="rounded-xl bg-[#102f2b] px-5 py-3 font-bold text-white">Simpan Profil</button>
    </form>
</div>
@endsection
