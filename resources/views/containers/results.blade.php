<section id="resultados" class="bg-white px-4 py-12 sm:px-8 sm:py-16 lg:px-12 lg:py-20" aria-labelledby="results-title" data-results-carousel>
    <div class="mx-auto w-full max-w-7xl">
        <div class="flex items-end justify-between gap-6">
            <header>
                <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-secondary">
                    {{ config('data.results.subtitle') }}
                </p>
                <h2 id="results-title" class="mt-3 font-display text-3xl leading-tight tracking-[-0.03em] text-primary sm:text-4xl">
                    {{ config('data.results.title') }}
                </h2>
            </header>
            <div class="hidden gap-2 sm:flex">
                <button type="button" class="grid size-9 place-items-center rounded-full border border-slate-300 text-primary transition-colors hover:bg-slate-100" data-carousel-prev aria-label="Resultado anterior">‹</button>
                <button type="button" class="grid size-9 place-items-center rounded-full border border-slate-300 text-primary transition-colors hover:bg-slate-100" data-carousel-next aria-label="Próximo resultado">›</button>
            </div>
        </div>

        <div class="mt-7 overflow-hidden" data-carousel-viewport>
            <div class="flex" data-carousel-container>
                @foreach (config('data.results.items') as $result)
                    <div class="min-w-0 flex-[0_0_100%] pr-1 sm:pr-0">
                        @component('components.result-card', $result)
                        @endcomponent
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-5 flex items-center justify-center gap-2" data-carousel-dots>
            @foreach (config('data.results.items') as $index => $result)
                <button type="button" class="size-2 rounded-full bg-slate-300 transition-all aria-current:w-5 aria-current:bg-primary" data-carousel-dot="{{ $index }}" aria-label="Ir para o resultado {{ $index + 1 }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}"></button>
            @endforeach
        </div>
    </div>
</section>
