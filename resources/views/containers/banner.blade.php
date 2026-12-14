<section class="bg-[#d9d0c6] px-4 py-8 sm:px-8 sm:py-12 lg:px-12 lg:py-16" aria-labelledby="banner-title">
    <div class="mx-auto grid max-w-7xl items-center gap-8 lg:grid-cols-[minmax(0,1fr)_minmax(360px,1fr)] lg:gap-16">
        <div class="max-w-xl">
            @component('components.tag')
                Vila Madalena, SP · 4 anos de excelência
            @endcomponent

            <h1 id="banner-title" class="mt-5 max-w-lg font-display text-4xl leading-[0.95] tracking-[-0.04em] text-primary sm:text-5xl lg:text-6xl">
                Sua pele nas mãos<br>
                de <em class="text-secondary">especialistas</em>
            </h1>

            <p class="mt-5 max-w-md text-xs leading-relaxed text-slate-700 sm:text-sm">
                Protocolos personalizados conduzidos por biomédica esteta e fisioterapeuta dermatofuncional com registros ativos. Atendimento reservado, sem pacotes fechados e retorno via WhatsApp em até 2 horas.
            </p>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                @component('components.button', [
                    'href' => '#agendamento'
                ])
                    <span class="material-symbols-outlined" style="font-size: 20px" aria-hidden="true">
                        chat
                    </span>
                    Agendar avaliação
                @endcomponent
                @component('components.button', [
                    'href' => '#tratamentos',
                    'variant' => 'secondary',
                ])
                    Conhecer tratamentos
                @endcomponent
            </div>
        </div>

        <div class="flex min-h-72 items-center justify-center rounded-lg border border-dashed border-primary/30 bg-[#cfc5ba] p-6 sm:min-h-96 lg:min-h-[30rem]">
            <div class="text-center text-primary/60">
                <svg class="mx-auto size-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true">
                    <rect x="3" y="3" width="18" height="18" rx="2" />
                    <circle cx="8.5" cy="8.5" r="1.5" />
                    <path d="m21 15-5-5L5 21" />
                </svg>
                <p class="mt-3 text-xs font-semibold">Imagem da especialista</p>
                <p class="mt-1 text-[10px]">Área reservada para a imagem do banner</p>
            </div>
        </div>
    </div>
</section>
