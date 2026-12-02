<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Admin WAW' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>
<body class="min-h-screen bg-gray-100 text-gray-800">

    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        <aside class="w-64 bg-slate-900 text-white flex-shrink-0">

            <div class="px-6 py-5 border-b border-slate-700">
                <h1 class="text-xl font-bold">WAW CMS</h1>
                <p class="text-xs text-slate-400 mt-1">
                    Website Administration
                </p>
            </div>

            <nav class="p-4 space-y-2">

                <a href="{{ route('admin.dashboard') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                    Dashboard
                </a>

                <p class="px-4 pt-5 pb-2 text-xs uppercase text-slate-500">
                    Content Management
                </p>

                <a href="{{ route('admin.ride-facilities.index') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                    Ride Facilities
                </a>

                <a href="{{ route('admin.services.index') }}"
                class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium
                {{ request()->routeIs('admin.services.*')
                    ? 'bg-green-100 text-green-700'
                    : 'text-gray-600 hover:bg-gray-100' }}">
                    <span>Services</span>
                </a>

                <a href="{{ route('admin.support-facilities.index') }}"
                class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium
                {{ request()->routeIs('admin.support-facilities.*')
                    ? 'bg-green-100 text-green-700'
                    : 'text-gray-600 hover:bg-gray-100' }}">
                    <span>Support Facilities</span>
                </a>

            </nav>
        </aside>

        {{-- Main Content --}}
        <main class="flex-1 min-w-0">

            <header class="bg-white border-b px-8 py-5 flex justify-between items-center">
                <h2 class="font-semibold text-lg">
                    {{ $header ?? 'Dashboard' }}
                </h2>

                <div class="text-sm text-gray-500">
                    {{ auth()->user()->name ?? 'Administrator' }}
                </div>
            </header>

            <div class="p-8">
                {{ $slot }}
            </div>

        </main>

    </div>

    @livewireScripts
</body>
</html>