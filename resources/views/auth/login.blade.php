@extends('layouts.guest')
@section('title', 'Masuk')
@section('content')
    <p class="text-sm font-bold uppercase tracking-[0.2em] text-emerald-700">Selamat datang kembali</p>
    <h1 class="mt-3 text-4xl font-semibold tracking-tight text-slate-900">Masuk ke akun Anda</h1>
    <p class="mt-3 text-sm text-slate-500">Lanjutkan perjalanan kebugaran dan ketenangan Anda.</p>

    @if($errors->any())
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <label for="email" class="mb-2 block text-sm font-bold text-slate-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100">
        </div>
        <div>
            <label for="password" class="mb-2 block text-sm font-bold text-slate-700">Password</label>
            <input id="password" name="password" type="password" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100">
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-emerald-700">
            Ingat saya
        </label>
        <button class="w-full rounded-xl bg-[#102f2b] px-5 py-3.5 font-bold text-white transition hover:bg-emerald-900">Masuk sekarang</button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-emerald-700 hover:underline">Daftar member</a></p>
    <div class="mt-8 rounded-xl border border-slate-200 bg-white p-4 text-sm leading-6 text-slate-500">
        <p class="font-bold text-slate-700">Belum punya akun?</p>
        <p class="mt-1">Masuk menggunakan akun yang sudah terdaftar, atau <a href="{{ route('register') }}" class="font-bold text-emerald-700 hover:underline">daftar akun member baru</a> jika Anda belum memiliki akun.</p>
    </div>
@endsection
