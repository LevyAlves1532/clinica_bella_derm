<x-filament-panels::page>
    <form wire:submit="submit" class="fi-sc-form">
        {{ $this->form }}

        <x-filament::button type="submit">
            Salvar
        </x-filament::button>
    </form>
</x-filament-panels::page>
