@props(['icon' => true])

<span {{ $attributes->merge(['class' => 'inline-flex w-fit items-center gap-1.5 rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[9px] font-semibold tracking-wide text-slate-700 shadow-sm']) }}>
    @if ($icon)
        <span class="text-[8px] tracking-[-2px] text-secondary" aria-hidden="true">★★★★★</span>
    @endif

    {{ $slot }}
</span>
