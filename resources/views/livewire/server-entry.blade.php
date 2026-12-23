@php
    $actiongroup = \App\Filament\App\Resources\Servers\Pages\ListServers::getPowerActionGroup()->record($server);
    $backgroundImage = $server->icon ?? $server->egg->icon;

    $serverEntryColumn = $column ?? \App\Filament\Components\Tables\Columns\ServerEntryColumn::make('server_entry');
    $serverNodeStatistics = $server->node->statistics();
    $serverNodeSystemInfo = $server->node->systemInformation();

    $warningPercent = $serverEntryColumn->getWarningThresholdPercent() ?? 0.7;
    $dangerPercent = $serverEntryColumn->getDangerThresholdPercent() ?? 0.9;

    $condition = $server->condition;
    $conditionColor = $condition->getColor();
    $statusTone = match ($conditionColor) {
        'success' => 'success',
        'danger' => 'danger',
        'warning' => 'warning',
        'primary' => 'primary',
        'info' => 'info',
        default => 'muted',
    };
    $isOffline = $condition instanceof \App\Enums\ContainerStatus && $condition->isOffline();
@endphp
<div wire:poll.15s
     class="relative cursor-pointer"
     x-on:click="{{ $component->redirectUrl() }}"
     x-on:auxclick.prevent="if ($event.button === 1) {{ $component->redirectUrl(true) }}">

    <div class="relative flex-1 overflow-hidden rounded-lg border border-border bg-card p-3 text-card-foreground transition-colors hover:bg-accent/40 sm:p-4">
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

        @if ($actiongroup->isVisible())
            <div class="absolute end-2 top-2 z-10 shrink-0" x-on:click.stop>
                {{ $actiongroup }}
            </div>
        @endif

        @if ($isOffline)
            <div class="relative flex flex-col items-center justify-center gap-1.5 px-4 py-4 text-center">
                <x-filament::icon :icon="$condition->getIcon()" class="h-5 w-5 text-muted-foreground" />
                <h2 class="max-w-full truncate text-sm font-medium text-foreground">{{ $server->name }}</h2>
                <p class="text-xs text-muted-foreground">
                    {{ $condition->getLabel() }}
                    <span class="text-muted-foreground/70">·</span>
                    {{ $server->formatResource(\App\Enums\ServerResourceType::Uptime) }}
                </p>
            </div>
        @else
            <div class="relative flex min-w-0 items-center gap-2 pe-10">
                <span @class(['status-dot', 'status-dot-' . $statusTone])></span>
                <div class="min-w-0 flex-1">
                    <div class="flex min-w-0 items-baseline gap-1.5">
                        <h2 class="min-w-0 truncate text-sm font-medium text-foreground">{{ $server->name }}</h2>
                        <span class="shrink-0 text-xs text-muted-foreground">
                            {{ $server->formatResource(\App\Enums\ServerResourceType::Uptime) }}
                        </span>
                    </div>
                    @if ($server->description)
                        <p class="mt-0.5 truncate text-xs text-muted-foreground">{{ Str::limit($server->description, 40, preserveWords: true) }}</p>
                    @endif
                </div>
            </div>
        @endif

        <div class="relative mt-3 grid grid-cols-3 items-center gap-2 sm:gap-3">
            <div class="min-w-0">
                @php
                    $cpuCurrent = \App\Enums\ServerResourceType::CPU->getResourceAmount($server);
                    $cpuMax = \App\Enums\ServerResourceType::CPULimit->getResourceAmount($server) === 0 ? (($serverNodeSystemInfo['cpu_count'] ?? 0) * 100) : \App\Enums\ServerResourceType::CPULimit->getResourceAmount($server);
                    $getState = fn() => $cpuCurrent;
                    $getMaxValue = fn() => $cpuMax;
                    $getProgressPercentage = fn() => $cpuMax > 0 ? ($cpuCurrent / $cpuMax) * 100 : 0;
                    $getProgressLabel = fn () => $server->formatResource(\App\Enums\ServerResourceType::CPU, 0) . ' / ' . $server->formatResource(\App\Enums\ServerResourceType::CPULimit, 0);
                    $getProgressStatus = fn() => ($cpuMax > 0 && ($cpuCurrent / $cpuMax) * 100 >= ($dangerPercent * 100)) ? 'danger' : (( $cpuMax > 0 && ($cpuCurrent / $cpuMax) * 100 >= ($warningPercent * 100)) ? 'warning' : 'success');
                    $getProgressColor = fn() => $serverEntryColumn->getProgressColorForStatus($getProgressStatus());
                @endphp

                @include('livewire.columns.progress-bar-column', [
                    'getState' => $getState,
                    'getMaxValue' => $getMaxValue,
                    'getProgressPercentage' => $getProgressPercentage,
                    'getProgressLabel' => $getProgressLabel,
                    'getProgressStatus' => $getProgressStatus,
                    'getProgressColor' => $getProgressColor,
                ])
            </div>

            <div class="min-w-0">
                @php
                    $memCurrent = \App\Enums\ServerResourceType::Memory->getResourceAmount($server);
                    $memMax = \App\Enums\ServerResourceType::MemoryLimit->getResourceAmount($server) === 0 ? $serverNodeStatistics['memory_total'] : \App\Enums\ServerResourceType::MemoryLimit->getResourceAmount($server);
                    $getState = fn() => $memCurrent;
                    $getMaxValue = fn() => $memMax > 0 ? $memMax : null;
                    $getProgressPercentage = fn() => ($memMax > 0) ? ($memCurrent / $memMax) * 100 : 0;
                    $getProgressLabel = fn() => $server->formatResource(\App\Enums\ServerResourceType::Memory) . ' / ' . $server->formatResource(\App\Enums\ServerResourceType::MemoryLimit);
                    $getProgressStatus = fn() => ($memMax > 0 && ($memCurrent / $memMax) * 100 >= ($dangerPercent * 100)) ? 'danger' : (( $memMax > 0 && ($memCurrent / $memMax) * 100 >= ($warningPercent * 100)) ? 'warning' : 'success');
                    $getProgressColor = fn() => $serverEntryColumn->getProgressColorForStatus($getProgressStatus());
                @endphp

                @include('livewire.columns.progress-bar-column', [
                    'getState' => $getState,
                    'getMaxValue' => $getMaxValue,
                    'getProgressPercentage' => $getProgressPercentage,
                    'getProgressLabel' => $getProgressLabel,
                    'getProgressStatus' => $getProgressStatus,
                    'getProgressColor' => $getProgressColor,
                ])
            </div>

            <div class="min-w-0">
                @php
                    $diskCurrent = \App\Enums\ServerResourceType::Disk->getResourceAmount($server);
                    $diskMax = \App\Enums\ServerResourceType::DiskLimit->getResourceAmount($server) === 0 ? $serverNodeStatistics['disk_total'] : \App\Enums\ServerResourceType::DiskLimit->getResourceAmount($server);
                    $getState = fn() => $diskCurrent;
                    $getMaxValue = fn() => $diskMax > 0 ? $diskMax : null;
                    $getProgressPercentage = fn() => ($diskMax > 0) ? ($diskCurrent / $diskMax) * 100 : 0;
                    $getProgressLabel = fn() => $server->formatResource(\App\Enums\ServerResourceType::Disk) . ' / ' . $server->formatResource(\App\Enums\ServerResourceType::DiskLimit);
                    $getProgressStatus = fn() => ($diskMax > 0 && ($diskCurrent / $diskMax) * 100 >= ($dangerPercent * 100)) ? 'danger' : (( $diskMax > 0 && ($diskCurrent / $diskMax) * 100 >= ($warningPercent * 100)) ? 'warning' : 'success');
                    $getProgressColor = fn() => $serverEntryColumn->getProgressColorForStatus($getProgressStatus());
                @endphp

                @include('livewire.columns.progress-bar-column', [
                    'getState' => $getState,
                    'getMaxValue' => $getMaxValue,
                    'getProgressPercentage' => $getProgressPercentage,
                    'getProgressLabel' => $getProgressLabel,
                    'getProgressStatus' => $getProgressStatus,
                    'getProgressColor' => $getProgressColor,
                ])
            </div>
        </div>

        <div class="relative mt-2 hidden items-center justify-between gap-2 text-xs text-muted-foreground sm:flex">
            <span>{{ trans('server/dashboard.network') }}</span>
            <span class="font-mono text-foreground">{{ $server->allocation?->display_address ?? trans('server/dashboard.none') }}</span>
        </div>
    </div>
</div>
