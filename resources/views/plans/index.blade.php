@extends('layouts.app')
@section('title', 'Paket Langganan')
@section('heading', 'Paket Langganan')
@section('content')
<div class="mb-8 flex flex-wrap items-end justify-between gap-3">
    <div><h2 class="text-3xl font-semibold text-slate-900">Pilih paket latihan</h2><p class="mt-2 text-sm text-slate-500">Pilih program yang sesuai dengan target dan jadwal Anda.</p></div>
    @auth @if(auth()->user()->isMember())<a href="{{ route('member.subscriptions.index') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700">Langganan Saya</a>@endif @endauth
</div>
<div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
    @forelse($plans as $plan)
        <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between"><h3 class="text-2xl font-bold text-slate-900">{{ $plan->name }}</h3><span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-800">{{ $plan->duration_days }} hari</span></div>
            <p class="mt-4 text-3xl font-bold text-emerald-800">Rp {{ number_format($plan->price, 0, ',', '.') }}</p>
            <p class="mt-2 text-sm text-slate-500">Akses kelas mulai pukul {{ substr($plan->schedule_time, 0, 5) }} selama {{ $plan->duration_days }} hari.</p>
            @if($plan->description)<p class="mt-4 text-sm leading-6 text-slate-600">{{ $plan->description }}</p>@endif
            <div class="mt-5 flex-1 border-t border-slate-100 pt-4"><h4 class="text-sm font-bold text-slate-800">Rincian pelatihan & fasilitas</h4>
                @if($plan->features)<ul class="mt-3 space-y-2">@foreach($plan->features as $feature)<li class="flex gap-2 text-sm text-slate-600"><span class="font-bold text-emerald-700">✓</span><span>{{ $feature }}</span></li>@endforeach</ul>@else<p class="mt-2 text-sm text-slate-500">Rincian paket belum tersedia.</p>@endif
            </div>
            <div class="mt-6">
                @auth
                    @if(auth()->user()->isMember())
                        @if($hasPendingOrActive ?? false)
                            <a href="{{ route('member.subscriptions.index') }}" class="block rounded-xl bg-slate-100 px-4 py-3 text-center text-sm font-bold text-slate-600">Lihat status langganan</a>
                        @else
                            <form method="POST" action="{{ route('member.subscriptions.apply', $plan) }}">@csrf<button class="w-full rounded-xl bg-[#102f2b] px-4 py-3 text-sm font-bold text-white">Ajukan Paket Ini</button></form>
                        @endif
                    @endif
                @else
                    <a href="{{ route('login') }}" class="block rounded-xl bg-[#102f2b] px-4 py-3 text-center text-sm font-bold text-white">Masuk untuk Berlangganan</a>
                @endauth
            </div>
        </article>
    @empty
        <p class="col-span-full rounded-2xl border border-dashed border-slate-300 p-10 text-center text-slate-500">Belum ada paket aktif.</p>
    @endforelse
</div>
@if(isset($subscriptions))
    <section class="mt-12 rounded-2xl border border-slate-200 bg-white p-6">
        <h3 class="text-xl font-bold text-slate-900">Status & riwayat langganan</h3>
        <div class="mt-4 overflow-x-auto"><table class="w-full text-left text-sm"><thead class="text-xs uppercase text-slate-400"><tr><th class="py-3 pr-4">Paket</th><th class="py-3 pr-4">Diajukan</th><th class="py-3 pr-4">Status</th><th class="py-3 pr-4">Periode aktif</th></tr></thead><tbody class="divide-y divide-slate-100">
            @forelse($subscriptions as $subscription)<tr><td class="py-4 pr-4 font-semibold">{{ $subscription->plan->name }}</td><td class="py-4 pr-4">{{ $subscription->applied_at->translatedFormat('d M Y') }}</td><td class="py-4 pr-4"><span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold">{{ ['pending' => 'Menunggu konfirmasi', 'active' => 'Aktif', 'rejected' => 'Ditolak', 'expired' => 'Kedaluwarsa'][$subscription->status] ?? $subscription->status }}</span></td><td class="py-4 pr-4">@if($subscription->starts_at){{ $subscription->starts_at->translatedFormat('d M Y') }} – {{ $subscription->ends_at?->translatedFormat('d M Y') }}@else—@endif</td></tr>
            @empty<tr><td colspan="4" class="py-8 text-center text-slate-500">Belum ada pengajuan langganan.</td></tr>@endforelse
        </tbody></table></div><div class="mt-4">{{ $subscriptions->links() }}</div>
    </section>
@endif
@endsection
