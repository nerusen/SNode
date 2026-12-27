<x-filament-panels::page.simple>
    <form wire:submit="submit" class="flex flex-col gap-4">
        {{ $this->form }}
    </form>

    <x-filament-actions::modals />
</x-filament-panels::page.simple>
