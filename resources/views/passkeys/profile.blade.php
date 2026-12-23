<x-filament::section class="{{ $this->isSimple() ? 'mt-3' : 'mt-0 mb-3' }}">
    <x-slot name="heading">
        {{ trans('passkeys.passkeys') }}
    </x-slot>

    <x-slot name="description">
        {{ trans('passkeys.description') }}
    </x-slot>

    <livewire:filament-passkeys />
</x-filament::section>
