@extends('layouts.app')
@section('title', $plan->exists ? 'Edit Paket' : 'Tambah Paket')
@section('heading', $plan->exists ? 'Edit Paket' : 'Tambah Paket')
@section('content')
<form method="POST" action="{{ $plan->exists ? route('admin.plans.update',$plan) : route('admin.plans.store') }}" class="mx-auto max-w-2xl space-y-5 rounded-2xl border bg-white p-6">@csrf @if($plan->exists) @method('PUT') @endif
<div><label class="mb-2 block text-sm font-bold">Nama paket</label><input name="name" value="{{ old('name',$plan->name) }}" required class="w-full rounded-xl border p-3"></div>
<div><label class="mb-2 block text-sm font-bold">Durasi (hari)</label><input type="number" min="1" name="duration_days" value="{{ old('duration_days',$plan->duration_days) }}" required class="w-full rounded-xl border p-3"></div>
<div><label class="mb-2 block text-sm font-bold">Waktu jadwal</label><input type="time" name="schedule_time" value="{{ old('schedule_time', $plan->schedule_time ? substr($plan->schedule_time,0,5) : '') }}" required class="w-full rounded-xl border p-3"></div>
<div><label class="mb-2 block text-sm font-bold">Harga (Rp)</label><input type="number" min="0" step="1000" name="price" value="{{ old('price',$plan->price) }}" required class="w-full rounded-xl border p-3"></div>
<div><label class="mb-2 block text-sm font-bold">Deskripsi</label><textarea name="description" class="w-full rounded-xl border p-3">{{ old('description',$plan->description) }}</textarea></div>
<div><label class="mb-2 block text-sm font-bold">Rincian pelatihan & fasilitas (satu item per baris)</label><textarea name="features_text" rows="6" class="w-full rounded-xl border p-3">{{ old('features_text', implode("\n", $plan->features ?? [])) }}</textarea></div>
<input type="hidden" name="is_active" value="0"><label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$plan->exists ? $plan->is_active : true))> Paket aktif</label><button class="rounded-xl bg-[#102f2b] px-5 py-3 font-bold text-white">Simpan</button>
</form>
@endsection
