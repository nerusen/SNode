<footer class="mt-6 flex flex-col gap-2 border-t border-border pt-4 text-xs text-muted-foreground sm:flex-row sm:items-center sm:justify-between">
    {{ \Filament\Support\Facades\FilamentView::renderHook(\App\Enums\CustomRenderHooks::FooterStart->value) }}

    <div class="flex items-center gap-2">
        <span class="inline-flex items-center gap-1.5 font-medium text-foreground">
            {{ $appName }}
        </span>
        <span aria-hidden="true" class="text-border">/</span>
        <span>{{ $author }}</span>
        <span aria-hidden="true" class="text-border">/</span>
        <span class="font-mono tabular-nums">&copy; {{ date('Y') }}</span>
    </div>

    <div class="flex items-center gap-3">
        @if(config('app.debug'))
            <span class="inline-flex items-center gap-1.5 font-mono tabular-nums">
                <x-filament::icon icon="tabler-clock" class="h-3.5 w-3.5" />
                {{ round(microtime(true) - LARAVEL_START, 3) }}s
            </span>
        @endif

        {{ \Filament\Support\Facades\FilamentView::renderHook(\App\Enums\CustomRenderHooks::FooterEnd->value) }}
    </div>
</footer>
