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
        'primary' => 'info',
        'info' => 'info',
        default => 'muted',
    };
    $isOffline = $condition instanceof \App\Enums\ContainerStatus && $condition->isOffline();
@endphp
<div wire:poll.15s
     class="relative cursor-pointer"
     x-on:click="{{ $component->redirectUrl() }}"
     x-on:auxclick.prevent="if ($event.button === 1) {{ $component->redirectUrl(true) }}">

    <div class="sn-server">
        @if($backgroundImage)
            <div class="sn-server-art" aria-hidden="true" style="background-image: url('{{ $backgroundImage }}');"></div>
        @endif

        @if ($actiongroup->isVisible())
            <div class="sn-server-powers" x-on:click.stop>
                {{ $actiongroup }}
            </div>
        @endif

        <div class="sn-server-head">
            @if ($isOffline)
                <span class="status-dot status-dot-{{ $statusTone }} mt-1.5" aria-hidden="true"></span>
                <div class="min-w-0 flex-1">
                    <h2 class="truncate text-[13px] font-semibold leading-5 text-foreground">{{ $server->name }}</h2>
                    <p class="flex flex-wrap items-center gap-x-1.5 text-[11px] text-muted-foreground">
                        <span>{{ $condition->getLabel() }}</span>
                        <span aria-hidden="true">&middot;</span>
                        <span class="font-mono tabular-nums">{{ $server->formatResource(\App\Enums\ServerResourceType::Uptime) }}</span>
                    </p>
                </div>
            @else
                <span class="status-dot status-dot-{{ $statusTone }} mt-1.5" aria-hidden="true"></span>
                <div class="min-w-0 flex-1 pe-12">
                    <div class="flex min-w-0 items-baseline gap-2">
                        <h2 class="min-w-0 truncate text-[13px] font-semibold leading-5 text-foreground">{{ $server->name }}</h2>
                        <span class="shrink-0 font-mono text-[11px] tabular-nums text-muted-foreground">
                            {{ $server->formatResource(\App\Enums\ServerResourceType::Uptime) }}
                        </span>
                    </div>
                    @if ($server->description)
                        <p class="truncate text-[11px] leading-4 text-muted-foreground">{{ Str::limit($server->description, 48, preserveWords: true) }}</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="sn-server-body">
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
                    'name' => 'CPU',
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
                    'name' => 'Memory',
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
                    'name' => 'Disk',
                    'getState' => $getState,
                    'getMaxValue' => $getMaxValue,
                    'getProgressPercentage' => $getProgressPercentage,
                    'getProgressLabel' => $getProgressLabel,
                    'getProgressStatus' => $getProgressStatus,
                    'getProgressColor' => $getProgressColor,
                ])
            </div>
        </div>

        <div class="sn-server-foot">
            <span>{{ trans('server/dashboard.network') }}</span>
            <span class="sn-server-addr">{{ $server->allocation?->display_address ?? trans('server/dashboard.none') }}</span>
        </div>
    </div>
</div>
