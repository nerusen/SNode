<x-filament-panels::page class="fi-files-page">
    <div
        x-data="fileDropZone(@js(\Filament\Facades\Filament::getTenant()->uuid))"
        @dragenter.window="onDragEnter($event)"
        @dragleave.window="onDragLeave($event)"
        @dragover.window.prevent
        @drop.window="onDrop($event)"
        class="relative flex min-w-0 flex-col gap-3"
    >
        <div
            x-show="isDragging"
            x-cloak
            x-transition:enter="transition-[opacity] duration-150 ease-out"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-[opacity] duration-100 ease-in"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-center justify-center bg-background/85 p-4 backdrop-blur-sm"
        >
            <div class="flex w-full max-w-sm flex-col items-center gap-3 rounded-lg border-2 border-dashed border-primary bg-card p-8 text-center">
                <span class="rounded-md border border-border bg-background p-2.5 text-primary">
                    <x-filament::icon icon="tabler-upload" class="h-6 w-6" />
                </span>
                <p class="text-[13px] font-medium text-foreground">
                    {{ trans('server/file.actions.upload.drop_files') }}
                </p>
            </div>
        </div>

        {{ $this->table }}
    </div>

    <x-filament-actions::modals />
</x-filament-panels::page>
