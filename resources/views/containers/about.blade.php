<section id="sobre" class="bg-[#e4eceb]" aria-labelledby="about-title">
    <div id="diferenciais" class="mb-8 border-b border-primary/10 p-4 sm:px-8lg:px-12">
        <div class="mx-auto max-w-7xl grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @foreach (config('data.about.infos') as $info)
                @component('components.info-item', [
                    'icon' => $info['icon'],
                ])
                    {{ $info['label'] }}
                @endcomponent
            @endforeach
        </div>
    </div>

    <div class="px-4 sm:px-8lg:px-12">
        <div class="mx-auto max-w-7xl py-10 sm:py-14 lg:py-20">
            <div class="grid items-center gap-10 lg:grid-cols-[minmax(320px,1fr)_minmax(0,1.55fr)] lg:gap-16">
                <div class="relative mx-auto min-h-80 w-full max-w-xl sm:min-h-104">
                    <div class="absolute left-0 top-0 h-[78%] w-[62%] rounded-md border-2 border-white bg-[#c9c0b4] shadow-sm">
                        @if (!empty(config('data.about.images.first')))
                            <img
                                src="{{ asset(config('data.about.images.first')) }}"
                                alt="Equipe por trás da Clínica Bella Derm"
                                class="h-full w-full object-cover"
                            />
                        @else
                            <div class="flex h-full items-end justify-center bg-[linear-gradient(145deg,#b4a18a,#eee5d9_58%,#89735f)] pb-5 text-center text-[9px] font-medium text-white/80">Imagem da equipe</div>
                        @endif
                    </div>
                    <div class="absolute bottom-0 right-0 h-[62%] w-[54%] rounded-md border-2 border-white bg-[#b9c1bd] shadow-lg">
                        @if (!empty(config('data.about.images.first')))
                            <img
                                src="{{ asset(config('data.about.images.second')) }}"
                                alt="Doutora realizando o procedimento"
                                class="h-full w-full object-cover"
                            />
                        @else
                            <div class="flex h-full items-end justify-center bg-[linear-gradient(145deg,#eee9df,#c6d0cf_52%,#68736f)] pb-5 text-center text-[9px] font-medium text-white/80">Imagem do atendimento</div>
                        @endif
                    </div>
                </div>

                <div>
                    <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-secondary">
                        {{ config('data.about.subtitle') }}
                    </p>
                    <h2 id="about-title" class="mt-2 max-w-2xl font-display text-3xl leading-[1.05] tracking-[-0.035em] text-primary sm:text-4xl lg:text-5xl">
                        {!! config('data.about.title') !!}
                    </h2>
                    <p class="mt-3 max-w-2xl text-xs leading-relaxed text-primary/85 sm:text-sm">
                        {{ config('data.about.texts.first') }}
                    </p>
                    <p class="mt-2 max-w-2xl text-xs leading-relaxed text-slate-600">
                        {{ config('data.about.texts.second') }}
                    </p>

                    <div class="mt-6 grid gap-3 sm:grid-cols-2">
                        @foreach (config('data.about.doctors') as $doctor)
                            @component('components.profile-card', $doctor)
                            @endcomponent
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
