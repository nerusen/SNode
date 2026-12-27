@php
    $currentValue = $getState();
    $maxValue = $getMaxValue();
    $status = $getProgressStatus();
    $percentage = $getProgressPercentage();
    $label = $getProgressLabel();
    $name = $name ?? null;
    $isDanger = $status === 'danger';

    $tone = match ($status) {
        'danger' => 'danger',
        'warning' => 'warning',
        default => 'primary',
    };
@endphp

<div class="fi-ta-text sn-metric w-full min-w-0">
    {{-- Card mode passes `name`; a plain table column shows only the value, right-aligned. --}}
    <div @class(['sn-metric-head', 'justify-end' => ! $name])>
        @if ($name)
            <span @class([
                'sn-metric-label',
                'text-destructive' => $isDanger,
            ])>{{ $name }}</span>
        @endif

        <span @class([
            'sn-metric-value',
            'text-destructive' => $isDanger,
            'text-muted-foreground' => ! $isDanger && ! $name,
        ])>{{ $label }}</span>
    </div>

    <div
        class="sn-meter"
        role="progressbar"
        aria-valuenow="{{ $currentValue }}"
        aria-valuemin="0"
        aria-valuemax="{{ $maxValue ?? 100 }}"
        aria-label="{{ $name ? $name . ': ' . $label : $label }}"
        @if ($isDanger)
            aria-live="assertive"
        @endif
    >
        <div
            class="sn-meter-fill"
            data-tone="{{ $tone }}"
            style="width: {{ $percentage }}%;"
        ></div>
    </div>
</div>
