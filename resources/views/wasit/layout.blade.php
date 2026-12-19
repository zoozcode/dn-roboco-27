<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Dashboard Wasit') · DN Roboco 2027</title>
    {{-- Kalau proyekmu sudah memakai Vite/Tailwind build, ganti baris ini dengan @vite(...) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
    <style>
        body { font-family: ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; }
        .swal2-container { z-index: 99999; }
    </style>
</head>
<body class="bg-gray-50 text-gray-700 antialiased">
    <header class="sticky top-0 z-20 border-b border-gray-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-4xl items-center justify-between gap-3 px-4 py-3">
            <a href="{{ url('wasit') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-500 text-sm font-extrabold text-white">DN</span>
                <div class="leading-tight">
                    <p class="text-sm font-bold text-gray-800">DN Roboco 2027</p>
                    <p class="text-xs text-gray-400">Dashboard Wasit</p>
                </div>
            </a>
            <div class="flex items-center gap-3">
                <span class="hidden text-sm font-medium text-gray-600 sm:inline">{{ auth()->user()->name }}</span>
                {{-- Route /logout harus bisa diakses wasit (di luar group peran:admin) --}}
                <form action="{{ url('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-xl border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-600 transition hover:border-red-300 hover:bg-red-50 hover:text-red-600">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-4 py-6 sm:py-8">
        @if (session('success'))
            <div id="notif" role="status" class="mb-5 flex items-start justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="document.getElementById('notif').remove()" aria-label="Tutup" class="text-emerald-700/70 hover:text-emerald-900">&times;</button>
            </div>
        @endif
        @if (session('error'))
            <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">{{ session('error') }}</div>
        @endif

        @yield('isi')
    </main>

    @stack('skrip')
</body>
</html>
