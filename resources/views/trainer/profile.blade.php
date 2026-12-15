@extends('layouts.app')
@section('title', 'Profil Trainer')
@section('heading', 'Profil Trainer')
@section('content')
<div class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
<form method="POST" action="{{ route('trainer.profile.update') }}" enctype="multipart/form-data" class="grid gap-5 sm:grid-cols-2">@csrf @method('PUT')
<div class="flex items-center gap-4 sm:col-span-2"><x-trainer-avatar :trainer="auth()->user()" size="h-16 w-16"/><div><p class="font-bold">{{ auth()->user()->name }}</p><p class="text-sm text-slate-500">Kelola informasi akun dan profil mengajar Anda.</p></div></div>
<div><label class="mb-2 block text-sm font-bold">Nama lengkap</label><input name="name" value="{{ old('name', auth()->user()->name) }}" required class="w-full rounded-xl border p-3"></div>
<div><label class="mb-2 block text-sm font-bold">Email</label><input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="w-full rounded-xl border p-3"></div>
<div><label class="mb-2 block text-sm font-bold">Telepon</label><input name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="w-full rounded-xl border p-3"></div>
<div><label class="mb-2 block text-sm font-bold">Foto profil (JPG, PNG, atau WEBP; maks. 3 MB)</label><input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="w-full rounded-xl border p-3"></div>
<div class="sm:col-span-2"><label class="mb-2 block text-sm font-bold">Sertifikat keahlian (PDF, JPG, atau PNG; maks. 5 MB)</label><input type="file" name="certificate" accept="application/pdf,image/jpeg,image/png" class="w-full rounded-xl border p-3">@if(auth()->user()->certificate_url)<div class="mt-2 flex gap-4"><a class="text-sm font-bold text-emerald-700" href="{{ auth()->user()->certificate_url }}" target="_blank" rel="noopener">Lihat sertifikat</a><a class="text-sm font-bold text-emerald-700" href="{{ route('profile.certificate', ['download' => 1]) }}">Unduh</a></div>@endif</div>
<div class="border-t border-slate-200 pt-5 sm:col-span-2"><h2 class="font-bold">Profil mengajar</h2></div>
<div><label class="mb-2 block text-sm font-bold">Spesialisasi</label><input name="specialization" value="{{ old('specialization', $profile->specialization) }}" class="w-full rounded-xl border p-3"></div>
<div><label class="mb-2 block text-sm font-bold">Pengalaman (tahun)</label><input type="number" min="0" max="80" name="experience_years" value="{{ old('experience_years', $profile->experience_years ?? 0) }}" required class="w-full rounded-xl border p-3"></div>
<div><label class="mb-2 block text-sm font-bold">Sertifikasi</label><input name="certification" value="{{ old('certification', $profile->certification) }}" class="w-full rounded-xl border p-3"></div>
<div><label class="mb-2 block text-sm font-bold">Status ketersediaan</label><select name="availability_status" class="w-full rounded-xl border p-3"><option value="available" @selected(old('availability_status', $profile->availability_status ?? 'available') === 'available')>Tersedia</option><option value="full" @selected(old('availability_status', $profile->availability_status) === 'full')>Penuh</option><option value="leave" @selected(old('availability_status', $profile->availability_status) === 'leave')>Cuti</option></select></div>
<div class="sm:col-span-2"><label class="mb-2 block text-sm font-bold">Bio</label><textarea name="bio" rows="5" class="w-full rounded-xl border p-3">{{ old('bio', $profile->bio) }}</textarea></div>
<div class="border-t border-slate-200 pt-5 sm:col-span-2"><h2 class="font-bold">Ganti password</h2><p class="mt-1 text-sm text-slate-500">Isi ketiga kolom password untuk mengganti password.</p></div>
<div><label class="mb-2 block text-sm font-bold">Password saat ini</label><input type="password" name="current_password" autocomplete="current-password" class="w-full rounded-xl border p-3"></div>
<div><label class="mb-2 block text-sm font-bold">Password baru</label><input type="password" name="password" autocomplete="new-password" class="w-full rounded-xl border p-3"></div>
<div><label class="mb-2 block text-sm font-bold">Konfirmasi password baru</label><input type="password" name="password_confirmation" autocomplete="new-password" class="w-full rounded-xl border p-3"></div>
<div class="sm:col-span-2"><button class="rounded-xl bg-[#102f2b] px-5 py-3 font-bold text-white">Simpan Profil</button></div>
</form></div>
@endsection
