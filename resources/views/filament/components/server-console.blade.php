<x-filament::widget>
    @assets
    @php
        $userFont = (string) user()?->getCustomization(\App\Enums\CustomizationKey::ConsoleFont);
        $userFontSize = (int) user()?->getCustomization(\App\Enums\CustomizationKey::ConsoleFontSize);
        $userRows = (int) user()?->getCustomization(\App\Enums\CustomizationKey::ConsoleRows);

        $terminalPrelude = 'snode';

        $componentName = fn (string $class) => app('livewire.finder')->normalizeName($class);
    @endphp
    @if($userFont !== "monospace")
        <link rel="preload" href="{{ asset("storage/fonts/{$userFont}.ttf") }}" as="font" crossorigin>
        <style>
            @font-face {
                font-family: '{{ $userFont }}';
                src: url('{{ asset("storage/fonts/{$userFont}.ttf") }}');
            }
        </style>
    @endif
    @vite(['resources/js/console.js', 'resources/css/console.css'])
    @endassets

    @include('filament.components.server-console-frame')

    @script
    <script>
        const consoleThemes = {
            dark: {
                background: '#131316',
                foreground: '#e4e4e7',
                cursor: 'transparent',
                black: '#18181b',
                red: '#fb7185',
                green: '#34d399',
                yellow: '#fbbf24',
                blue: '#60a5fa',
                magenta: '#c084fc',
                cyan: '#22d3ee',
                white: '#d4d4d8',
                brightBlack: '#52525b',
                brightRed: '#fda4af',
                brightGreen: '#6ee7b7',
                brightYellow: '#fcd34d',
                brightBlue: '#93c5fd',
                brightMagenta: '#d8b4fe',
                brightCyan: '#67e8f9',
                brightWhite: '#fafafa',
                selectionBackground: '#3f3f46',
                selectionForeground: '#fafafa'
            },
            light: {
                background: '#fafafa',
                foreground: '#18181b',
                cursor: 'transparent',
                black: '#18181b',
                red: '#be123c',
                green: '#047857',
                yellow: '#a16207',
                blue: '#1d4ed8',
                magenta: '#a21caf',
                cyan: '#0e7490',
                white: '#3f3f46',
                brightBlack: '#52525b',
                brightRed: '#e11d48',
                brightGreen: '#059669',
                brightYellow: '#ca8a04',
                brightBlue: '#2563eb',
                brightMagenta: '#c026d3',
                brightCyan: '#0891b2',
                brightWhite: '#18181b',
                selectionBackground: '#d4d4d8',
                selectionForeground: '#18181b'
            }
        };

        const currentConsoleTheme = () => document.documentElement.classList.contains('dark')
            ? consoleThemes.dark
            : consoleThemes.light;

        let theme = currentConsoleTheme();

        let options = {
            fontSize: {{ $userFontSize }},
            fontFamily: '{{ $userFont }}, monospace',
            lineHeight: 1.2,
            disableStdin: true,
            cursorStyle: 'underline',
            cursorInactiveStyle: 'underline',
            allowTransparency: false,
            minimumContrastRatio: 4.5,
            rows: {{ $userRows }},
            theme: theme
        };

        // Phones get the user's font choice but capped at 10px, because 14px wraps and
        // only fits a few columns; the DOM renderer makes 10px stay crisp.
        if (window.matchMedia('(max-width: 639px)').matches) {
            options.fontSize = Math.min(options.fontSize, 10);
            options.lineHeight = 1.1;
        }

        const { Terminal, FitAddon, WebLinksAddon, SearchAddon, SearchBarAddon } = window.Xterm;

        const terminal = new Terminal(options);
        const fitAddon = new FitAddon();
        const webLinksAddon = new WebLinksAddon();
        const searchAddon = new SearchAddon();
        const searchAddonBar = new SearchBarAddon({ searchAddon });
        // The DOM renderer is deliberate: the WebGL addon leaves stray black tiles over the
        // text while scrolling (a known texture-atlas artifact), and a server console gains
        // nothing from GPU rendering at this size.
        terminal.loadAddon(fitAddon);
        terminal.loadAddon(webLinksAddon);
        terminal.loadAddon(searchAddon);
        terminal.loadAddon(searchAddonBar);

        terminal.open(document.getElementById('terminal'));

        const applyConsoleTheme = () => {
            terminal.options.theme = currentConsoleTheme();
            terminal.refresh(0, terminal.rows - 1);
        };

        const themeObserver = new MutationObserver(applyConsoleTheme);
        themeObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });

        const colorSchemeMedia = window.matchMedia('(prefers-color-scheme: dark)');
        colorSchemeMedia.addEventListener('change', applyConsoleTheme);

        fitAddon.fit(); // Fixes SPA issues.

        window.addEventListener('load', () => {
            fitAddon.fit();
        });

        window.addEventListener('resize', () => {
            const isMobile = window.matchMedia('(max-width: 639px)').matches;
            const fontSize = isMobile ? Math.min({{ $userFontSize }}, 10) : {{ $userFontSize }};

            if (terminal.options.fontSize !== fontSize) {
                terminal.options.fontSize = fontSize;
            }

            terminal.options.lineHeight = isMobile ? 1.1 : 1.2;

            fitAddon.fit();
        });

        terminal.attachCustomKeyEventHandler((event) => {
            if ((event.ctrlKey || event.metaKey) && event.key === 'c') {
                navigator.clipboard.writeText(terminal.getSelection());
                return false;
            } else if ((event.ctrlKey || event.metaKey) && event.key === 'f') {
                event.preventDefault();
                searchAddonBar.show();
                return false;
            } else if (event.key === 'Escape') {
                searchAddonBar.hidden();
            }
            return true;
        });

        // The whole scrollback as plain text: xterm keeps the text without its colour codes,
        // and a line the terminal wrapped to fit its width is joined back to the one before it.
        const consoleText = () => {
            const buffer = terminal.buffer.active;
            const lines = [];
            for (let i = 0; i < buffer.length; i++) {
                const line = buffer.getLine(i);
                if (!line) {
                    continue;
                }
                const text = line.translateToString(true);
                if (line.isWrapped && lines.length) {
                    lines[lines.length - 1] += text;
                } else {
                    lines.push(text);
                }
            }
            while (lines.length && lines[lines.length - 1] === '') {
                lines.pop();
            }
            return lines.join('\n') + '\n';
        };

        document.getElementById('console-copy')?.addEventListener('click', () => {
            navigator.clipboard.writeText(consoleText())
                .then(() => new window.FilamentNotification().title(@js(trans('server/console.copied'))).success().send())
                .catch(() => new window.FilamentNotification().title(@js(trans('server/console.copy_failed'))).danger().send());
        });

        document.getElementById('console-download')?.addEventListener('click', () => {
            const now = new Date();
            const pad = (n) => String(n).padStart(2, '0');
            const stamp = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}_${pad(now.getHours())}-${pad(now.getMinutes())}-${pad(now.getSeconds())}`;
            const link = document.createElement('a');
            link.href = URL.createObjectURL(new Blob([consoleText()], { type: 'text/plain' }));
            link.download = `${@js(str(\Filament\Facades\Filament::getTenant()->name)->slug()->toString() ?: 'server')}-console-${stamp}.log`;
            link.click();
            setTimeout(() => URL.revokeObjectURL(link.href), 1000);
        });

        const TERMINAL_PRELUDE = '\u001b[1m\u001b[34m{{ $terminalPrelude }}@' + @js(\Filament\Facades\Filament::getTenant()->name) + ' ~ \u001b[0m';

        const handleConsoleOutput = (line, prelude = false) =>
            terminal.writeln((prelude ? TERMINAL_PRELUDE : '') + line.replace(/(?:\r\n|\r|\n)$/im, '') + '\u001b[0m');

        const handleTransferStatus = (status) =>
            status === 'failure' && terminal.writeln(TERMINAL_PRELUDE + 'Transfer has failed.\u001b[0m');

        const handleDaemonErrorOutput = (line) =>
            terminal.writeln(TERMINAL_PRELUDE + '\u001b[1m\u001b[41m\u001b[97m' + line.replace(/(?:\r\n|\r|\n)$/im, '') + '\u001b[0m');

        const handlePowerChangeEvent = (state) =>
            terminal.writeln(TERMINAL_PRELUDE + 'Server marked as ' + state + '...\u001b[0m');

        let socket;
        let reconnectAttempts = 0;
        let reconnectTimer = null;
        let tornDown = false;
        let authenticated = false;
        const pendingActions = [];

        window.ServerStats.configure({
            uuid: @js($this->server->uuid),
            binaryPrefix: @js((bool) config('panel.use_binary_prefix')),
            period: @js((int) user()?->getCustomization(\App\Enums\CustomizationKey::ConsoleGraphPeriod)),
            locale: @js(str_replace('_', '-', user()->language ?? 'en')),
            timezone: @js(user()->timezone ?? 'UTC'),
            offlineLabel: @js(\App\Enums\ContainerStatus::Offline->getLabel()),
            unknownLabel: @js(\App\Filament\Server\Widgets\ServerOverview::UNKNOWN),
            statusLabels: @js(collect(\App\Enums\ContainerStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->getLabel()])),
        });

        let statusIsLive = @js($this->server->status === null);

        const setStatText = (id, value) => {
            const element = document.getElementById(id);

            if (element) {
                element.textContent = value;
            }
        };

        const pushToWidgets = () => {
            Livewire.dispatchTo(@js($componentName(\App\Filament\Server\Widgets\ServerCpuChart::class)), 'updateChartData', { data: window.ServerStats.cpuData() });
            Livewire.dispatchTo(@js($componentName(\App\Filament\Server\Widgets\ServerMemoryChart::class)), 'updateChartData', { data: window.ServerStats.memoryData() });
            Livewire.dispatchTo(@js($componentName(\App\Filament\Server\Widgets\ServerNetworkChart::class)), 'updateChartData', { data: window.ServerStats.networkData() });
            Livewire.dispatchTo(@js($componentName(\App\Filament\Server\Widgets\ServerDiskIoChart::class)), 'updateChartData', { data: window.ServerStats.diskIoData() });

            const latest = window.ServerStats.latest();
            const state = window.ServerStats.state();

            if (latest) {
                setStatText('server-network-heading', `- \u2193${window.ServerStats.bytesToReadable(latest.rx)} - \u2191${window.ServerStats.bytesToReadable(latest.tx)}`);
                setStatText('server-disk-io-heading', latest.read == null
                    ? `- ${window.ServerStats.unknownLabel()}`
                    : `- R ${window.ServerStats.bytesToReadable(latest.read)} - W ${window.ServerStats.bytesToReadable(latest.write)}`);
                setStatText('server-stat-disk', latest.disk === 0 ? window.ServerStats.unknownLabel() : window.ServerStats.bytesToReadable(latest.disk));
            }

            // An offline server shows just the label, like the old PHP did, without the limit.
            const setUsage = (id, format) => {
                const element = document.getElementById(id);

                if (!element) {
                    return;
                }

                if (state === 'offline') {
                    element.textContent = window.ServerStats.offlineLabel();

                    return;
                }

                const value = state === null || !latest ? window.ServerStats.unknownLabel() : format(latest);

                element.textContent = value + (element.dataset.limit ?? '');
            };

            setUsage('server-stat-cpu', (sample) => `${window.ServerStats.formatNumber(sample.cpu, 2, 0)} %`);
            setUsage('server-stat-memory', (sample) => window.ServerStats.bytesToReadable(sample.memory));

            if (statusIsLive) {
                setStatText('server-stat-status', window.ServerStats.statusText());
            }
        };

        // The widgets load lazily, usually after the socket's first frames, and render
        // placeholders until the next frame; replay the latest values as each one loads.
        const widgetNames = @js(collect([
            \App\Filament\Server\Widgets\ServerOverview::class,
            \App\Filament\Server\Widgets\ServerCpuChart::class,
            \App\Filament\Server\Widgets\ServerMemoryChart::class,
            \App\Filament\Server\Widgets\ServerNetworkChart::class,
            \App\Filament\Server\Widgets\ServerDiskIoChart::class,
        ])->map($componentName)->values());

        const stopReplayingOnWidgetLoad = Livewire.hook('commit', ({ component, succeed }) => {
            if (widgetNames.includes(component.name)) {
                succeed(() => setTimeout(pushToWidgets));
            }
        });

        // send() throws while a reconnect attempt is still CONNECTING; a message
        // to a dead socket is dropped, exactly as it was before the retries.
        const sendToSocket = (payload) => {
            if (socket && socket.readyState === WebSocket.OPEN) {
                socket.send(JSON.stringify(payload));
            }
        };

        // Commands and power actions issued while reconnecting would be dropped
        // silently, so hold them until the new socket authenticates.
        const sendAction = (payload) => {
            if (authenticated && socket.readyState === WebSocket.OPEN) {
                sendToSocket(payload);
            } else {
                pendingActions.push(payload);
            }
        };

        const connect = () => {
            socket = new WebSocket("{{ $this->getSocket() }}");

            // A dropped socket would otherwise leave the page frozen at its last
            // values, so reconnect quietly and only raise the banner once that fails.
            socket.onclose = (event) => {
                authenticated = false;

                if (tornDown) {
                    return;
                }

                if (reconnectAttempts >= 5) {
                    $wire.dispatchSelf('websocket-error');

                    return;
                }

                reconnectAttempts++;
                reconnectTimer = setTimeout(connect, 2000);
            };

            socket.onmessage = function(websocketMessageEvent) {
                let { event, args } = JSON.parse(websocketMessageEvent.data);

                switch (event) {
                    case 'console output':
                    case 'install output':
                        handleConsoleOutput(args[0]);
                        break;
                    case 'install completed':
                        statusIsLive = true;
                        $wire.dispatch('refresh-sidebar');
                        $wire.dispatch('refresh-topbar');
                        $wire.dispatch('removeAlertBanner', { id: 'server_conflict' });
                        $wire.dispatch('console-status');
                        break;
                    case 'feature match':
                        Livewire.dispatch('mount-feature', { data: args[0] });
                        break;
                    case 'status':
                        handlePowerChangeEvent(args[0]);
                        window.ServerStats.setState(args[0]);
                        pushToWidgets();
                        $wire.dispatch('console-status', { state: args[0] });
                        break;
                    case 'transfer status':
                        handleTransferStatus(args[0]);
                        break;
                    case 'daemon error':
                        handleDaemonErrorOutput(args[0]);
                        break;
                    case 'stats':
                        if (window.ServerStats.push(args[0])) {
                            pushToWidgets();
                        }
                        break;
                    case 'auth success':
                        reconnectAttempts = 0;
                        authenticated = true;
                        sendToSocket({
                            'event': 'send logs',
                            'args': [null]
                        });
                        pendingActions.splice(0).forEach(sendToSocket);
                        break;
                    case 'token expiring':
                    case 'token expired':
                        $wire.dispatchSelf('token-request');
                        break;
                }
            };

            socket.onopen = (event) => {
                $wire.dispatchSelf('token-request');
            };
        };

        connect();

        const stopListeningForServerState = Livewire.on('setServerState', ({ state, uuid }) => {
            const serverUuid = "{{ $this->server->uuid }}";
            if (uuid !== serverUuid) {
                return;
            }

            sendAction({
                'event': 'set state',
                'args': [state]
            });
        });

        // wire:navigate swaps the page without unloading it, so close this server's
        // socket (and any pending reconnect) or it keeps feeding the next page's widgets.
        document.addEventListener('livewire:navigating', () => {
            tornDown = true;
            clearTimeout(reconnectTimer);
            stopListeningForServerState();
            stopReplayingOnWidgetLoad();
            themeObserver.disconnect();
            colorSchemeMedia.removeEventListener('change', applyConsoleTheme);
            socket?.close();
        }, { once: true });

        $wire.on('sendAuthRequest', ({ token }) => {
            sendToSocket({
                'event': 'auth',
                'args': [token]
            });
        });

        $wire.on('sendServerCommand', ({ command }) => {
            sendAction({
                'event': 'send command',
                'args': [command]
            });
        });
    </script>
    @endscript
</x-filament::widget>
