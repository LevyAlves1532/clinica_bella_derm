@props([
    'eyebrow',
    'title',
    'description',
    'imageBefore' => null,
    'imageAfter' => null,
])

<article class="grid gap-6 rounded-lg border border-slate-300 bg-[#fbfaf9] p-4 sm:p-6 lg:grid-cols-[minmax(0,1.15fr)_minmax(280px,0.85fr)] lg:items-center">
    <div class="grid min-h-64 grid-cols-2 overflow-hidden rounded-md bg-[#dfe8e8] sm:min-h-80 lg:min-h-76">
        @foreach (['before' => $imageBefore, 'after' => $imageAfter] as $label => $image)
            <div class="relative border-r-2 border-white last:border-r-0">
                @if ($image)
                    <img src="{{ asset($image) }}" alt="{{ $label === 'before' ? 'Antes do tratamento' : 'Depois do tratamento' }}" class="h-full w-full object-cover">
                @else
                    <div class="flex h-full items-end justify-center bg-[linear-gradient(145deg,#d7e3e5,#f1ebe1_55%,#c8b49d)] pb-4 text-[10px] font-medium text-primary/60">Imagem {{ $label === 'before' ? 'antes' : 'depois' }}</div>
                @endif
                <span class="absolute bottom-2 left-2 rounded bg-black/45 px-2 py-1 text-[8px] font-semibold uppercase tracking-wider text-white">{{ $label }}</span>
            </div>
        @endforeach
    </div>

    <div>
        <p class="text-[9px] font-semibold uppercase tracking-[0.12em] text-secondary">{{ $eyebrow }}</p>
        <h3 class="mt-4 max-w-md font-display text-2xl leading-tight text-primary sm:text-3xl">{{ $title }}</h3>
        <p class="mt-4 max-w-md text-xs leading-relaxed text-slate-600">{{ $description }}</p>
        <p class="mt-5 flex items-center gap-2 text-[10px] text-slate-600"><span class="material-symbols-outlined text-sm text-secondary" aria-hidden="true">verified_user</span> Divulgação autorizada pela paciente</p>
    </div>

    <div class="border-t border-slate-200 pt-4 text-[9px] leading-relaxed text-slate-500 lg:col-span-2">
        <strong class="text-primary">Termo de Consentimento e LGPD:</strong> Todas as imagens são publicadas mediante autorização expressa da paciente, em conformidade com a Lei Geral de Proteção de Dados (Lei nº 13.709/2018). Resultados individuais podem variar.
    </div>
</article>
