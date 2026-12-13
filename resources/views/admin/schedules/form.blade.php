@extends('layouts.app')
@section('title', $schedule->exists ? 'Edit Jadwal' : 'Tambah Jadwal')
@section('heading', $schedule->exists ? 'Edit Jadwal' : 'Tambah Jadwal')
@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-8"><h2 class="text-3xl font-semibold text-slate-900">{{ $schedule->exists ? 'Perbarui jadwal' : 'Buat jadwal baru' }}</h2><p class="mt-2 text-sm text-slate-500">Tetapkan kelas, instruktur, waktu, dan lokasi.</p></div>
        <form method="POST" action="{{ $schedule->exists ? route('admin.schedules.update', $schedule) : route('admin.schedules.store') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @csrf
            @if($schedule->exists) @method('PUT') @endif
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label class="mb-2 block text-sm font-bold">Kelas</label><select name="gym_class_id" required class="w-full rounded-xl border border-slate-200 px-4 py-3"><option value="">Pilih kelas</option>@foreach($classes as $class)<option value="{{ $class->id }}" @selected(old('gym_class_id', $schedule->gym_class_id) == $class->id)>{{ $class->name }}</option>@endforeach</select></div>
                <div><label class="mb-2 block text-sm font-bold">Instruktur</label><select name="trainer_id" required class="w-full rounded-xl border border-slate-200 px-4 py-3"><option value="">Pilih instruktur</option>@foreach($trainers as $trainer)<option value="{{ $trainer->id }}" @selected(old('trainer_id', $schedule->trainer_id) == $trainer->id)>{{ $trainer->name }}</option>@endforeach</select></div>
                <div><label class="mb-2 block text-sm font-bold">Mulai</label><input name="starts_at" type="datetime-local" value="{{ old('starts_at', $schedule->starts_at?->format('Y-m-d\TH:i')) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-3"></div>
                <div><label class="mb-2 block text-sm font-bold">Selesai</label><input name="ends_at" type="datetime-local" value="{{ old('ends_at', $schedule->ends_at?->format('Y-m-d\TH:i')) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-3"></div>
                <div><label class="mb-2 block text-sm font-bold">Lokasi</label><input name="location" value="{{ old('location', $schedule->location ?: 'Studio 1') }}" required class="w-full rounded-xl border border-slate-200 px-4 py-3"></div>
                <div><label class="mb-2 block text-sm font-bold">Kapasitas</label><input name="capacity" type="number" min="1" max="100" value="{{ old('capacity', $schedule->capacity ?: 20) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-3"></div>
                <div class="sm:col-span-2"><label class="mb-2 block text-sm font-bold">Status</label><select name="status" required class="w-full rounded-xl border border-slate-200 px-4 py-3"><option value="scheduled" @selected(old('status', $schedule->status ?: 'scheduled') === 'scheduled')>Scheduled</option><option value="cancelled" @selected(old('status', $schedule->status) === 'cancelled')>Cancelled</option><option value="completed" @selected(old('status', $schedule->status) === 'completed')>Completed</option></select></div>
            </div>
            <div class="mt-8 flex justify-end gap-3"><a href="{{ route('admin.schedules.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-bold text-slate-600">Batal</a><button class="rounded-xl bg-[#102f2b] px-5 py-3 text-sm font-bold text-white">Simpan Jadwal</button></div>
        </form>
    </div>
@endsection
