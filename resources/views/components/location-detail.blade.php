@props([
    'icon' => 'location_on',
    'title',
    'details' => [],
])

<div class="flex items-start gap-3">
    <span class="material-symbols-outlined mt-0.5 text-lg text-secondary" aria-hidden="true">{{ $icon }}</span>
    <div>
        <h3 class="text-xs font-semibold text-white">{{ $title }}</h3>
        @foreach ($details as $detail)
            <p class="mt-1 text-[10px] leading-relaxed text-slate-300">{{ $detail }}</p>
        @endforeach
    </div>
</div>
