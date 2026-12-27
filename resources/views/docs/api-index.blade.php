<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Documentation</title>
    @vite('resources/css/app.css')
</head>
<body class="flex min-h-screen items-center justify-center bg-background p-4 text-foreground">
    <main class="w-full max-w-sm overflow-hidden rounded-lg border border-border bg-card text-card-foreground">
        <header class="border-b border-border px-4 py-3">
            <h1 class="text-[13px] font-semibold tracking-tight text-foreground">API documentation</h1>
            <p class="mt-0.5 text-xs text-muted-foreground">
                You need to be signed in to open either reference.
            </p>
        </header>

        <div class="flex flex-col divide-y divide-border">
            <a href="/docs/api/application" class="group flex items-center justify-between gap-3 px-4 py-3 transition-colors hover:bg-accent focus-visible:bg-accent focus-visible:outline-none">
                <span class="min-w-0">
                    <span class="block text-[13px] font-medium text-foreground">Application API</span>
                    <span class="block text-xs text-muted-foreground">Manage servers, users, nodes.</span>
                </span>
                <x-filament::icon icon="tabler-arrow-up-right" class="h-4 w-4 shrink-0 text-muted-foreground transition-colors group-hover:text-primary" />
            </a>

            <a href="/docs/api/client" class="group flex items-center justify-between gap-3 px-4 py-3 transition-colors hover:bg-accent focus-visible:bg-accent focus-visible:outline-none">
                <span class="min-w-0">
                    <span class="block text-[13px] font-medium text-foreground">Client API</span>
                    <span class="block text-xs text-muted-foreground">Everything scoped to one server.</span>
                </span>
                <x-filament::icon icon="tabler-arrow-up-right" class="h-4 w-4 shrink-0 text-muted-foreground transition-colors group-hover:text-primary" />
            </a>
        </div>
    </main>
</body>
</html>
