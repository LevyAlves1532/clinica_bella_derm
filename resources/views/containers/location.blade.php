@php
    $mapEmbed = config('data.location.map_embed');
    $mapLink = config('data.location.map_link');
@endphp

<section id="localizacao" class="bg-[#fbfaf9] px-4 py-12 sm:px-8 sm:py-16 lg:px-12 lg:py-20" aria-labelledby="location-title">
    <div class="mx-auto grid w-full max-w-7xl overflow-hidden rounded-lg bg-[#26343a] lg:grid-cols-[minmax(0,1.15fr)_minmax(320px,0.85fr)]">
        <div class="relative flex min-h-96 flex-col justify-between bg-[#e4eceb] {{ $mapEmbed ? 'p-0' : 'p-6 sm:p-8' }}">
            @unless ($mapEmbed)
            <div class="flex items-center justify-between gap-4 mb-4">
                <span class="inline-flex items-center gap-2 rounded-sm bg-white px-3 py-2 text-[10px] font-semibold text-primary shadow-sm"><span class="material-symbols-outlined text-sm text-secondary" aria-hidden="true">location_on</span>Vila Madalena · São Paulo</span>
                <span class="hidden rounded-sm bg-white px-2 py-1 font-mono text-[8px] text-slate-500 sm:inline-block">23°33′S 46°41′W</span>
            </div>
            @endunless

            <div class="relative min-h-64 flex-1 overflow-hidden bg-[#d5dfde] {{ $mapEmbed ? 'rounded-none' : 'rounded-md' }}">
                @if ($mapEmbed)
                    <iframe
                        src="{{ $mapEmbed }}"
                        class="absolute inset-0 h-full w-full border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Mapa da localização da Bella Derm"
                    ></iframe>
                @elseif ($mapLink)
                    <a href="{{ $mapLink }}" target="_blank" rel="noopener noreferrer" class="group flex h-full min-h-64 flex-col items-center justify-center text-center" aria-label="Abrir localização no Google Maps">
                        <span class="grid size-14 place-items-center rounded-full bg-primary text-white shadow-lg transition-transform group-hover:scale-105"><span class="material-symbols-outlined text-3xl" aria-hidden="true">map</span></span>
                        <span class="mt-3 rounded-md bg-white px-5 py-3 text-xs font-semibold text-primary shadow-sm">Abrir no Google Maps</span>
                    </a>
                @else
                    <div class="flex h-full min-h-64 flex-col items-center justify-center text-primary/70" aria-label="Mapa ainda não configurado">
                        <span class="grid size-14 place-items-center rounded-full bg-primary text-white shadow-lg"><span class="material-symbols-outlined text-3xl" aria-hidden="true">map</span></span>
                        <span class="mt-3 rounded-md bg-white px-5 py-3 text-xs font-semibold text-primary shadow-sm">Mapa em breve</span>
                    </div>
                @endif
            </div>

            @unless ($mapEmbed)
            <div class="flex items-center justify-between gap-4 mt-4 text-[10px] text-primary">
                <span>A 450m do Metrô Vila Madalena · Estacionamento no local</span>
                @component('components.button', ['href' => $mapLink ?: ($mapEmbed ?: '#localizacao'), 'variant' => 'secondary'])
                    <span class="material-symbols-outlined text-sm" aria-hidden="true">near_me</span>
                    Como chegar
                @endcomponent
            </div>
            @endunless
        </div>

        <div class="flex flex-col justify-center gap-6 p-6 sm:p-8">
            <header>
                <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-[#d5a77c]">Atendimento presencial</p>
                <h2 id="location-title" class="mt-2 font-display text-3xl leading-tight text-white sm:text-4xl">Localização e Horários</h2>
            </header>

            <div class="grid gap-5">
                @foreach (config('data.location.details') as $detail)
                    @component('components.location-detail', $detail)
                    @endcomponent
                @endforeach
            </div>

            @component('components.button', ['href' => $mapLink ?: ($mapEmbed ?: '#localizacao'), 'variant' => 'secondary', 'class' => 'w-full'])
                <span class="material-symbols-outlined text-sm" aria-hidden="true">near_me</span>
                Como chegar no mapa
            @endcomponent
        </div>
    </div>
</section>
