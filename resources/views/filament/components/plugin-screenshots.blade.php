<div class="flex flex-col gap-3" x-data="{ current: null }">
    <div class="flex snap-x snap-mandatory gap-2 overflow-x-auto pb-1">
        @foreach (array_values($getState() ?? []) as $index => $url)
            <button
                type="button"
                x-on:click="current = {{ $index }}"
                aria-label="{{ trans('admin/plugin.hub.screenshot', ['number' => $index + 1]) }}"
                class="group relative shrink-0 snap-start overflow-hidden rounded-md border border-border bg-background transition-colors hover:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
            >
                <img
                    src="{{ $url }}"
                    alt=""
                    loading="lazy"
                    width="320"
                    height="176"
                    class="h-40 w-auto max-w-none object-cover"
                />
            </button>
        @endforeach
    </div>
</div>
