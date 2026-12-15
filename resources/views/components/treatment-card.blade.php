@props([
    'icon' => 'spa',
    'title',
    'description',
    'badge' => null,
    'featured' => false,
])

@php
    $backgroundClass = $featured ? 'bg-[#e1eae8]' : 'bg-[#fbfaf9]';
@endphp

<article {{ $attributes->merge(['class' => "group flex min-h-56 flex-col rounded-md border border-slate-300 p-4 transition-shadow hover:shadow-md $backgroundClass"]) }}>
    <div class="flex items-start justify-between gap-3">
        <span class="material-symbols-outlined text-xl text-secondary" aria-hidden="true">{{ $icon }}</span>
        @if ($badge)
            <span class="rounded-full bg-[#f6e7e1] px-2 py-1 text-[8px] font-semibold text-secondary">{{ $badge }}</span>
        @endif
    </div>

    <h3 class="mt-3 font-display text-lg leading-tight text-primary">{{ $title }}</h3>
    <p class="mt-2 text-[10px] leading-relaxed text-slate-600">{{ $description }}</p>

    <a href="#agendamento" class="mt-auto inline-flex w-fit items-center gap-1 pt-5 text-[10px] font-semibold text-primary transition-colors hover:text-secondary">
        Saiba mais <span aria-hidden="true">→</span>
    </a>
</article>
