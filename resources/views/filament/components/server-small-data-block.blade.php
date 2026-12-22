<div class="fi-small-stat-block grid w-full grid-flow-row gap-0.5 overflow-hidden rounded-md bg-white px-2.5 py-2 ring-1 ring-gray-200 dark:bg-gray-900 dark:ring-white/10 sm:px-3 sm:py-2.5">
@if ($isCopyable($value = $getValue()))
    <span class="flex cursor-pointer flex-col gap-0.5" x-on:click="
        navigator.clipboard.writeText(@js($value));
        $tooltip(@js($getCopyMessage($value)), {
        theme: $store.theme,
        timeout: 2000,
    })">
@else
    <span class="flex flex-col gap-0.5">
@endif
        <span class="truncate text-[10px] font-medium uppercase leading-tight tracking-wider text-gray-500 dark:text-gray-400">
            {{ $getLabel() }}
        </span>
        <span class="truncate text-[13px] font-semibold leading-tight tabular-nums sm:text-sm">
            {{ $value }}
        </span>
    </span>
</div>
