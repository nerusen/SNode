<div class="fi-small-stat-block grid grid-flow-row w-full px-2.5 py-2 rounded-md bg-white overflow-hidden overflow-x-auto ring-1 ring-gray-200 dark:bg-gray-900 dark:ring-white/10 sm:px-3 sm:py-2.5">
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
        <span class="text-[11px] font-medium leading-tight tracking-tight text-gray-500 dark:text-gray-400">
            {{ $getLabel() }}
        </span>
        <span class="text-[13px] font-medium leading-tight sm:text-sm">
            {{ $value }}
        </span>
    </span>
</div>
