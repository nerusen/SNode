@php
    $currentValue = $getState();
    $maxValue = $getMaxValue();
    $status = $getProgressStatus();
    $percentage = $getProgressPercentage();
    $label = $getProgressLabel();
    $isDanger = $status === 'danger';

    $fill = match ($status) {
        'danger' => 'var(--destructive)',
        'warning' => 'var(--warning)',
        default => 'var(--primary)',
    };
@endphp

<div class="fi-ta-text block w-full min-w-0">
    <div class="flex flex-col gap-1">
        <div
            class="relative h-1.5 w-full overflow-hidden rounded-full bg-muted"
            role="progressbar"
            aria-valuenow="{{ $currentValue }}"
            aria-valuemin="0"
            aria-valuemax="{{ $maxValue ?? 100 }}"
            aria-label="{{ $label }}"
        >
            <div
                class="h-full rounded-full transition-all duration-300 ease-in-out"
                style="width: {{ $percentage }}%; background-color: {{ $fill }};"
            ></div>
        </div>
        <span
            @class([
                'truncate text-center text-[11px] tabular-nums',
                'font-semibold text-destructive' => $isDanger,
                'text-muted-foreground' => ! $isDanger,
            ])
            @if($isDanger)
                role="status"
                aria-live="assertive"
            @endif
        >
            {{ $label }}
        </span>
    </div>
</div>
