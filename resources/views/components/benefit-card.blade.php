@props([
    'icon' => 'verified',
    'title',
    'description',
])

<article {{ $attributes->merge(['class' => 'rounded-md bg-white p-5 shadow-sm']) }}>
    <span class="flex size-9 items-center justify-center rounded-full bg-[#e5eeec] text-primary">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $icon }}</span>
    </span>

    <h3 class="mt-4 text-base font-semibold text-primary">{{ $title }}</h3>
    <p class="mt-2 text-xs leading-relaxed text-slate-600">{{ $description }}</p>
</article>
