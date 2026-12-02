
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Login | WAW CMS' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-6">

    <main class="w-full max-w-md rounded-2xl bg-white p-8 shadow-lg">
        <div class="mb-8 text-center">
            <h1 class="text-2xl font-bold text-slate-900">
                WAW CMS
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Website Administration
            </p>
        </div>

        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>
