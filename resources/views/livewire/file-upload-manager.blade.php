@assets
    @vite('resources/js/file-uploader.js')
@endassets

<div
    x-data="fileUploader(@js([
        'success' => trans('server/file.actions.upload.success'),
        'failed' => trans('server/file.actions.upload.failed'),
        'partialFailure' => trans('server/file.actions.upload.partial_failure'),
        'tooLarge' => trans('server/file.actions.upload.too_large'),
        'uploadFailed' => trans('server/file.actions.upload.error'),
        'networkError' => trans('server/file.actions.upload.network_error'),
        'tokenFailed' => trans('server/file.actions.upload.token_failed'),
        'sessionExpired' => trans('server/file.actions.upload.session_expired'),
        'cancelled' => trans('server/file.actions.upload.cancelled'),
        'useBinaryPrefix' => config('panel.use_binary_prefix'),
        'locale' => user()?->language ?? 'en',
    ]))"
    @server-file-upload.window="enqueue($event.detail)"
    @keydown.escape.window="open &amp;&amp; (busy ? (minimized = true) : close())"
>
    {{-- Minimised state stays a single quiet bar with the only two controls that matter. --}}
    <div
        x-show="open && minimized"
        x-cloak
        class="fixed bottom-4 end-4 z-50 flex items-center gap-3 rounded-lg border border-border bg-card px-3 py-2 text-xs text-card-foreground shadow-lg"
    >
        <span class="font-mono text-sm font-medium tabular-nums text-foreground">
            <span x-text="finishedCount"></span> / <span x-text="queue.length"></span>
        </span>
        <span class="hidden h-1 w-24 overflow-hidden rounded-full bg-muted sm:block">
            <span class="block h-full bg-primary transition-[width]" :style="`width: ${queue.length ? (finishedCount / queue.length) * 100 : 0}%`"></span>
        </span>
        <button type="button" @click="minimized = false" class="font-medium text-primary hover:underline">
            {{ trans('server/file.actions.upload.restore') }}
        </button>
    </div>

    <div
        x-show="open && !minimized"
        x-cloak
        class="fixed inset-0 z-50 flex items-end justify-center bg-black/50 p-0 backdrop-blur-sm sm:items-center sm:p-4"
    >
        <div
            x-trap.noscroll="open && !minimized"
            role="dialog"
            :aria-modal="open && !minimized ? 'true' : null"
            aria-labelledby="file-upload-heading"
            class="flex max-h-[70vh] w-full max-w-2xl flex-col overflow-hidden rounded-t-lg border border-border bg-card text-sm text-card-foreground sm:max-h-[60vh] sm:rounded-lg"
        >
            <div class="flex items-start justify-between gap-3 border-b border-border px-4 py-3">
                <div class="min-w-0">
                    <h3 id="file-upload-heading" class="text-[13px] font-semibold text-foreground">
                        {{ trans('server/file.actions.upload.header') }}
                    </h3>
                    <p
                        class="text-xs text-muted-foreground"
                        x-show="!confirming"
                        aria-live="polite"
                        x-text="@js(trans('server/file.actions.upload.progress')).replace(':done', finishedCount).replace(':total', queue.length)"
                    ></p>
                </div>

                <div class="flex flex-shrink-0 items-center gap-1">
                    <button
                        type="button"
                        x-show="retryable.length && !confirming"
                        @click="retryFailed()"
                        class="rounded-md px-2 py-1 text-xs font-medium text-primary hover:bg-accent"
                        x-text="@js(trans('server/file.actions.upload.retry_failed')).replace(':count', retryable.length)"
                    ></button>
                    <button
                        type="button"
                        x-show="busy"
                        @click="minimized = true"
                        class="rounded-md px-2 py-1 text-xs font-medium text-muted-foreground hover:bg-accent hover:text-foreground"
                    >
                        {{ trans('server/file.actions.upload.minimize') }}
                    </button>
                    <button
                        type="button"
                        x-show="busy"
                        @click="cancelAll()"
                        class="rounded-md px-2 py-1 text-xs font-medium text-destructive hover:bg-destructive/10"
                    >
                        {{ trans('server/file.actions.upload.cancel') }}
                    </button>
                    <button
                        type="button"
                        x-show="!busy"
                        @click="close()"
                        class="rounded-md px-2 py-1 text-xs font-medium text-muted-foreground hover:bg-accent hover:text-foreground"
                    >
                        {{ trans('server/file.actions.upload.close') }}
                    </button>
                </div>
            </div>

            <div x-show="confirming" class="flex flex-col gap-3 px-4 py-4">
                <p class="text-[13px] text-foreground"
                   x-text="@js(trans('server/file.actions.upload.large_batch')).replace(':count', confirming?.files.length ?? 0)"></p>
                <div class="flex items-center gap-2">
                    <x-filament::button type="button" size="sm" x-on:click="confirmLargeBatch()">
                        {{ trans('server/file.actions.upload.upload_anyway') }}
                    </x-filament::button>
                    <x-filament::button type="button" size="sm" color="gray" x-on:click="close()">
                        {{ trans('server/file.actions.upload.cancel') }}
                    </x-filament::button>
                </div>
            </div>

            <div x-show="!confirming" class="min-h-0 flex-1 overflow-y-auto">
                <table class="w-full border-collapse text-left">
                    <thead class="sticky top-0 z-10 bg-card">
                        <tr class="border-b border-border text-[11px] uppercase tracking-[0.05em] text-muted-foreground">
                            <th scope="col" class="px-4 py-2 font-semibold">{{ trans('server/file.name') }}</th>
                            <th scope="col" class="px-2 py-2 text-right font-semibold">{{ trans('server/file.size') }}</th>
                            <th scope="col" class="px-4 py-2 text-right font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="entry in queue" :key="entry.id">
                            <tr class="border-b border-border last:border-0">
                                <td class="max-w-0 px-4 py-2.5">
                                    <div class="truncate font-mono text-xs text-foreground"
                                         x-text="(entry.path ? entry.path + '/' : '') + entry.name"></div>
                                    <div x-show="entry.status === 'error'" class="mt-0.5 text-xs text-destructive" x-text="entry.error"></div>
                                </td>
                                <td class="whitespace-nowrap px-2 py-2.5 text-right font-mono text-xs tabular-nums text-muted-foreground"
                                    x-text="formatBytes(entry.size)"></td>
                                <td class="px-4 py-2.5 text-right">
                                    <div x-show="entry.status === 'uploading' || entry.status === 'complete'" class="flex items-center justify-end gap-2">
                                        <span class="h-1 w-16 overflow-hidden rounded-full bg-muted">
                                            <span class="block h-full bg-primary" :style="`width: ${entry.progress}%`"></span>
                                        </span>
                                        <span class="w-9 font-mono text-xs tabular-nums text-foreground" x-text="`${entry.progress}%`"></span>
                                        <span x-show="entry.status === 'uploading' && entry.speed > 0"
                                              class="hidden font-mono text-xs text-muted-foreground sm:inline"
                                              x-text="formatSpeed(entry.speed)"></span>
                                    </div>
                                    <span x-show="entry.status === 'pending'" class="text-xs text-muted-foreground">&hellip;</span>
                                    <button
                                        type="button"
                                        x-show="entry.status === 'error'"
                                        @click="retry(entry)"
                                        class="text-xs font-medium text-primary hover:underline"
                                    >
                                        {{ trans('server/file.actions.upload.retry') }}
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
