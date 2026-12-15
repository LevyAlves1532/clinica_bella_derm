<section id="depoimentos" class="bg-white px-4 py-12 sm:px-8 sm:py-16 lg:px-12 lg:py-20" aria-labelledby="testimonials-title">
    <div class="mx-auto w-full max-w-7xl rounded-lg bg-[#fbece7] p-6 sm:p-8 lg:p-10">
        <div class="grid gap-8 lg:grid-cols-[minmax(220px,0.85fr)_minmax(0,2.15fr)] lg:items-center lg:gap-12">
            <header class="max-w-xs">
                <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-secondary">
                    {{ config('data.testimonials.subtitle') }}
                </p>
                <h2 id="testimonials-title" class="mt-3 font-display text-3xl leading-[1.05] tracking-[-0.03em] text-primary sm:text-4xl">
                    {!! config('data.testimonials.title') !!}
                </h2>
                <p class="mt-4 text-xs leading-relaxed text-slate-600">
                    {{ config('data.testimonials.text') }}
                </p>
            </header>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach (config('data.testimonials.items') as $testimonial)
                    @component('components.testimonial-card', $testimonial)
                    @endcomponent
                @endforeach
            </div>
        </div>
    </div>
</section>
