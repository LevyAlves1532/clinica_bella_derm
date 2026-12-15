<section id="diferenciais" class="bg-[#eef1f2] px-4 py-12 sm:px-8 sm:py-16 lg:px-12 lg:py-20" aria-labelledby="benefits-title">
    <div class="mx-auto w-full max-w-7xl">
        <header class="max-w-xl">
            <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-secondary">
                {{ config('data.benefits.subtitle') }}
            </p>
            <h2 id="benefits-title" class="mt-3 font-display text-3xl leading-[1.05] tracking-[-0.03em] text-primary sm:text-4xl">
                {!! config('data.benefits.title') !!}
            </h2>
        </header>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach (config('data.benefits.items') as $benefit)
                @component('components.benefit-card', $benefit)
                @endcomponent
            @endforeach
        </div>
    </div>
</section>
