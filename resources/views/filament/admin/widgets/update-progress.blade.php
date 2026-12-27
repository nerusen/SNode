<x-filament-widgets::widget>
    <div
        x-data="{
            status: @js($status),
            steps: @js($steps),
            states: @js($states),
            timer: null,
            get active() { return ['queued', 'running'].includes(this.status?.state) },
            get headline() {
                const template = this.states[this.status?.state] ?? ''
                return template.replace(':from', this.status?.from ?? '').replace(':to', this.status?.to ?? '')
            },
            stepState(step) {
                const keys = Object.keys(this.steps)
                const current = keys.indexOf(this.status?.state === 'succeeded' ? keys.length : this.status?.step)
                const index = keys.indexOf(step)
                if (this.status?.state === 'succeeded') return 'done'
                if (current === -1) return 'pending'
                if (index < current) return 'done'
                if (index === current) return this.active ? 'running' : 'failed'
                return 'pending'
            },
            async poll() {
                try {
                    const response = await fetch(@js($statusUrl), { headers: { Accept: 'application/json' }, credentials: 'same-origin', cache: 'no-store' })
                    if (!response.ok) return
                    const wasActive = this.active
                    this.status = await response.json()
                    this.$nextTick(() => { if (this.$refs.log) this.$refs.log.scrollTop = this.$refs.log.scrollHeight })
                    if (wasActive && !this.active) {
                        clearInterval(this.timer)
                        setTimeout(() => window.location.reload(), 1500)
                    }
                } catch (e) {
                    // The panel is mid-swap, try again on the next tick.
                }
            },
            init() {
                if (this.active) this.timer = setInterval(() => this.poll(), 2000)
            },
        }"
    >
        <section class="overflow-hidden rounded-lg border border-border bg-card text-card-foreground">
            <header class="flex flex-wrap items-center justify-between gap-2 border-b border-border px-4 py-3">
                <div class="flex items-center gap-2">
                    <span @class([
                        'status-dot',
                        'status-dot-primary' => true,
                    ]) x-show="active" aria-hidden="true"></span>
                    <h2 class="text-[13px] font-semibold text-foreground">
                        {{ trans('admin/update.progress.heading') }}
                    </h2>
                </div>

                <template x-if="!active && status?.state !== 'rollback_failed'">
                    <button
                        type="button"
                        wire:click="dismiss"
                        class="rounded-md border border-border bg-card px-2.5 py-1 text-xs font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-foreground"
                    >
                        {{ trans('admin/update.progress.dismiss') }}
                    </button>
                </template>
            </header>

            <div class="flex flex-col gap-3 px-4 py-3.5">
                <p
                    class="text-[13px] font-medium text-foreground"
                    x-text="headline"
                    x-bind:class="{
                        'text-success': status?.state === 'succeeded',
                        'text-destructive': ['failed', 'rollback_failed'].includes(status?.state),
                    }"
                ></p>

                <template x-if="status?.message">
                    <p class="whitespace-pre-line rounded-md border border-destructive/30 bg-destructive/5 px-3 py-2 font-mono text-xs text-destructive" x-text="status.message"></p>
                </template>

                {{-- Step list: check, spinner, cross, or empty circle per state. --}}
                <ol class="flex flex-col divide-y divide-border border-y border-border">
                    <template x-for="(label, step) in steps" x-bind:key="step">
                        <li class="flex items-center gap-2.5 py-2 text-[13px]">
                            <span class="inline-flex w-4 justify-center" x-show="stepState(step) === 'done'">
                                <x-filament::icon icon="tabler-check" class="h-4 w-4 text-success" />
                            </span>
                            <span class="inline-flex w-4 justify-center" x-show="stepState(step) === 'running'">
                                <x-filament::loading-indicator class="h-4 w-4 text-primary" />
                            </span>
                            <span class="inline-flex w-4 justify-center" x-show="stepState(step) === 'failed'">
                                <x-filament::icon icon="tabler-x" class="h-4 w-4 text-destructive" />
                            </span>
                            <span class="inline-flex w-4 justify-center" x-show="stepState(step) === 'pending'">
                                <span class="h-1.5 w-1.5 rounded-full bg-border"></span>
                            </span>
                            <span
                                class="min-w-0 flex-1 truncate"
                                x-text="label"
                                x-bind:class="stepState(step) === 'pending' ? 'text-muted-foreground' : 'text-foreground'"
                            ></span>
                        </li>
                    </template>
                </ol>

                <details x-bind:open="status?.state === 'rollback_failed'" class="group">
                    <summary class="inline-flex cursor-pointer items-center gap-1.5 text-xs font-medium text-muted-foreground hover:text-foreground">
                        <x-filament::icon icon="tabler-terminal-2" class="h-3.5 w-3.5" />
                        {{ trans('admin/update.progress.log') }}
                    </summary>
                    <pre
                        x-ref="log"
                        class="mt-2 max-h-72 overflow-auto rounded-md border border-border bg-console p-3 font-mono text-[11px] leading-5 text-console-foreground"
                        x-text="(status?.log ?? []).join('\n')"
                    ></pre>
                </details>
            </div>
        </section>
    </div>
</x-filament-widgets::widget>
