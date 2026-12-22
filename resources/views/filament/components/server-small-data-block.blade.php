<div class="fi-small-stat-block grid w-full grid-flow-row content-center gap-1 overflow-hidden bg-white px-3 py-2.5 dark:bg-gray-900 sm:px-3.5 sm:py-3">
@if ($isCopyable($value = $getValue()))
    <span class="flex min-w-0 cursor-pointer flex-col gap-1" x-on:click="
        navigator.clipboard.writeText(@js($value));
        $tooltip(@js($getCopyMessage($value)), {
        theme: $store.theme,
        timeout: 2000,
    })">
@else
    <span class="flex min-w-0 flex-col gap-1">
@endif
        <span class="truncate text-[10px] font-medium uppercase leading-tight tracking-wider text-gray-500 dark:text-gray-400">
            {{ $getLabel() }}
        </span>
        <span class="truncate text-[13px] font-semibold leading-tight tabular-nums sm:text-sm">
            {{ $value }}
        </span>
    </span>
</div>
