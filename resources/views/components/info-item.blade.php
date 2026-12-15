@props([
    'icon' => 'verified',
])

<div {{ $attributes->merge(['class' => 'flex items-center gap-2 text-[10px] font-medium text-primary']) }}>
    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">{{ $icon }}</span>
    <span>{{ $slot }}</span>
</div>
