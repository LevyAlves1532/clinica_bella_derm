<header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/95 backdrop-blur px-4 py-2 sm:px-8 lg:px-12" data-site-header>
	<div class="max-w-7xl w-full mx-auto flex justify-between lg:grid min-h-14 grid-cols-[1fr_auto_1fr] md:items-center gap-4">
		<nav class="hidden items-center justify-self-start gap-5 text-[10px] font-medium text-primary lg:flex" aria-label="Navegação principal">
			<a class="transition-colors hover:text-secondary" href="#sobre">Sobre</a>
			<a class="transition-colors hover:text-secondary" href="#tratamentos">Tratamentos</a>
			<a class="transition-colors hover:text-secondary" href="#diferenciais">Diferenciais</a>
		</nav>

		<a href="{{ url('/') }}" class="justify-self-center text-center leading-none text-primary" aria-label="Bella Derm - início">
			<span class="block font-display text-lg tracking-wide">BELLA DERM</span>
			<span class="mt-1 block text-[6px] font-medium tracking-[0.16em] text-secondary">CLÍNICA DERMATOLÓGICA</span>
		</a>

		<div class="hidden items-center justify-self-end gap-5 lg:flex">
			<nav class="flex items-center gap-5 text-[10px] font-medium text-primary" aria-label="Links institucionais">
				<a class="transition-colors hover:text-secondary" href="#resultados">Resultados</a>
				<a class="transition-colors hover:text-secondary" href="#duvidas">Dúvidas</a>
				<a class="transition-colors hover:text-secondary" href="#localizacao">Localização</a>
			</nav>
			@component('components.button', ['href' => '#agendamento'])
				Agendar avaliação
			@endcomponent
		</div>

		<button
			type="button"
			class="size-9 flex justify-center items-center rounded-sm border border-primary/15 text-primary lg:hidden"
			data-menu-toggle
			aria-controls="mobile-navigation"
			aria-expanded="false"
			aria-label="Abrir menu"
		>
			<span class="material-symbols-outlined" aria-hidden="true">menu</span>
		</button>
	</div>

	<div id="mobile-navigation" class="hidden py-4 lg:hidden" data-mobile-menu>
		<nav class="border-t border-slate-200 mx-auto flex max-w-7xl flex-col gap-1 text-sm font-medium text-primary" aria-label="Navegação móvel">
			<a class="rounded px-3 py-3 hover:bg-slate-50" href="#sobre">Sobre</a>
			<a class="rounded px-3 py-3 hover:bg-slate-50" href="#tratamentos">Tratamentos</a>
			<a class="rounded px-3 py-3 hover:bg-slate-50" href="#diferenciais">Diferenciais</a>
			<a class="rounded px-3 py-3 hover:bg-slate-50" href="#resultados">Resultados</a>
			<a class="rounded px-3 py-3 hover:bg-slate-50" href="#duvidas">Dúvidas</a>
			<a class="rounded px-3 py-3 hover:bg-slate-50" href="#localizacao">Localização</a>
			<a href="#agendamento" class="mt-2 inline-flex min-h-10 items-center justify-center rounded-sm bg-primary px-4 py-2 text-xs font-semibold text-white">Agendar avaliação</a>
		</nav>
	</div>
</header>
