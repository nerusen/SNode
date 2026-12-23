<x-filament-panels::page class="fi-files-page">
    <div
        x-data="fileDropZone(@js(\Filament\Facades\Filament::getTenant()->uuid))"
        @dragenter.window="onDragEnter($event)"
        @dragleave.window="onDragLeave($event)"
        @dragover.window.prevent
        @drop.window="onDrop($event)"
        class="relative fi-files-dropzone"
    >
        <div
            x-show="isDragging"
            x-cloak
            x-transition:enter="transition-[opacity] duration-200 ease-out"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-[opacity] duration-150 ease-in"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-center justify-center bg-background/80 backdrop-blur-sm"
        >
            <div class="rounded-lg border border-border bg-card p-4 shadow-none">
                <div class="flex flex-col items-center gap-3">
                    <span class="rounded-full bg-primary/15 p-2 text-foreground">
                        <x-filament::icon icon="tabler-upload" class="size-8" />
                    </span>
                    <p class="text-sm font-medium text-foreground">
                        {{ trans('server/file.actions.upload.drop_files') }}
                    </p>
                </div>
            </div>
        </div>

        {{ $this->table }}
    </div>

    <x-filament-actions::modals />
</x-filament-panels::page>
