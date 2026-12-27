@php
    $backgroundImage = $server->icon ?? $server->egg->icon;
    $serverEntryColumn = $column ?? \App\Filament\Components\Tables\Columns\ServerEntryColumn::make('server_entry');
@endphp

<div class="relative cursor-pointer"
     x-on:click="{{ $component->redirectUrl() }}"
     x-on:auxclick.prevent="if ($event.button === 1) {{ $component->redirectUrl(true) }}">

    <div class="sn-server">
        @if($backgroundImage)
            <div class="sn-server-art" aria-hidden="true" style="background-image: url('{{ $backgroundImage }}');"></div>
        @endif

        <div class="sn-server-head">
            <span class="status-dot status-dot-warning mt-1.5" aria-hidden="true"></span>
            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-2">
                    <h2 class="min-w-0 truncate text-[13px] font-semibold leading-5 text-foreground">{{ $server->name }}</h2>
                    <x-filament::loading-indicator class="h-3.5 w-3.5 shrink-0 text-muted-foreground" />
                </div>
                <p class="truncate text-[11px] leading-4 text-muted-foreground">
                    {{ trans('server/dashboard.loading') }}
                    @if ($server->description)
                        <span aria-hidden="true">&middot;</span> {{ Str::limit($server->description, 48, preserveWords: true) }}
                    @endif
                </p>
            </div>
        </div>

        <div class="sn-server-body">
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
                    'name' => 'CPU',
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
                    'name' => 'Memory',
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
                    'name' => 'Disk',
                    'getState' => $getState,
                    'getMaxValue' => $getMaxValue,
                    'getProgressLabel' => $getProgressLabel,
                    'getProgressStatus' => fn() => 'success',
                    'getProgressPercentage' => fn () => 0,
                    'getProgressColor' => fn () => $serverEntryColumn->getProgressColorForStatus('success'),
                ])
            </div>
        </div>

        <div class="sn-server-foot">
            <span>{{ trans('server/dashboard.network') }}</span>
            <span class="sn-server-addr">{{ $server->allocation?->display_address ?? trans('server/dashboard.none') }}</span>
        </div>
    </div>
</div>
