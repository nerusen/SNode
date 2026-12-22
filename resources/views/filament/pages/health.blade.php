<x-filament-panels::page>
    @if (count($checkResults?->storedCheckResults ?? []))
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-6 mb-4">
            @foreach ($checkResults->storedCheckResults as $result)
                <div class="flex items-start gap-2 overflow-hidden rounded-md bg-white px-3 py-2.5 ring-1 ring-gray-200 dark:bg-gray-900 dark:ring-white/10 sm:gap-3 sm:px-4 sm:py-5">
                    <div class="flex justify-center items-center rounded-full p-1.5 {{ $this->backgroundColor($result->status) }}">
                        <x-filament::icon icon="{{ $this->icon($result->status) }}" class="h-4 w-4 sm:h-6 sm:w-6 {{ $this->iconColor($result->status) }}" />
                    </div>
                    <div>
                        <dd class="font-semibold text-sm text-gray-900 dark:text-white sm:text-xl">
                            {{ trans('admin/health.results.' . preg_replace('/\s+/', '', mb_strtolower($result->label)) . '.label') }}
                        </dd>
                        <dt class="text-xs font-medium text-gray-600 dark:text-gray-300 sm:text-sm">
                            @if (!empty($result->notificationMessage))
                                {{ $result->notificationMessage }}
                            @else
                                {{ $result->shortSummary }}
                            @endif
                        </dt>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if ($lastRanAt)
        <div class="text-xs text-center font-medium sm:text-base {{ $lastRanAt->diffInMinutes() > 5 ? 'text-red-500 dark:text-red-400' : 'text-gray-400 dark:text-gray-200' }}">
            {{ trans('admin/health.checked', ['time' => $lastRanAt->diffForHumans()]) }}
        </div>
    @endif
</x-filament-panels::page>
