<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Dashboard Wasit') · DN Roboco 2027</title>
    {{-- Kalau proyekmu sudah memakai Vite/Tailwind build, ganti baris ini dengan @vite(...) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <style> body { font-family: ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; } </style>
</head>
<body class="bg-gray-50 text-gray-700 antialiased">
    <header class="sticky top-0 z-20 border-b border-gray-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-4xl items-center justify-between gap-3 px-4 py-3">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-500 text-sm font-extrabold text-white">DN</span>
                <div class="leading-tight">
                    <p class="text-sm font-bold text-gray-800">DN Roboco 2027</p>
                    <p class="text-xs text-gray-400">Dashboard Wasit</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden text-sm font-medium text-gray-600 sm:inline">{{ auth()->user()->name }}</span>
                {{-- Sesuaikan 'logout' dengan route logout yang sudah kamu punya --}}
                <a href="{{ url('logout') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">
    Keluar
</a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-4 py-6 sm:py-8">
        @yield('isi')
    </main>
</body>
</html>
