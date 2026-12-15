@extends('layouts.app')
@section('title', 'Profil Trainer')
@section('heading', 'Kenali Trainer Kami')
@section('content')
<div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">@forelse($trainers as $trainer)<article class="rounded-2xl border bg-white p-6">
<x-trainer-avatar :trainer="$trainer"/><h2 class="mt-4 text-xl font-bold">{{ $trainer->name }}</h2><p class="mt-1 text-sm text-slate-500">{{ $trainer->trainerProfile?->specialization ?: 'Trainer' }}</p>
<p class="mt-3 text-sm">★ {{ number_format($trainer->trainer_reviews_avg_rating ?? 0, 1) }} / 5</p><a class="mt-4 inline-block font-bold text-emerald-700" href="{{ route('trainers.show', $trainer) }}">Lihat profil →</a></article>
@empty<p class="col-span-full text-slate-500">Belum ada trainer aktif.</p>@endforelse</div><div class="mt-6">{{ $trainers->links() }}</div>
@endsection
