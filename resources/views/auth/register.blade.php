@extends('layouts.guest')
@section('title', 'Daftar Member')
@section('content')
    <p class="text-sm font-bold uppercase tracking-[0.2em] text-emerald-700">Mulai perjalananmu</p>
    <h1 class="mt-3 text-4xl font-semibold tracking-tight text-slate-900">Buat akun member</h1>
    <p class="mt-3 text-sm text-slate-500">Daftar gratis dan booking kelas favorit Anda.</p>

    @if($errors->any())
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-4">
        @csrf
        <div>
            <label for="name" class="mb-2 block text-sm font-bold text-slate-700">Nama lengkap</label>
            <input id="name" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100">
        </div>
        <div>
            <label for="email" class="mb-2 block text-sm font-bold text-slate-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100">
        </div>
        <div>
            <label for="phone" class="mb-2 block text-sm font-bold text-slate-700">Nomor telepon <span class="font-normal text-slate-400">(opsional)</span></label>
            <input id="phone" name="phone" value="{{ old('phone') }}" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100">
        </div>
        <div>
            <label for="password" class="mb-2 block text-sm font-bold text-slate-700">Password</label>
            <input id="password" name="password" type="password" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100">
        </div>
        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-bold text-slate-700">Konfirmasi password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100">
        </div>
        <button class="w-full rounded-xl bg-[#102f2b] px-5 py-3.5 font-bold text-white transition hover:bg-emerald-900">Buat akun</button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-emerald-700 hover:underline">Masuk</a></p>
@endsection
