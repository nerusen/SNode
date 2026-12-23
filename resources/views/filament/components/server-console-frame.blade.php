<div class="console-panel fi-console-frame">
    <div class="console-wrapper" wire:ignore>
        <div id="terminal"></div>
        <div class="console-tools">
            <x-filament::icon-button
                id="console-copy"
                icon="tabler-copy"
                color="gray"
                size="sm"
                :label="trans('server/console.copy')"
                :tooltip="trans('server/console.copy')"
            />
            <x-filament::icon-button
                id="console-download"
                icon="tabler-download"
                color="gray"
                size="sm"
                :label="trans('server/console.download')"
                :tooltip="trans('server/console.download')"
            />
        </div>
    </div>

    @if ($this->authorizeSendCommand())
        <div class="console-input-bar">
            <x-filament::icon icon="tabler-chevrons-right" class="shrink-0" />
            <input
                id="send-command"
                class="console-input"
                type="text"
                autocomplete="off"
                spellcheck="false"
                aria-label="{{ trans('server/console.command') }}"
                :readonly="{{ $this->canSendCommand() ? 'false' : 'true' }}"
                title="{{ $this->canSendCommand() ? '' : trans('server/console.command_blocked_title') }}"
                placeholder="{{ $this->canSendCommand() ? trans('server/console.command') : trans('server/console.command_blocked') }}"
                wire:model="input"
                wire:keydown.enter="enter"
                wire:keydown.up.prevent="up"
                wire:keydown.down="down"
            >
        </div>
    @endif
</div>
