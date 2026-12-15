@props([
    'name',
    'role',
    'registration',
    'description',
])

<article {{ $attributes->merge(['class' => 'rounded-md bg-white p-3']) }}>
    <h3 class="text-sm font-semibold text-primary">{{ $name }}</h3>
    <p class="mt-1 text-[9px] font-medium leading-tight text-secondary">
        {{ $role }} <span class="text-slate-400">·</span> {{ $registration }}
    </p>
    <p class="mt-2 text-[9px] leading-relaxed text-slate-600">{{ $description }}</p>
</article>
