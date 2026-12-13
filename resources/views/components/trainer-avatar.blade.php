@props(['trainer', 'size' => 'h-10 w-10'])

<span class="relative inline-grid {{ $size }} shrink-0 place-items-center overflow-hidden rounded-full bg-emerald-100 font-bold text-emerald-800 ring-2 ring-white/80 shadow-sm">
    <span>{{ strtoupper(substr($trainer->name, 0, 1)) }}</span>
    @if($trainer->avatar_url)
        <img
            src="{{ $trainer->avatar_url }}"
            alt="Foto {{ $trainer->name }}"
            class="absolute inset-0 h-full w-full object-cover"
            onerror="this.style.display='none'"
        >
    @endif
</span>
