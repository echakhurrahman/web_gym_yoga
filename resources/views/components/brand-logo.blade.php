@props(['compact' => false, 'light' => false])

<span class="relative grid h-11 w-11 shrink-0 place-items-center overflow-hidden rounded-xl bg-[#dff46b] text-xl font-black text-[#102f2b]">
    <span>R</span>
    <img
        src="{{ asset('images/logoyoga.jpeg') }}"
        alt="Logo Ready to Yoga"
        class="absolute inset-0 h-full w-full object-contain"
        onerror="this.style.display='none'"
    >
</span>
@unless($compact)
    <span class="min-w-0">
        <strong class="block truncate text-lg tracking-tight {{ $light ? 'text-white' : 'text-[#102f2b]' }}">Ready to Yoga</strong>
        <span class="block truncate text-xs {{ $light ? 'text-emerald-100/60' : 'text-slate-400' }}">Move · Breathe · Grow</span>
    </span>
@endunless
