<x-filament-panels::layout.simple>
    <div class="fi-simple-page">
        <div class="fi-simple-page-content">
            <header class="fi-simple-header fi-error-header">
                <div class="fi-error-row">
                    @if(filled($icon))
                        <span class="fi-error-icon" aria-hidden="true">
                            <x-filament::icon :icon=$icon :size=\Filament\Support\Enums\IconSize::Large />
                        </span>
                    @endif

                    <span class="fi-error-code">{{ $code }}</span>
                    <span class="fi-error-title">{{ $title }}</span>
                </div>

                <p class="fi-simple-header-subheading fi-error-subtitle">
                    {{ $subtitle instanceof \Closure ? $subtitle() : $subtitle }}
                </p>
            </header>
        </div>
    </div>
</x-filament-panels::layout.simple>
