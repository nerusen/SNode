@php
    $results = $checkResults?->storedCheckResults ?? [];
    $counts = collect($results)->countBy(fn ($result) => match ($result->status) {
        'ok' => 'success',
        'warning' => 'warning',
        'skipped' => 'info',
        'failed', 'crashed' => 'danger',
        default => 'muted',
    });
    $healthy = ($counts['success'] ?? 0) + ($counts['info'] ?? 0);
    $issues = ($counts['warning'] ?? 0) + ($counts['danger'] ?? 0);
    $lastRanTone = $lastRanAt && $lastRanAt->diffInMinutes() > 5 ? 'danger' : 'muted';
@endphp

<x-filament-panels::page class="fi-health-page">
    @if (count($results))
        {{-- One summary row first: the count of healthy vs. flagged checks is the answer to "is anything wrong". --}}
        <div class="grid grid-cols-2 gap-px overflow-hidden rounded-lg border border-border bg-border sm:grid-cols-4">
            <div class="flex flex-col gap-0.5 bg-card px-4 py-3">
                <span class="sn-eyebrow">{{ trans('admin/health.checks.successful') }}</span>
                <span class="font-mono text-lg font-semibold tabular-nums text-foreground">{{ $healthy }}</span>
            </div>
            <div class="flex flex-col gap-0.5 bg-card px-4 py-3">
                <span class="sn-eyebrow">{{ rtrim(trans('admin/health.checks.failed', ['checks' => ''])) }}</span>
                <span @class([
                    'font-mono text-lg font-semibold tabular-nums',
                    'text-destructive' => $issues > 0,
                    'text-foreground' => $issues === 0,
                ])>{{ $issues }}</span>
            </div>
            <div class="col-span-2 flex flex-wrap items-center gap-x-4 gap-y-1 bg-card px-4 py-3 text-xs">
                @foreach (['ok' => 'success', 'warning' => 'warning', 'skipped' => 'info', 'failed' => 'danger'] as $status => $tone)
                    <span class="inline-flex items-center gap-1.5 text-muted-foreground">
                        <span class="status-dot status-dot-{{ $tone }}" aria-hidden="true"></span>
                        {{ trans('admin/health.checks.status.' . $status) }}
                        <span class="font-mono tabular-nums text-foreground">{{ $counts[$tone] ?? 0 }}</span>
                    </span>
                @endforeach
            </div>
        </div>

        <div class="overflow-hidden rounded-lg border border-border bg-card">
            @foreach ($results as $result)
                @php
                    $tone = match ($result->status) {
                        'ok' => 'success',
                        'warning' => 'warning',
                        'skipped' => 'info',
                        'failed', 'crashed' => 'danger',
                        default => 'muted',
                    };
                @endphp

                <div class="sn-check">
                    <span class="sn-check-badge" data-tone="{{ $tone }}" aria-hidden="true">
                        <x-filament::icon icon="{{ $this->icon($result->status) }}" class="h-4 w-4" />
                    </span>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[13px] font-medium text-foreground">
                            {{ trans('admin/health.results.' . preg_replace('/\s+/', '', mb_strtolower($result->label)) . '.label') }}
                        </p>
                        <p class="mt-0.5 text-xs leading-5 text-muted-foreground">
                            @if (!empty($result->notificationMessage))
                                {{ $result->notificationMessage }}
                            @else
                                {{ $result->shortSummary }}
                            @endif
                        </p>
                    </div>

                    <span @class([
                        'shrink-0 self-start rounded-full px-2 py-0.5 text-[11px] font-medium',
                        'bg-success/15 text-success' => $tone === 'success',
                        'bg-warning/15 text-warning' => $tone === 'warning',
                        'bg-info/15 text-info' => $tone === 'info',
                        'bg-destructive/15 text-destructive' => $tone === 'danger',
                        'bg-muted text-muted-foreground' => $tone === 'muted',
                    ])>
                        {{ ucfirst((string) $result->status) }}
                    </span>
                </div>
            @endforeach
        </div>
    @else
        <div class="rounded-lg border border-dashed border-border bg-card px-4 py-10 text-center">
            <p class="text-[13px] font-medium text-foreground">{{ trans('admin/health.title') }}</p>
            <p class="mx-auto mt-1 max-w-sm text-xs leading-5 text-muted-foreground">
                {{ trans('admin/health.results.schedule.failed_not_ran') }}
            </p>
        </div>
    @endif

    @if ($lastRanAt)
        <div @class([
            'mt-3 flex items-center justify-center gap-1.5 text-xs',
            'text-destructive' => $lastRanTone === 'danger',
            'text-muted-foreground' => $lastRanTone === 'muted',
        ])>
            <x-filament::icon icon="tabler-clock" class="h-3.5 w-3.5" />
            <span>{{ trans('admin/health.checked', ['time' => $lastRanAt->diffForHumans()]) }}</span>
        </div>
    @endif
</x-filament-panels::page>

