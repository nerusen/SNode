{{--
    The row selection only reaches the server with the next request, but the rows and the summary depend on it.
    The block matters: $watch returns its unwatch function, which Alpine would call straight away if it was the result.
--}}
<div
    class="node-mass-action-table flex flex-col gap-3"
    x-data
    x-init="() => { $wire.$watch('selected', () => $wire.$commit()) }"
>
    <style>
        .node-mass-action-table input[type='checkbox'].fi-ta-record-checkbox,
        .node-mass-action-table input[type='checkbox'].fi-ta-page-checkbox {
            width: 1rem;
            height: 1rem;
        }

        .node-mass-action-table .fi-ta-content-ctn {
            max-height: 45vh;
            overflow-y: auto;
        }

        /* The header row's own background is translucent in dark mode, which would let rows show through */
        .node-mass-action-table .fi-ta-table thead {
            position: sticky;
            top: 0;
            z-index: 1;
            background-color: var(--card);
        }
    </style>

    {{ $this->form }}

    {{ $this->table }}

    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-border pt-3">
        <p class="text-xs text-muted-foreground">{{ $this->summary() }}</p>

        <div class="flex items-center gap-2">
            <x-filament::button color="gray" x-on:click="$dispatch('mass-action-close')">
                {{ trans('admin/node.mass_actions.cancel') }}
            </x-filament::button>

            <x-filament::button wire:click="submit" wire:loading.attr="disabled" wire:target="submit">
                {{ trans('admin/node.mass_actions.submit') }}
            </x-filament::button>
        </div>
    </div>

    <x-filament-actions::modals />
</div>
