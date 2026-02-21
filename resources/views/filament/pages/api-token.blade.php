<x-filament::page>
    <x-filament::card>
        <form wire:submit.prevent="generate">
            <x-filament::button type="submit">
                Generate API Token
            </x-filament::button>
        </form>
    </x-filament::card>
</x-filament::page>
