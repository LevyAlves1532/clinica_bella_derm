<section id="tratamentos" class="bg-[#fbfaf9] px-4 py-12 sm:px-8 sm:py-16 lg:px-12 lg:py-20" aria-labelledby="treatments-title">
    <div class="mx-auto max-w-7xl">
        <header class="mx-auto max-w-2xl text-center">
            <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-secondary">{{ config('data.treatments.subtitle') }}</p>
            <h2 id="treatments-title" class="mt-2 font-display text-3xl leading-tight tracking-[-0.03em] text-primary sm:text-4xl">{{ config('data.treatments.title') }}</h2>
            <p class="mt-2 text-xs leading-relaxed text-slate-500 sm:text-sm">{{ config('data.treatments.description') }}</p>
        </header>

        @if ($procedures->isEmpty())
            <div class="mt-8 rounded-md border border-dashed border-slate-300 bg-white px-6 py-10 text-center text-sm text-slate-500">
                Nenhum procedimento registrado no momento.
            </div>
        @else
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($procedures as $procedure)
                    @component('components.treatment-card', [
                        'icon' => $procedure->icon,
                        'title' => $procedure->name,
                        'description' => $procedure->short_description,
                        'badge' => $procedure->is_emphasis ? 'Carro-chefe' : null,
                        'featured' => $procedure->is_emphasis,
                    ])
                    @endcomponent
                @endforeach
            </div>
        @endif
    </div>
</section>
