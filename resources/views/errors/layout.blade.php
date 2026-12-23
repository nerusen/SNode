<x-filament-panels::layout.simple>
    <div class="fi-simple-page">
        <div class="fi-simple-page-content">
            <header class="fi-simple-header">
                <h1 class="fi-simple-header-heading flex items-baseline gap-1.5 text-[22px] leading-tight">
                    @if(filled($icon))
                        <x-filament::icon :icon=$icon :size=\Filament\Support\Enums\IconSize::Large />
                    @endif

                    <span class="font-sans font-semibold tracking-tight text-foreground">{{ $code }}</span>
                    <span class="font-display italic text-muted-foreground/80">{{ $title }}</span>
                </h1>

                <p class="fi-simple-header-subheading">
                    {{ $subtitle instanceof \Closure ? $subtitle() : $subtitle }}
                </p>
            </header>
        </div>
    </div>
</x-filament-panels::layout.simple>