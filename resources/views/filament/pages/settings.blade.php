<x-filament-panels::page
    @class([
        'fi-page-settings'
    ])
    id="form"
    :wire:key="$this->getId() . '.forms.' . $this->getFormStatePath()"
    wire:submit="save"
>
    <div class="flex w-full flex-col gap-4">
        {{ $this->form }}
    </div>
</x-filament-panels::page>
