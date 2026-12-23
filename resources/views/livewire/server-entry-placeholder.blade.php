@php
    $backgroundImage = $server->icon ?? $server->egg->icon;
    $serverEntryColumn = $column ?? \App\Filament\Components\Tables\Columns\ServerEntryColumn::make('server_entry');
@endphp

<div class="relative cursor-pointer"
     x-on:click="{{ $component->redirectUrl() }}"
     x-on:auxclick.prevent="if ($event.button === 1) {{ $component->redirectUrl(true) }}">

    <div class="relative flex-1 overflow-hidden rounded-lg border border-border bg-card p-3 text-card-foreground sm:p-4">
        @if($backgroundImage)
            <div aria-hidden="true" style="
                position: absolute;
                inset: 0;
                background: url('{{ $backgroundImage }}') right no-repeat;
                background-size: contain;
                opacity: 0.12;
                max-width: 680px;
                max-height: 140px;
                pointer-events: none;
            "></div>
        @endif

        <div class="relative flex flex-col items-center justify-center gap-1.5 py-4 text-center">
            <div class="flex items-center gap-2">
                <x-filament::loading-indicator class="h-4 w-4 text-muted-foreground" />
                <span class="status-dot status-dot-warning"></span>
            </div>
            <h2 class="max-w-full truncate text-sm font-medium text-foreground">{{ $server->name }}</h2>
            <p class="text-xs text-muted-foreground">{{ trans('server/dashboard.loading') }}</p>
            @if ($server->description)
                <p class="max-w-full truncate text-xs text-muted-foreground">{{ Str::limit($server->description, 40, preserveWords: true) }}</p>
            @endif
        </div>

        <div class="relative mt-3 grid grid-cols-3 items-center gap-2 sm:gap-3">
            <div class="min-w-0">
                @php
                    $cpuCurrent = 0;
                    $cpuMax = \App\Enums\ServerResourceType::CPULimit->getResourceAmount($server) ?: 100;
                    $getState = fn() => $cpuCurrent;
                    $getMaxValue = fn() => $cpuMax;
                    // Like the other bars, no live usage here: the placeholder must not wait on the daemon.
                    $getProgressLabel = fn () => format_number($cpuCurrent, precision: 0) . '% / ' . $server->formatResource(App\Enums\ServerResourceType::CPULimit, 0);
                @endphp

                @include('livewire.columns.progress-bar-column', [
                    'getState' => $getState,
                    'getMaxValue' => $getMaxValue,
                    'getProgressLabel' => $getProgressLabel,
                    'getProgressStatus' => fn() => 'success',
                    'getProgressPercentage' => fn () => 0,
                    'getProgressColor' => fn () => $serverEntryColumn->getProgressColorForStatus('success'),
                ])
            </div>

            <div class="min-w-0">
                @php
                    $memCurrent = 0;
                    $memMax = \App\Enums\ServerResourceType::MemoryLimit->getResourceAmount($server);
                    $getState = fn() => $memCurrent;
                    $getMaxValue = fn() => $memMax > 0 ? $memMax : null;
                    $getProgressLabel = fn() => convert_bytes_to_readable($memCurrent) . ' / ' . ($memMax > 0 ? convert_bytes_to_readable($memMax) : "\u{221E}");
                @endphp

                @include('livewire.columns.progress-bar-column', [
                    'getState' => $getState,
                    'getMaxValue' => $getMaxValue,
                    'getProgressLabel' => $getProgressLabel,
                    'getProgressStatus' => fn() => 'success',
                    'getProgressPercentage' => fn () => 0,
                    'getProgressColor' => fn () => $serverEntryColumn->getProgressColorForStatus('success'),
                ])
            </div>

            <div class="min-w-0">
                @php
                    $diskCurrent = 0;
                    $diskMax = \App\Enums\ServerResourceType::DiskLimit->getResourceAmount($server);
                    $getState = fn() => $diskCurrent;
                    $getMaxValue = fn() => $diskMax > 0 ? $diskMax : null;
                    $getProgressLabel = fn() => convert_bytes_to_readable($diskCurrent) . ' / ' . ($diskMax > 0 ? convert_bytes_to_readable($diskMax) : "\u{221E}");
                @endphp

                @include('livewire.columns.progress-bar-column', [
                    'getState' => $getState,
                    'getMaxValue' => $getMaxValue,
                    'getProgressLabel' => $getProgressLabel,
                    'getProgressStatus' => fn() => 'success',
                    'getProgressPercentage' => fn () => 0,
                    'getProgressColor' => fn () => $serverEntryColumn->getProgressColorForStatus('success'),
                ])
            </div>
        </div>

        <div class="relative mt-2 hidden items-center justify-between gap-2 text-xs text-muted-foreground sm:flex">
            <span>{{ trans('server/dashboard.network') }}</span>
            <span class="font-mono text-foreground">{{ $server->allocation?->display_address ?? trans('server/dashboard.none') }}</span>
        </div>
    </div>
</div>
