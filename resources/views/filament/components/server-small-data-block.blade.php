@php
    $value = $getValue();
    $label = $getLabel();
    $labelKey = strtolower(trim(strip_tags((string) $label)));
    $valueKey = strtolower(trim(strip_tags((string) $value)));

    $icon = match ($labelKey) {
        'cpu' => 'tabler-cpu',
        'memory' => 'tabler-server-2',
        'disk' => 'tabler-database',
        'status' => 'tabler-activity',
        'address' => 'tabler-network',
        'name' => 'tabler-server',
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

<div class="fi-small-stat-block relative flex w-full min-w-0 flex-col justify-center gap-1.5 overflow-hidden bg-card p-3 text-card-foreground sm:p-4">
    <div class="flex items-center justify-between gap-2">
        <span class="flex min-w-0 items-center gap-1.5 text-xs font-medium text-muted-foreground">
            <x-filament::icon :icon="$icon" class="h-4 w-4 shrink-0" />
            <span class="truncate">{{ $label }}</span>
        </span>

        @if ($labelKey === 'status')
            <span class="inline-flex shrink-0 items-center justify-center rounded-full bg-muted px-1.5 py-0.5" aria-hidden="true">
                <span @class(['status-dot', 'status-dot-' . $statusTone])></span>
            </span>
        @endif
    </div>

    @if ($isCopyable($value))
        <span class="flex min-w-0 cursor-pointer items-baseline gap-1" x-on:click="
            navigator.clipboard.writeText(@js($value));
            $tooltip(@js($getCopyMessage($value)), {
                theme: $store.theme,
                timeout: 2000,
            })">
            <span class="truncate text-xl font-semibold leading-tight tabular-nums text-foreground">{{ $value }}</span>
        </span>
    @else
        <span class="truncate text-xl font-semibold leading-tight tabular-nums text-foreground">{{ $value }}</span>
    @endif
</div>
