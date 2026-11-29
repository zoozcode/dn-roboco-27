<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 Halaman tidak ditemukan | DN ROBOCO 2027</title>
    <link rel="icon" type="image/png" href="{{ asset('image/logo_dn-roboco.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;500;700&family=Russo+One&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { ink: '#0A0A0A', graphite: '#4F4F4F', volt: '#ECD800' },
                    fontFamily: {
                        display: ['"Russo One"', 'system-ui', 'sans-serif'],
                        sans: ['"Chakra Petch"', 'system-ui', 'sans-serif']
                    }
                }
            }
        };
    </script>
    <style>
        .cut { clip-path: polygon(14px 0, 100% 0, 100% calc(100% - 14px), calc(100% - 14px) 100%, 0 100%, 0 14px); }
        .btn { display: inline-flex; align-items: center; justify-content: center; min-height: 54px; padding: 0 1.75rem;
               font-weight: 700; letter-spacing: .08em; text-transform: uppercase; transition: transform .3s; }
        .btn:hover { transform: translateY(-3px); }
        :focus-visible { outline: 3px solid #0A0A0A; outline-offset: 3px; }
        .cut:focus-visible { outline: 2px solid currentColor; outline-offset: -6px; }
        .bg-tiles { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64' fill='none' stroke='%230A0A0A' stroke-opacity='.09' stroke-width='1.5'%3E%3Cpath d='M16 4H60V48L48 60H4V16Z'/%3E%3Cpath d='M24 24h16v16H24z' stroke-opacity='.05'/%3E%3C/svg%3E");
                    animation: drift 24s linear infinite; }
        .extrude { color: #ECD800; -webkit-text-stroke: .05em #0A0A0A; paint-order: stroke fill;
                   text-shadow: 0 .03em 0 #0A0A0A, 0 .055em 0 #4F4F4F, 0 .08em 0 #0A0A0A, 0 .16em .22em rgba(10,10,10,.22); }
        .hover-bot { animation: hover-bot 4s ease-in-out infinite; }
        @keyframes drift { to { background-position: 64px 64px; } }
        @keyframes hover-bot { 50% { transform: translateY(-10px) rotate(-4deg); } }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important; } }
    </style>
</head>

<body class="bg-white font-sans text-ink antialiased">
    <div class="relative flex min-h-screen flex-col overflow-hidden">
        <div class="bg-tiles pointer-events-none absolute inset-0" aria-hidden="true"></div>

        <main class="relative flex flex-1 flex-col items-center justify-center px-5 pb-8 text-center mt-8 sm:mt-0">

            <!-- Angka 404, angka nol diganti arena sumo -->
            <h1 aria-label="404" class="flex items-center justify-center gap-2 sm:gap-6">
                <span aria-hidden="true" class="extrude font-display text-[clamp(5rem,min(24vw,28vh),15rem)] leading-none">4</span>
                <span aria-hidden="true"
                    class="relative flex h-[clamp(7rem,min(32vw,34vh),18rem)] w-[clamp(7rem,min(32vw,34vh),18rem)] shrink-0 items-center justify-center rounded-full border-[6px] border-volt bg-ink shadow-xl sm:border-[10px]">
                    <span class="absolute inset-[7%] rounded-full border-2 border-white sm:border-4"></span>
                    <img src="{{ asset('image/robot-sumo.png') }}" alt=""
                        class="hover-bot relative w-[92%] object-contain">
                </span>
                <span aria-hidden="true" class="extrude font-display text-[clamp(5rem,min(24vw,28vh),15rem)] leading-none">4</span>
            </h1>

            <h2 class="mt-6 font-display text-2xl uppercase leading-tight sm:text-4xl">Robotmu keluar arena</h2>
            <p class="mt-4 max-w-md text-lg leading-8 text-graphite">
                Halaman yang kamu cari tidak ditemukan. Periksa kembali alamatnya atau kembali ke beranda.
            </p>

            <div class="mt-6 flex flex-wrap justify-center gap-4">
                <a href="{{ url('/') }}" class="btn cut bg-volt text-ink">Kembali ke beranda</a>
                <a href="{{ url('registrasi') }}" class="btn cut bg-ink text-white">Daftar lomba</a>
            </div>
        </main>

    </div>
</body>

</html>
