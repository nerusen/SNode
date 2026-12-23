<footer class="mt-3 flex flex-col items-center justify-center gap-0.5 border-t border-border/60 p-3 text-center text-xs text-muted-foreground">
    {{ \Filament\Support\Facades\FilamentView::renderHook(\App\Enums\CustomRenderHooks::FooterStart->value) }}

    <span class="font-medium text-foreground">
        &copy; {{ date('Y') }} {{ $appName }}
    </span>
    <span>by {{ $author }}</span>

    @if(config('app.debug'))
        <div class="flex items-center gap-1 text-xs text-muted-foreground">
            <x-filament::icon
                :icon="'tabler-clock'"
                @class(['h-4 w-4 text-muted-foreground'])
            />
            <span>{{ round(microtime(true) - LARAVEL_START, 3) }}s</span>
        </div>
    @endif

    {{ \Filament\Support\Facades\FilamentView::renderHook(\App\Enums\CustomRenderHooks::FooterEnd->value) }}
</footer>
