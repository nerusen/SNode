<x-filament-panels::page
    class="fi-server-form-page"
    id="form"
    :wire:key="$this->getId() . '.forms.' . $this->getFormStatePath()"
    wire:submit="save">
    {{ $this->form }}
</x-filament-panels::page>
