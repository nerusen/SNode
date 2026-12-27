<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $config->get('ui.title', 'SNode - API Docs') }}</title>

    <script src="https://unpkg.com/@stoplight/elements@8.3.4/web-components.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/@stoplight/elements@8.3.4/styles.min.css">

    <style>
        /* Mock the panel's zinc + blue tokens inside the Stoplight shadow tree. */
        :root {
            --bg: #fafafa;
            --card: #ffffff;
            --fg: #18181b;
            --muted: #52525b;
            --border: #e4e4e7;
            --accent: #2563eb;
        }
        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #18181b;
                --card: #212124;
                --fg: #f4f4f5;
                --muted: #a1a1aa;
                --border: rgba(255, 255, 255, 0.08);
                --accent: #60a5fa;
            }
        }
        html, body { height: 100%; margin: 0; background: var(--bg); color: var(--fg); }
        elements-api {
            font-family: Inter, ui-sans-serif, system-ui, sans-serif;
            --color-bg: var(--bg);
            --color-canvas: var(--card);
            --color-canvas-tint: var(--card);
            --color-text: var(--fg);
            --color-text-secondary: var(--muted);
            --color-border: var(--border);
            --color-primary: var(--accent);
            --color-primary-tint: color-mix(in oklab, var(--accent) 12%, transparent);
        }
    </style>

    <script>
        const savedTheme = localStorage.getItem('theme');
        const theme = savedTheme === 'system'
            ? (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
            : savedTheme ?? 'dark';

        document.documentElement.setAttribute('data-theme', theme);
        document.documentElement.classList.toggle('dark', theme === 'dark');

        const originalFetch = window.fetch;

        // intercept TryIt requests and add the XSRF-TOKEN header,
        // which is necessary for Sanctum cookie-based authentication to work correctly
        window.fetch = (url, options) => {
            const CSRF_TOKEN_COOKIE_KEY = "XSRF-TOKEN";
            const CSRF_TOKEN_HEADER_KEY = "X-XSRF-TOKEN";
            const getCookieValue = (key) => {
                const cookie = document.cookie.split(';').find((cookie) => cookie.trim().startsWith(key));
                return cookie?.split("=")[1];
            };

            const updateFetchHeaders = (headers, headerKey, headerValue) => {
                if (headers instanceof Headers) {
                    headers.set(headerKey, headerValue);
                } else if (Array.isArray(headers)) {
                    headers.push([headerKey, headerValue]);
                } else if (headers) {
                    headers[headerKey] = headerValue;
                }
            };
            const csrfToken = getCookieValue(CSRF_TOKEN_COOKIE_KEY);
            if (csrfToken) {
                const { headers = new Headers() } = options || {};
                updateFetchHeaders(headers, CSRF_TOKEN_HEADER_KEY, decodeURIComponent(csrfToken));
                return originalFetch(url, {
                    ...options,
                    headers,
                });
            }

            return originalFetch(url, options);
        };
    </script>
</head>
<body style="height: 100vh; overflow-y: hidden">
<elements-api
    id="docs"
    tryItCredentialsPolicy="{{ $config->get('ui.try_it_credentials_policy', 'include') }}"
    router="hash"
    @if($config->get('ui.hide_try_it')) hideTryIt="true" @endif
    logo="{{ $config->get('ui.logo') }}"
/>
<script>
    (async () => {
        const docs = document.getElementById('docs');
        docs.apiDescriptionDocument = @json($spec);
    })();
</script>
</body>
</html>
