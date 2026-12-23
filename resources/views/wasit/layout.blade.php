<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#ffffff">
    <link rel="icon" type="image/x-icon" href="{{ asset('image/logo_dn-roboco.png') }}">
    <title>@yield('judul', 'Dashboard Wasit') · DN Roboco 2027</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&display=swap" rel="stylesheet">
    {{-- Kalau proyekmu sudah memakai Vite/Tailwind build, ganti baris ini dengan @vite(...) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
    <style>
        :root { --ink: #111827; --volt: #f59e0b; }
        html { -webkit-text-size-adjust: 100%; }
        body { font-family: ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; overflow-x: hidden; }
        .num { font-family: 'Chakra Petch', ui-sans-serif, system-ui, sans-serif; font-variant-numeric: tabular-nums; }
        .no-scrollbar { scrollbar-width: none; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .garis-volt { position: relative; }
        .garis-volt::before { content: ''; position: absolute; inset: 0 0 auto 0; height: 3px; background: linear-gradient(90deg, var(--volt), transparent 70%); }
        .swal2-container { z-index: 99999; }
        .swal2-popup { border-radius: 1.25rem; }
        @keyframes denyut { 0%, 100% { opacity: 1; } 50% { opacity: .35; } }
        .denyut { animation: denyut 1.4s ease-in-out infinite; }
        @media (prefers-reduced-motion: reduce) { .denyut { animation: none; } }
    </style>
    @stack('gaya')
</head>
<body class="min-h-screen bg-gray-50 text-gray-700 antialiased">
    @php
        $namaUser = trim((string) auth()->user()->name);
        $ini = '';
        foreach (array_slice(preg_split('/\s+/', $namaUser) ?: [], 0, 2) as $kata) {
            $ini .= mb_strtoupper(mb_substr($kata, 0, 1));
        }
    @endphp

    <header class="sticky top-0 z-20 border-b border-gray-200/80 bg-white/90 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-3xl min-[1300px]:w-[90%] min-[1300px]:max-w-none items-center justify-between gap-3 px-4">
            <a href="{{ url('wasit') }}" class="flex min-w-0 items-center gap-3" aria-label="Beranda wasit">
                <span class="shrink-0"><img src="{{ asset('image/logo_dn-roboco.png') }}" width="50" alt="DN Roboco"></span>
                <span class="hidden min-w-0 leading-tight min-[400px]:block">
                    <span class="block truncate text-sm font-bold text-gray-900">DN Roboco 2027</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-[.2em] text-amber-600">Panel wasit</span>
                </span>
            </a>

            <div class="flex min-w-0 items-center gap-2 sm:gap-3">
                <div class="flex min-w-0 items-center gap-2.5 rounded-full border border-gray-200 bg-white py-1 pl-1 pr-3">
                    <span class="shrink-0"><img src="{{ asset('image/wasit.jpg') }}" width="30" height="30" alt="" class="h-[30px] w-[30px] rounded-full object-cover"></span>
                    <span class="min-w-0 leading-tight">
                        <span class="block max-w-[6.5rem] truncate text-sm font-semibold text-gray-900 sm:max-w-[16rem]">{{ $namaUser }}</span>
                        <span class="hidden text-[11px] text-gray-400 sm:block">Wasit</span>
                    </span>
                </div>

                {{-- Route /logout harus bisa diakses wasit (di luar group peran:admin) --}}
                <form action="{{ url('logout') }}" method="POST" id="formKeluar">
                    @csrf
                    <button type="button" id="btnKeluar" aria-label="Keluar" title="Keluar"
                        class="flex h-10 items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-3 text-sm font-semibold text-gray-600 transition hover:border-red-300 hover:bg-red-50 hover:text-red-600 sm:px-4">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-3"/><path d="M10 17l-5-5 5-5"/><path d="M5 12h11"/></svg>
                        <span class="hidden sm:inline">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-3xl min-[1300px]:w-[90%] min-[1300px]:max-w-none px-4 pb-16 pt-6 sm:pt-8">
        @if (session('success'))
            <div id="notif" role="status" class="mb-5 flex items-start justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="document.getElementById('notif').remove()" aria-label="Tutup" class="text-lg leading-none text-emerald-700/70 hover:text-emerald-900">&times;</button>
            </div>
        @endif
        @if (session('error'))
            <div role="alert" class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">{{ session('error') }}</div>
        @endif

        @yield('isi')
    </main>

    <script>
        // Konfirmasi keluar (SweetAlert2)
        (function () {
            var btn = document.getElementById('btnKeluar');
            if (!btn) return;
            btn.addEventListener('click', function () {
                Swal.fire({
                    icon: 'question',
                    title: 'Keluar dari akun?',
                    text: 'Kamu perlu masuk lagi untuk melihat dan mengelola pertandingan.',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, keluar',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    focusCancel: true
                }).then(function (r) {
                    if (r.isConfirmed) document.getElementById('formKeluar').submit();
                });
            });
        })();
    </script>

    @stack('skrip')
</body>
</html>