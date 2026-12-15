@extends('layouts.app')
@section('title', 'Live Chat')
@section('heading', 'Live Chat')
@section('content')
<div id="chat-app"
     data-contact-id="{{ $activeContact?->id ?? '' }}"
     data-current-user-id="{{ auth()->id() }}"
     data-messages-url-template="{{ route('chat.messages.index', ['user' => '__USER__']) }}"
     data-send-url-template="{{ route('chat.messages.store', ['user' => '__USER__']) }}"
     class="grid h-[calc(100vh-12rem)] min-h-[34rem] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:grid-cols-[18rem_minmax(0,1fr)]">
    <aside class="flex min-h-0 flex-col border-b border-slate-200 md:border-b-0 md:border-r">
        <div class="border-b border-slate-100 p-5"><h2 class="font-bold text-slate-900">Percakapan</h2><p class="mt-1 text-xs text-slate-500">Pilih pengguna untuk memulai chat.</p></div>
        <div class="min-h-0 flex-1 overflow-y-auto">
            @forelse($contacts as $contact)
                <a href="{{ route('chat.conversation', $contact) }}" class="flex items-center gap-3 border-b border-slate-100 px-4 py-3 hover:bg-slate-50 {{ $activeContact?->id === $contact->id ? 'bg-emerald-50' : '' }}">
                    <x-trainer-avatar :trainer="$contact" size="h-11 w-11" />
                    <span class="min-w-0 flex-1"><span class="block truncate text-sm font-bold text-slate-800">{{ $contact->name }}</span><span class="text-xs capitalize text-slate-500">{{ $contact->role }}</span></span>
                    @if($contact->unread_messages_count)<span class="grid h-6 min-w-6 place-items-center rounded-full bg-emerald-700 px-1.5 text-xs font-bold text-white">{{ $contact->unread_messages_count }}</span>@endif
                </a>
            @empty
                <p class="p-5 text-sm text-slate-500">Belum ada pengguna aktif yang dapat dihubungi.</p>
            @endforelse
        </div>
    </aside>

    <section class="flex min-h-0 flex-col">
        @if($activeContact)
            <header class="flex items-center gap-3 border-b border-slate-200 px-5 py-4">
                <x-trainer-avatar :trainer="$activeContact" size="h-11 w-11" />
                <div><h2 class="font-bold text-slate-900">{{ $activeContact->name }}</h2><p class="text-xs capitalize text-slate-500">{{ $activeContact->role }}</p></div>
            </header>
            <div id="chat-messages" role="log" aria-live="polite" aria-relevant="additions" class="min-h-0 flex-1 space-y-4 overflow-y-auto bg-slate-50 p-4 sm:p-6">
                <p id="chat-loading" class="text-center text-sm text-slate-500">Memuat pesan...</p>
            </div>
            <div id="chat-error" role="alert" class="hidden border-t border-red-200 bg-red-50 px-4 py-2 text-sm text-red-700"></div>
            <form id="chat-form" method="POST" action="{{ route('chat.messages.store', $activeContact) }}" class="flex items-end gap-3 border-t border-slate-200 bg-white p-4">
                @csrf
                <label class="sr-only" for="chat-message-input">Pesan</label>
                <textarea id="chat-message-input" name="message" rows="2" maxlength="4000" required placeholder="Tulis pesan..." class="min-h-12 max-h-36 flex-1 resize-y rounded-xl border border-slate-200 p-3 text-sm"></textarea>
                <button id="chat-send-button" class="rounded-xl bg-[#102f2b] px-5 py-3 text-sm font-bold text-white disabled:opacity-50">Kirim</button>
            </form>
        @else
            <div class="grid flex-1 place-items-center bg-slate-50 p-8 text-center"><div><div class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-emerald-50 text-2xl text-emerald-700">✉</div><h2 class="mt-4 text-lg font-bold text-slate-900">Pilih percakapan</h2><p class="mt-2 text-sm text-slate-500">Pesan baru akan muncul di sini secara otomatis.</p></div></div>
        @endif
    </section>
</div>
@endsection
