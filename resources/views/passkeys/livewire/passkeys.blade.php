<div class="flex flex-col gap-4">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-start">
        <div class="min-w-0 flex-1">
            <x-filament::input.wrapper prefix="{{ trans('passkeys.name') }}" :valid="! $errors->has('name')">
                <x-filament::input
                    type="text"
                    wire:model="name"
                    placeholder="{{ trans('passkeys.name') }}"
                />
            </x-filament::input.wrapper>

            @error('name')
                <p class="fi-fo-field-wrp-error-message mt-1 text-xs text-destructive">{{ $message }}</p>
            @enderror
        </div>

        <x-filament::button type="button" x-on:click="window.onClickCreatePasskey()" x-bind:disabled="! $wire.name?.trim()">
            {{ trans('passkeys.create') }}
        </x-filament::button>
    </div>

    @if ($passkeys->isNotEmpty())
        <div class="overflow-hidden rounded-lg border border-border">
            <div class="flex items-center justify-between gap-2 border-b border-border bg-card px-4 py-2.5">
                <span class="sn-eyebrow">{{ trans('passkeys.passkeys') }}</span>
                <span class="font-mono text-xs tabular-nums text-muted-foreground">{{ $passkeys->count() }}</span>
            </div>

            <ul class="divide-y divide-border bg-card">
                @foreach ($passkeys as $passkey)
                    <li class="flex flex-wrap items-center justify-between gap-2 px-4 py-3">
                        <div class="flex min-w-0 flex-col">
                            <span class="truncate text-[13px] font-medium text-foreground">{{ $passkey->name }}</span>
                            <span class="text-xs text-muted-foreground">
                                {{ trans('passkeys.last_used') }}: {{ $passkey->last_used_at?->diffForHumans() ?? trans('passkeys.not_used_yet') }}
                            </span>
                        </div>

                        <x-filament::button
                            color="danger"
                            size="sm"
                            wire:click="confirmDelete({{ $passkey->id }})"
                        >
                            {{ trans('passkeys.delete') }}
                        </x-filament::button>
                    </li>
                @endforeach
            </ul>
        </div>
    @else
        <div class="rounded-lg border border-dashed border-border bg-card px-4 py-6 text-center">
            <p class="text-xs text-muted-foreground">{{ trans('passkeys.description') }}</p>
        </div>
    @endif

    <x-filament-actions::modals />
</div>

@include('passkeys.livewire.partials.createScript')
