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
        class="fixed bottom-4 end-4 z-50 flex items-center gap-2 rounded-md bg-white px-3 py-2 text-xs shadow-lg ring-1 ring-gray-200 dark:bg-gray-900 dark:ring-white/10 sm:gap-3 sm:px-4 sm:py-3 sm:text-sm"
    >
        <span class="text-sm font-medium text-gray-950 dark:text-white">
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
        class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4 dark:bg-gray-100/20"
    >
        <div
            x-trap.noscroll="open && !minimized"
            role="dialog"
            :aria-modal="open && !minimized ? 'true' : null"
            aria-labelledby="file-upload-heading"
            class="flex max-h-[50vh] w-full max-w-2xl flex-col overflow-hidden rounded-md bg-white text-sm shadow-lg ring-1 ring-gray-200 dark:bg-gray-900 dark:ring-white/10"
        >
            <div class="flex items-center justify-between gap-2 border-b border-gray-200 px-3 py-2 dark:border-gray-700 sm:gap-4 sm:px-6 sm:py-4">
                <h3 id="file-upload-heading" class="text-sm font-semibold text-gray-950 dark:text-white sm:text-lg">
                    {{ trans('server/file.actions.upload.header') }}
                    <span
                        x-show="!confirming"
                        class="text-gray-600 dark:text-gray-400"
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
                        class="text-xs font-medium text-danger-600 dark:text-danger-400 sm:text-sm"
                    >
                        {{ trans('server/file.actions.upload.cancel') }}
                    </button>
                    <button
                        type="button"
                        x-show="busy"
                        @click="minimized = true"
                        class="text-xs font-medium text-gray-600 dark:text-gray-400 sm:text-sm"
                    >
                        {{ trans('server/file.actions.upload.minimize') }}
                    </button>
                    <button
                        type="button"
                        x-show="!busy"
                        @click="close()"
                        class="text-xs font-medium text-gray-600 dark:text-gray-400 sm:text-sm"
                    >
                        {{ trans('server/file.actions.upload.close') }}
                    </button>
                </div>
            </div>

            <div x-show="confirming" class="flex flex-col gap-2 px-3 py-3 sm:gap-4 sm:px-6 sm:py-6">
                <p class="text-sm text-gray-950 dark:text-white"
                   x-text="@js(trans('server/file.actions.upload.large_batch')).replace(':count', confirming?.files.length ?? 0)"></p>
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="confirmLargeBatch()"
                        class="rounded-md bg-gray-900 px-2.5 py-1.5 text-xs font-medium text-white dark:bg-gray-50 dark:text-gray-900 sm:px-3 sm:py-2 sm:text-sm"
                    >
                        {{ trans('server/file.actions.upload.upload_anyway') }}
                    </button>
                    <button
                        type="button"
                        @click="close()"
                        class="text-xs font-medium text-gray-600 dark:text-gray-400 sm:text-sm"
                    >
                        {{ trans('server/file.actions.upload.cancel') }}
                    </button>
                </div>
            </div>

            <div x-show="!confirming" class="flex-1 overflow-y-auto">
                <table class="w-full divide-y divide-gray-200 dark:divide-white/5">
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-white/5 dark:bg-gray-900">
                        <template x-for="entry in queue" :key="entry.id">
                            <tr class="transition duration-75 hover:bg-gray-50 dark:hover:bg-white/5">
                                <td class="px-2 py-2 text-xs sm:px-3 sm:py-2.5">
                                    <div class="flex flex-col gap-y-1">
                                        <div
                                            class="max-w-xs truncate text-xs font-medium leading-5 text-gray-950 dark:text-white sm:text-sm sm:leading-6"
                                            x-text="(entry.path ? entry.path + '/' : '') + entry.name"
                                        ></div>
                                        <div
                                            x-show="entry.status === 'error'"
                                            class="text-xs text-danger-600 dark:text-danger-400"
                                            x-text="entry.error"
                                        ></div>
                                    </div>
                                </td>
                                <td class="px-2 py-2 text-xs text-gray-500 dark:text-gray-400 sm:px-3 sm:py-2.5 sm:text-sm" x-text="formatBytes(entry.size)"></td>
                                <td class="px-2 py-2 sm:px-3 sm:py-2.5">
                                    <div x-show="entry.status === 'uploading' || entry.status === 'complete'" class="flex items-center gap-2">
                                        <progress
                                            max="100"
                                            :value="entry.progress"
                                            :aria-label="entry.name"
                                            class="w-24"
                                        ></progress>
                                        <span class="text-xs font-medium text-gray-700 dark:text-gray-300 sm:text-sm" x-text="`${entry.progress}%`"></span>
                                        <span
                                            x-show="entry.status === 'uploading' && entry.speed > 0"
                                            class="text-xs text-gray-500 dark:text-gray-400 sm:text-sm"
                                            x-text="formatSpeed(entry.speed)"
                                        ></span>
                                    </div>
                                    <span x-show="entry.status === 'pending'" class="text-xs text-gray-500 dark:text-gray-400 sm:text-sm">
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
