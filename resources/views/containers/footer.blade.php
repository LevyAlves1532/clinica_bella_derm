<footer class="border-t border-primary bg-[#f7f5f5] px-4 py-8 text-primary sm:px-8 sm:py-10 lg:px-12" aria-labelledby="footer-brand">
    <div class="mx-auto w-full max-w-7xl">
        <div class="grid gap-8 md:grid-cols-[1.3fr_1fr_1fr] md:gap-12">
            <div>
                <h2 id="footer-brand" class="font-display text-lg font-semibold">BELLA DERM · Estética Avançada</h2>
                <p class="mt-2 max-w-sm text-xs leading-relaxed text-slate-500">Clínica de estética facial e corporal na Vila Madalena, conduzida com ética, privacidade e responsabilidade técnica.</p>
            </div>

            <div>
                <h3 class="text-xs font-semibold">Informações Legais</h3>
                <dl class="mt-2 space-y-1 text-[10px] leading-relaxed text-slate-500">
                    <div><dt class="inline font-medium text-primary">CNPJ:</dt> <dd class="inline">38.492.104/0001-75</dd></div>
                    <div><dt class="inline font-medium text-primary">Responsável Técnica:</dt> <dd class="inline">Dra. Camila Nogueira</dd></div>
                    <div><dt class="inline font-medium text-primary">CRBM-1:</dt> <dd class="inline">48.219</dd></div>
                </dl>
            </div>

            <div>
                <h3 class="text-xs font-semibold">Redes e Privacidade</h3>
                <nav class="mt-2 flex flex-col items-start gap-1 text-[10px] text-slate-500" aria-label="Links do rodapé">
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-secondary">Instagram @belladerm</a>
                    <a href="{{ config('data.cta.button.href') }}" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-secondary">WhatsApp (11) 99482-3100</a>
                    <a href="#privacidade" class="underline underline-offset-2 transition-colors hover:text-secondary">Política de Privacidade (LGPD)</a>
                </nav>
            </div>
        </div>

        <div class="mt-8 flex flex-col gap-2 border-t border-slate-200 pt-4 text-[10px] text-slate-500 sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ date('Y') }} Bella Derm Estética Avançada. Todos os direitos reservados.</p>
            <p>Atendimento presencial mediante agendamento.</p>
        </div>
    </div>
</footer>
