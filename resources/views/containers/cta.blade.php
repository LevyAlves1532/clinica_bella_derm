<section id="agendamento" class="bg-[#0d2026] px-4 py-14 sm:px-8 sm:py-20 lg:px-12 lg:py-24" aria-labelledby="cta-title">
    <div class="mx-auto flex w-full max-w-7xl flex-col items-center text-center">
        <h2 id="cta-title" class="max-w-2xl font-display text-3xl leading-[1.08] tracking-[-0.03em] text-white sm:text-4xl lg:text-5xl">
            {{ config('data.cta.title') }}
        </h2>
        <p class="mt-5 mb-5 max-w-xl text-xs leading-relaxed text-slate-300 sm:text-sm">
            {{ config('data.cta.description') }}
        </p>
        @component('components.button', ['href' => config('data.cta.button.href'), 'class' => 'mt-6 bg-[#1e754b] hover:bg-[#24885a]'])
            <span class="material-symbols-outlined text-lg" aria-hidden="true">chat</span>
            {{ config('data.cta.button.label') }}
        @endcomponent
    </div>
</section>
