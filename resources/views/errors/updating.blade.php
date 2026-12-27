{{-- Prerendered by `artisan down` during a panel update, so it must not depend on anything from the app. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="refresh" content="15">
    <title>SNode is updating</title>
    <style>
        @import url('https://fonts.bunny.net/css?family=inter:400,500,600|jetbrains-mono:400,500');
        :root {
            color-scheme: light dark;
            --bg: #fafafa;
            --fg: #18181b;
            --muted: #52525b;
            --card: #ffffff;
            --border: #e4e4e7;
            --accent: #2563eb;
        }
        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #18181b;
                --fg: #f4f4f5;
                --muted: #a1a1aa;
                --card: #212124;
                --border: rgba(255, 255, 255, 0.08);
                --accent: #60a5fa;
            }
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: var(--bg);
            color: var(--fg);
            font-family: Inter, ui-sans-serif, system-ui, sans-serif;
            font-size: 13px;
            line-height: 1.5;
        }
        main {
            width: 100%;
            max-width: 26rem;
            margin: 0.75rem;
            border: 1px solid var(--border);
            border-radius: 0.5rem;
            background: var(--card);
            overflow: hidden;
        }
        .bar {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1rem;
            border-bottom: 1px solid var(--border);
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-size: 11px;
        }
        .dot {
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            background: var(--accent);
            animation: pulse 1.6s ease-in-out infinite;
        }
        @media (prefers-reduced-motion: reduce) {
            .dot { animation: none; }
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.35; }
        }
        .body { padding: 1.25rem 1rem 1.375rem; }
        h1 {
            margin: 0 0 0.375rem;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: -0.02em;
        }
        p { margin: 0; color: var(--muted); }
        .progress {
            margin-top: 1rem;
            height: 3px;
            border-radius: 9999px;
            background: var(--border);
            overflow: hidden;
        }
        .progress span {
            display: block;
            width: 40%;
            height: 100%;
            background: var(--accent);
            animation: slide 1.8s ease-in-out infinite;
        }
        @media (prefers-reduced-motion: reduce) {
            .progress span { width: 100%; animation: none; }
        }
        @keyframes slide {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(250%); }
        }
    </style>
</head>
<body>
    <main>
        <div class="bar">
            <span class="dot" aria-hidden="true"></span>
            <span>snode &middot; maintenance</span>
        </div>
        <div class="body">
            <h1>SNode is updating</h1>
            <p>This usually takes a few minutes. The page reloads by itself once the update finishes.</p>
            <div class="progress" role="progressbar" aria-label="Update in progress"><span></span></div>
        </div>
    </main>
</body>
</html>
