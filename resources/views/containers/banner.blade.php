<section class="bg-[#d9d0c6] px-4 py-8 sm:px-8 sm:py-12 lg:px-12 lg:py-16" aria-labelledby="banner-title">
    <div class="mx-auto grid w-full max-w-7xl items-center gap-8 lg:grid-cols-[minmax(0,1fr)_minmax(360px,1fr)] lg:gap-16">
        <div class="max-w-xl">
            @component('components.tag')
                {{ $banner['tag'] }}
            @endcomponent

            <h1 id="banner-title" class="mt-5 max-w-lg font-display text-4xl leading-[0.95] tracking-[-0.04em] text-primary sm:text-5xl lg:text-6xl">
                {{ $banner['title'] }}
            </h1>

            <p class="mt-5 max-w-md text-xs leading-relaxed text-slate-700 sm:text-sm">
                {{ $banner['text'] }}
            </p>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                @component('components.button', [
                    'href' => config('data.banner.buttons.first.href'),
                ])
                    <span class="material-symbols-outlined" style="font-size: 20px" aria-hidden="true">
                        {{ config('data.banner.buttons.first.icon') }}
                    </span>
                    {{ $banner['buttons']['first']['label'] }}
                @endcomponent
                @component('components.button', [
                    'href' => config('data.banner.buttons.second.href'),
                    'variant' => 'secondary',
                ])
                    {{ $banner['buttons']['second']['label'] }}
                @endcomponent
            </div>
        </div>

        <div class="flex min-h-72 items-center justify-center rounded-lg {{ filled($banner['image'] ?? null) ? '' : 'border border-dashed border-primary/30 bg-[#cfc5ba]' }} sm:min-h-96 lg:min-h-120">
            @if (filled($banner['image'] ?? null))
                <img
                    src="{{ asset('storage/' . $banner['image']) }}"
                    alt="Especialista da Clínica Bella Derm"
                    class="h-full w-full rounded-lg object-cover"
                />
            @else
                <div class="text-center text-primary/60 p-6">
                    <svg class="mx-auto size-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true">
                        <rect x="3" y="3" width="18" height="18" rx="2" />
                        <circle cx="8.5" cy="8.5" r="1.5" />
                        <path d="m21 15-5-5L5 21" />
                    </svg>
                    <p class="mt-3 text-xs font-semibold">Imagem da especialista</p>
                    <p class="mt-1 text-[10px]">Área reservada para a imagem do banner</p>
                </div>
            @endif
        </div>
    </div>
</section>
