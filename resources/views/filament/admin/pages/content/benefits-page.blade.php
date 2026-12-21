<x-filament-panels::page>
    <form wire:submit="submit" class="fi-sc-form">
        {{ $this->form }}

        <div>
            <x-filament::button type="submit">
                Salvar
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
