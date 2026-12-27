@php
    $value = $getValue();
    $label = $getLabel();
    $labelKey = strtolower(trim(strip_tags((string) $label)));
    $valueKey = strtolower(trim(strip_tags((string) $value)));

    $icon = match ($labelKey) {
        'cpu', 'cpu usage' => 'tabler-cpu',
        'memory', 'memory usage' => 'tabler-server-2',
        'disk', 'disk usage' => 'tabler-database',
        'status' => 'tabler-activity',
        'address', 'network' => 'tabler-network',
        'name' => 'tabler-server',
        'uptime' => 'tabler-clock',
        default => 'tabler-chart-dots',
    };

    $statusTone = match (true) {
        $labelKey !== 'status' => 'muted',
        str_contains($valueKey, 'run') => 'success',
        str_contains($valueKey, 'offline'), str_contains($valueKey, 'exited'), str_contains($valueKey, 'dead'), str_contains($valueKey, 'missing') => 'danger',
        str_contains($valueKey, 'start'), str_contains($valueKey, 'restart'), str_contains($valueKey, 'stop'), str_contains($valueKey, 'pause'), str_contains($valueKey, 'remov') => 'warning',
        default => 'muted',
    };
@endphp

<div class="fi-small-stat-block relative flex w-full min-w-0 flex-col justify-center gap-1 overflow-hidden bg-card px-3.5 py-2.5 text-card-foreground">
    <span class="flex min-w-0 items-center gap-1.5 text-[11px] font-semibold uppercase tracking-[0.05em] text-muted-foreground">
        <x-filament::icon :icon="$icon" class="h-3.5 w-3.5 shrink-0" />
        <span class="truncate">{{ $label }}</span>

        @if ($labelKey === 'status')
            <span @class(['status-dot ml-auto', 'status-dot-' . $statusTone]) aria-hidden="true"></span>
        @endif
    </span>

    @if ($isCopyable($value))
        <span class="flex min-w-0 cursor-pointer items-baseline gap-1" x-on:click="
            navigator.clipboard.writeText(@js($value));
            $tooltip(@js($getCopyMessage($value)), {
                theme: $store.theme,
                timeout: 2000,
            })">
            <span class="truncate font-mono text-[15px] font-medium leading-tight tabular-nums text-foreground">{{ $value }}</span>
        </span>
    @else
        <span class="truncate font-mono text-[15px] font-medium leading-tight tabular-nums text-foreground">{{ $value }}</span>
    @endif
</div>
