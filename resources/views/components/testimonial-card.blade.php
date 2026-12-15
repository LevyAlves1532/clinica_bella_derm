@props([
    'quote',
    'name',
    'treatment',
])

<article {{ $attributes->merge(['class' => 'flex min-h-56 flex-col rounded-md bg-white p-5 shadow-sm']) }}>
    <div class="flex gap-0.5 text-sm tracking-wide text-secondary" aria-label="5 estrelas">★★★★★</div>
    <blockquote class="mt-3 text-xs leading-relaxed text-slate-600">“{{ $quote }}”</blockquote>
    <footer class="mt-auto border-t border-slate-200 pt-3">
        <p class="text-xs font-semibold text-primary">{{ $name }}</p>
        <p class="mt-1 text-[9px] text-secondary">{{ $treatment }}</p>
    </footer>
</article>
