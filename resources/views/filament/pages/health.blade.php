@php
    $lastRanTone = $lastRanAt && $lastRanAt->diffInMinutes() > 5 ? 'danger' : 'muted';
@endphp

<x-filament-panels::page class="fi-health-page">
    @if (count($checkResults?->storedCheckResults ?? []))
        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 sm:gap-3">
            @foreach ($checkResults->storedCheckResults as $result)
                @php
                    $resultStatus = $result->status;
                    $tone = match ($resultStatus) {
                        'ok' => 'success',
                        'warning' => 'warning',
                        'skipped' => 'info',
                        'failed', 'crashed' => 'danger',
                        default => 'muted',
                    };
                @endphp

                <div class="flex items-start gap-2 rounded-lg border border-border bg-card p-3 text-card-foreground sm:p-4">
                    <div @class([
                        'flex shrink-0 items-center justify-center rounded-full p-1.5',
                        'bg-success/15 text-success' => $tone === 'success',
                        'bg-warning/15 text-warning' => $tone === 'warning',
                        'bg-info/15 text-info' => $tone === 'info',
                        'bg-destructive/15 text-destructive' => $tone === 'danger',
                        'bg-muted text-muted-foreground' => $tone === 'muted',
                    ])>
                        <x-filament::icon icon="{{ $this->icon($resultStatus) }}" class="h-4 w-4" />
                    </div>

                    <div class="min-w-0 flex-1">
                        <dd class="truncate text-sm font-medium text-foreground">
                            {{ trans('admin/health.results.' . preg_replace('/\s+/', '', mb_strtolower($result->label)) . '.label') }}
                        </dd>
                        <dt class="mt-0.5 text-xs text-muted-foreground">
                            @if (!empty($result->notificationMessage))
                                {{ $result->notificationMessage }}
                            @else
                                {{ $result->shortSummary }}
                            @endif
                        </dt>
                    </div>

                    <span @class([
                        'shrink-0 rounded-full px-2 py-0.5 text-xs font-medium',
                        'bg-success/15 text-success' => $tone === 'success',
                        'bg-warning/15 text-warning' => $tone === 'warning',
                        'bg-info/15 text-info' => $tone === 'info',
                        'bg-destructive/15 text-destructive' => $tone === 'danger',
                        'bg-muted text-muted-foreground' => $tone === 'muted',
                    ])>
                        {{ ucfirst((string) $resultStatus) }}
                    </span>
                </div>
            @endforeach
        </div>
    @endif

    @if ($lastRanAt)
        <div @class([
            'mt-3 text-center text-xs font-medium',
            'text-destructive' => $lastRanTone === 'danger',
            'text-muted-foreground' => $lastRanTone === 'muted',
        ])>
            {{ trans('admin/health.checked', ['time' => $lastRanAt->diffForHumans()]) }}
        </div>
    @endif
</x-filament-panels::page>
