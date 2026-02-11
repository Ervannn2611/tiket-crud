<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tiket CRUD</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                html { font-family: system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, 'Noto Sans', 'Helvetica Neue', Arial, 'Apple Color Emoji', 'Segoe UI Emoji'; }
            </style>
        @endif
    </head>
    <body class="min-h-screen bg-gradient-to-br from-[#f7f9fc] via-[#f4f7fe] to-[#eef2ff] text-slate-800">
        <header class="border-b border-slate-200/70 bg-white/80 backdrop-blur sticky top-0 z-50 shadow-sm">
            <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">
                <a href="{{ route('tickets.index') }}" class="font-semibold tracking-tight">Tiket Admin</a>
                <nav class="flex items-center gap-2">
                    <a href="{{ route('tickets.create') }}" class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-500 shadow-sm transition-colors">Tambah</a>
                </nav>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-6 py-8">
            @if (session('success'))
                <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 p-3 shadow-sm transition">
                    <div class="flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                        <button type="button" class="px-2 hover:opacity-70 transition" onclick="this.parentElement.parentElement.remove()">×</button>
                    </div>
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 text-rose-800 p-3 shadow-sm transition">
                    <div class="flex items-center justify-between">
                        <span>{{ session('error') }}</span>
                        <button type="button" class="px-2 hover:opacity-70 transition" onclick="this.parentElement.parentElement.remove()">×</button>
                    </div>
                </div>
            @endif
            @yield('content')
        </main>
    </body>
</html>
