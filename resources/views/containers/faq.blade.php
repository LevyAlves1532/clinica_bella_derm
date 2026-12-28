<section id="duvidas" class="bg-white px-4 py-12 sm:px-8 sm:py-16 lg:px-12 lg:py-20" aria-labelledby="faq-title" data-faq-section>
    <div class="mx-auto w-full max-w-3xl">
        <header class="text-center">
            <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-secondary">{{ $faq['subtitle'] }}</p>
            <h2 id="faq-title" class="mt-3 font-display text-3xl leading-tight tracking-[-0.03em] text-primary sm:text-4xl">{{ $faq['title'] }}</h2>
        </header>

        <div class="mt-7">
            @foreach ($faq['items'] as $index => $item)
                @component('components.faq-item', [
                    ...$item,
                    'index' => $index,
                    'open' => $index === 0,
                ])
                @endcomponent
            @endforeach
        </div>
    </div>
</section>
