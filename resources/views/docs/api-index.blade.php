<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Documentation</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-background text-foreground min-h-screen flex items-center justify-center">
    <div class="bg-card text-card-foreground border border-border rounded-md py-8 px-8 max-w-md w-full">
        <h2 class="text-xl font-semibold tracking-tight mb-6">API Documentation</h2>

        <div class="grid gap-2">
            <a href="/docs/api/application" class="rounded-md border border-border px-3 py-2 text-sm font-medium hover:bg-accent hover:text-accent-foreground">
                Application API
            </a>
            <a href="/docs/api/client" class="rounded-md border border-border px-3 py-2 text-sm font-medium hover:bg-accent hover:text-accent-foreground">
                Client API
            </a>
        </div>

        <p class="mt-6 text-sm text-muted-foreground">
            You need to be logged in to view the API docs.
        </p>
    </div>
</body>
</html>
