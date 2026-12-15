<section class="bg-[#e4eceb]" aria-labelledby="about-title">
    <div class="mb-8 border-b border-primary/10 p-4 sm:px-8lg:px-12">
        <div class="mx-auto max-w-7xl grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @component('components.info-item', [
                'icon' => 'verified',
            ])
                Biomédica com CRM visível
            @endcomponent
            @component('components.info-item', [
                'icon' => 'tune',
            ])
                Protocolos 100% personalizados
            @endcomponent
            @component('components.info-item', [
                'icon' => 'lock',
            ])
                Ambiente climatizado e reservado
            @endcomponent
            @component('components.info-item', [
                'icon' => 'schedule',
            ])
                Agendamento em até 2h no WhatsApp
            @endcomponent
        </div>
    </div>

    <div class="px-4 sm:px-8lg:px-12">
        <div class="mx-auto max-w-7xl py-10 sm:py-14 lg:py-20">
            <div class="grid items-center gap-10 lg:grid-cols-[minmax(320px,1fr)_minmax(0,1.55fr)] lg:gap-16">
                <div class="relative mx-auto min-h-80 w-full max-w-xl sm:min-h-104">
                    <div class="absolute left-0 top-0 h-[78%] w-[62%] rounded-md border-2 border-white bg-[#c9c0b4] shadow-sm">
                        <div class="flex h-full items-end justify-center bg-[linear-gradient(145deg,#b4a18a,#eee5d9_58%,#89735f)] pb-5 text-center text-[9px] font-medium text-white/80">Imagem da equipe</div>
                    </div>
                    <div class="absolute bottom-0 right-0 h-[62%] w-[54%] rounded-md border-2 border-white bg-[#b9c1bd] shadow-lg">
                        <div class="flex h-full items-end justify-center bg-[linear-gradient(145deg,#eee9df,#c6d0cf_52%,#68736f)] pb-5 text-center text-[9px] font-medium text-white/80">Imagem do atendimento</div>
                    </div>
                </div>

                <div>
                    <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-secondary">Sobre a Belle Vie</p>
                    <h2 id="about-title" class="mt-2 max-w-2xl font-display text-3xl leading-[1.05] tracking-[-0.035em] text-primary sm:text-4xl lg:text-5xl">
                        Ciência, discrição e<br>
                        acolhimento em cada <em class="text-secondary">detalhe.</em>
                    </h2>
                    <p class="mt-3 max-w-2xl text-xs leading-relaxed text-primary/85 sm:text-sm">Nossa missão é oferecer estética avançada ética e individualizada, unindo rigor técnico e sensibilidade para entregar resultados naturais sem pressa e sem fórmulas prontas.</p>
                    <p class="mt-2 max-w-2xl text-xs leading-relaxed text-slate-600">Há 4 anos na Vila Madalena, nossa equipe reúne duas sócias especialistas, duas esteticistas e recepção dedicada para atender você com total privacidade.</p>

                    <div class="mt-6 grid gap-3 sm:grid-cols-2">
                        @component('components.profile-card', [
                            'name' => 'Dra. Camila Nogueira',
                            'role' => 'Biomédica Esteta',
                            'registration' => 'CRBM-1 48.219',
                            'description' => 'Especialista em harmonização facial natural, bioestimuladores de colágeno e manejo clínico de melasma.',
                        ])
                        @endcomponent
                        @component('components.profile-card', [
                            'name' => 'Dra. Renata Vasconcelos',
                            'role' => 'Fisioterapeuta',
                            'registration' => 'CREFITO-3 214.890-F',
                            'description' => 'Fisioterapeuta dermatofuncional focada em protocolos corporais, criolipólise, laser e saúde cutânea.',
                        ])
                        @endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
