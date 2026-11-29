<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>PHP Gallery</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-base-200">
    <header class="bg-base-100 shadow-sm">
        <nav class="navbar mx-auto max-w-5xl px-4" aria-label="Main navigation">
            <a href="/" class="flex-1 text-xl font-bold">PHP Gallery</a>
            <a href="/upload" class="btn btn-primary">Upload image</a>
        </nav>
        @if (session('upload_authenticated') === true)
            <form method="POST" action="/logout">
                @csrf
                <button type="submit" class="btn btn-ghost">Log out</button>
            </form>
        @endif
    </header>
    <main class="mx-auto max-w-5xl p-6">
        {{ $slot }}
    </main>
</body>
</html>
