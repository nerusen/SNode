<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Documentation</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-background text-foreground min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md rounded-lg border border-border bg-card px-4 py-4 text-card-foreground">
        <h1 class="mb-3 flex items-baseline gap-1.5 text-[22px] leading-tight">
            <span class="font-sans font-semibold tracking-tight text-foreground">API</span>
            <span class="font-display italic text-muted-foreground/80">Documentation</span>
        </h1>

        <div class="grid gap-2">
            <a href="/docs/api/application" class="inline-flex h-8 items-center rounded-md border border-border px-3 text-[13px] font-medium hover:bg-accent hover:text-accent-foreground">
                Application API
            </a>
            <a href="/docs/api/client" class="inline-flex h-8 items-center rounded-md border border-border px-3 text-[13px] font-medium hover:bg-accent hover:text-accent-foreground">
                Client API
            </a>
        </div>

        <p class="mt-3 text-xs text-muted-foreground">
            You need to be logged in to view the API docs.
        </p>
    </div>
</body>
</html>
