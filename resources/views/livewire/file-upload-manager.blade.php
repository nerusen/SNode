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
    <div
        x-show="open && minimized"
        x-cloak
        class="fixed bottom-4 end-4 z-50 flex items-center gap-2 rounded-lg border border-border bg-card px-3 py-2 text-xs text-card-foreground shadow-lg sm:gap-3 sm:px-4 sm:py-3 sm:text-sm"
    >
        <span class="text-sm font-medium text-foreground">
            <span x-text="finishedCount"></span> / <span x-text="queue.length"></span>
        </span>
        <progress class="w-32" max="100" :value="queue.length ? (finishedCount / queue.length) * 100 : 0"></progress>
        <button
            type="button"
            @click="minimized = false"
            class="text-sm font-medium underline underline-offset-4 hover:text-muted-foreground"
        >
            {{ trans('server/file.actions.upload.restore') }}
        </button>
    </div>

    <div
        x-show="open && !minimized"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-background/80 p-4 backdrop-blur-sm"
    >
        <div
            x-trap.noscroll="open && !minimized"
            role="dialog"
            :aria-modal="open && !minimized ? 'true' : null"
            aria-labelledby="file-upload-heading"
            class="flex max-h-[50vh] w-full max-w-2xl flex-col overflow-hidden rounded-lg border border-border bg-card text-sm text-card-foreground shadow-xl"
        >
            <div class="flex items-center justify-between gap-2 border-b border-border px-3 py-2 sm:gap-4 sm:px-4 sm:py-3">
                <h3 id="file-upload-heading" class="text-sm font-medium text-foreground">
                    {{ trans('server/file.actions.upload.header') }}
                    <span
                        x-show="!confirming"
                        class="text-muted-foreground"
                        aria-live="polite"
                        x-text="@js(trans('server/file.actions.upload.progress')).replace(':done', finishedCount).replace(':total', queue.length)"
                    ></span>
                </h3>

                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        x-show="retryable.length && !confirming"
                        @click="retryFailed()"
                        class="text-xs font-medium underline underline-offset-4 hover:text-muted-foreground sm:text-sm"
                        x-text="@js(trans('server/file.actions.upload.retry_failed')).replace(':count', retryable.length)"
                    ></button>
                    <button
                        type="button"
                        x-show="busy"
                        @click="cancelAll()"
                        class="text-xs font-medium text-destructive hover:underline sm:text-sm"
                    >
                        {{ trans('server/file.actions.upload.cancel') }}
                    </button>
                    <button
                        type="button"
                        x-show="busy"
                        @click="minimized = true"
                        class="text-xs font-medium text-muted-foreground hover:text-foreground sm:text-sm"
                    >
                        {{ trans('server/file.actions.upload.minimize') }}
                    </button>
                    <button
                        type="button"
                        x-show="!busy"
                        @click="close()"
                        class="text-xs font-medium text-muted-foreground hover:text-foreground sm:text-sm"
                    >
                        {{ trans('server/file.actions.upload.close') }}
                    </button>
                </div>
            </div>

            <div x-show="confirming" class="flex flex-col gap-2 px-3 py-3 sm:gap-3 sm:px-4 sm:py-4">
                <p class="text-sm text-foreground"
                   x-text="@js(trans('server/file.actions.upload.large_batch')).replace(':count', confirming?.files.length ?? 0)"></p>
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="confirmLargeBatch()"
                        class="rounded-md bg-primary px-3 py-1.5 text-xs font-medium text-primary-foreground sm:text-sm"
                    >
                        {{ trans('server/file.actions.upload.upload_anyway') }}
                    </button>
                    <button
                        type="button"
                        @click="close()"
                        class="text-xs font-medium text-muted-foreground hover:text-foreground sm:text-sm"
                    >
                        {{ trans('server/file.actions.upload.cancel') }}
                    </button>
                </div>
            </div>

            <div x-show="!confirming" class="flex-1 overflow-y-auto">
                <table class="w-full divide-y divide-border">
                    <tbody class="divide-y divide-border bg-card">
                        <template x-for="entry in queue" :key="entry.id">
                            <tr class="transition duration-75 hover:bg-accent/40">
                                <td class="px-2 py-2 text-xs sm:px-3 sm:py-2.5">
                                    <div class="flex flex-col gap-y-1">
                                        <div
                                            class="max-w-xs truncate text-xs font-medium leading-5 text-foreground sm:text-sm"
                                            x-text="(entry.path ? entry.path + '/' : '') + entry.name"
                                        ></div>
                                        <div
                                            x-show="entry.status === 'error'"
                                            class="text-xs text-destructive"
                                            x-text="entry.error"
                                        ></div>
                                    </div>
                                </td>
                                <td class="px-2 py-2 text-right text-xs tabular-nums text-muted-foreground sm:px-3 sm:py-2.5 sm:text-sm" x-text="formatBytes(entry.size)"></td>
                                <td class="px-2 py-2 sm:px-3 sm:py-2.5">
                                    <div x-show="entry.status === 'uploading' || entry.status === 'complete'" class="flex items-center gap-2">
                                        <progress
                                            max="100"
                                            :value="entry.progress"
                                            :aria-label="entry.name"
                                            class="h-1.5 w-24 rounded-full"
                                        ></progress>
                                        <span class="text-xs font-medium tabular-nums text-foreground sm:text-sm" x-text="`${entry.progress}%`"></span>
                                        <span
                                            x-show="entry.status === 'uploading' && entry.speed > 0"
                                            class="text-xs text-muted-foreground sm:text-sm"
                                            x-text="formatSpeed(entry.speed)"
                                        ></span>
                                    </div>
                                    <span x-show="entry.status === 'pending'" class="text-xs text-muted-foreground sm:text-sm">
                                        &hellip;
                                    </span>
                                    <button
                                        type="button"
                                        x-show="entry.status === 'error'"
                                        @click="retry(entry)"
                                        class="text-xs font-medium underline underline-offset-4 hover:text-muted-foreground sm:text-sm"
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
