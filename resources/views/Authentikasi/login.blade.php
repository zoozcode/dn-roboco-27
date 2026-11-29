<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DN ROBOCO 2027</title>
    <link rel="icon" type="image/x-icon" href="image/logo_dn-roboco.png">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        kuning: '#ecd800',
                        emas: '#fff3a3',
                        gelap: '#070707'
                    },
                    fontFamily: {
                        robot: ['"Chakra Petch"', 'sans-serif']
                    }
                }
            }
        }
    </script>
</head>

<body class="relative min-h-screen overflow-x-hidden bg-gelap font-robot text-white antialiased">

    <!-- Dekorasi latar: pola grid dan cahaya lembut -->
    <div aria-hidden="true" class="pointer-events-none fixed inset-0">
        <div
            class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.035)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.035)_1px,transparent_1px)] bg-[size:56px_56px]">
        </div>
        <div class="absolute -left-40 -top-40 h-[32rem] w-[32rem] rounded-full bg-kuning/10 blur-[120px]"></div>
        <div class="absolute -bottom-48 -right-32 h-[36rem] w-[36rem] rounded-full bg-kuning/15 blur-[140px]"></div>
    </div>

    <main class="relative mx-auto grid min-h-screen max-w-7xl items-center gap-12 px-6 py-12 lg:grid-cols-2 lg:px-16">

        <!-- Bagian kiri -->
        <section>


            <div class="mt-14 flex items-center gap-4">
                <span class="h-px w-14 bg-gradient-to-r from-transparent to-kuning"></span>
                <span class="text-sm font-semibold uppercase tracking-[0.4em] text-kuning">Login</span>
            </div>

            <h1 class="mt-6 text-4xl font-bold uppercase leading-tight sm:text-6xl sm:leading-[1.1]">
                Masuk ke akun
                <span class="block bg-gradient-to-r from-kuning via-emas to-kuning bg-clip-text text-transparent">tim
                    robotmu</span>
            </h1>

            <p class="mt-6 max-w-md leading-8 text-neutral-400">
                Gunakan email dan password untuk masuk.
            </p>
        </section>

        <!-- Kartu login -->
        <section class="mx-auto w-full max-w-lg drop-shadow-[0_0_45px_rgba(236,216,0,0.15)]">
            <div
                class="bg-gradient-to-br from-emas via-kuning/20 to-kuning p-px [clip-path:polygon(32px_0,100%_0,100%_calc(100%-32px),calc(100%-32px)_100%,0_100%,0_32px)]">
                <div
                    class="bg-gradient-to-b from-[#191919] to-[#0b0b0b] px-6 py-12 sm:px-12 [clip-path:polygon(32px_0,100%_0,100%_calc(100%-32px),calc(100%-32px)_100%,0_100%,0_32px)]">

                    <h2 class="text-2xl font-semibold uppercase tracking-widest">Selamat Datang</h2>
                    <div class="mt-4 h-0.5 w-16 bg-gradient-to-r from-kuning to-transparent"></div>

                    <form action="/login" method="POST" class="mt-10 space-y-7">
                        @csrf
                        @if ($errors->any())
                            <div role="alert" class="mt-8 drop-shadow-[0_0_18px_rgba(239,68,68,0.2)]">
                                <div
                                    class="bg-gradient-to-br from-red-400 via-red-500/30 to-red-500/70 p-px [clip-path:polygon(14px_0,100%_0,100%_calc(100%-14px),calc(100%-14px)_100%,0_100%,0_14px)]">
                                    <div
                                        class="flex gap-4 bg-gradient-to-br from-[#2a0f11] to-[#140a0b] p-5 [clip-path:polygon(14px_0,100%_0,100%_calc(100%-14px),calc(100%-14px)_100%,0_100%,0_14px)]">

                                        {{-- Ikon peringatan --}}
                                        <div
                                            class="flex h-10 w-10 shrink-0 items-center justify-center border border-red-400/40 bg-red-500/10 text-red-300">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 9v4m0 4h.01M10.3 3.9 2.4 18a2 2 0 0 0 1.7 3h15.8a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z" />
                                            </svg>
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <p class="text-xs font-semibold uppercase tracking-[0.25em] text-red-300">
                                                Login Gagal
                                            </p>

                                            <ul class="mt-3 space-y-2 text-sm leading-6 text-red-100/90">
                                                @foreach ($errors->all() as $err)
                                                    <li class="flex gap-3">
                                                        <span
                                                            class="mt-[9px] h-1.5 w-1.5 shrink-0 rotate-45 bg-red-400"></span>
                                                        <span class="break-words">{{ $err }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <div>
                            <label for="email"
                                class="mb-3 block text-xs font-semibold uppercase tracking-[0.25em] text-neutral-300">Email</label>
                            <input type="email" id="email" name="email" required autocomplete="email"
                                placeholder="nama@email.com"
                                class="h-14 w-full border border-white/15 bg-black/50 px-4 text-white placeholder-neutral-600 outline-none transition duration-300 hover:border-white/30 focus:border-kuning focus:ring-1 focus:ring-kuning">
                        </div>

                        <div>
                            <label for="password"
                                class="mb-3 block text-xs font-semibold uppercase tracking-[0.25em] text-neutral-300">Password</label>
                            <div class="relative">
                                <input type="password" id="password" name="password" required
                                    autocomplete="current-password" placeholder="Masukkan password"
                                    class="h-14 w-full border border-white/15 bg-black/50 pl-4 pr-14 text-white placeholder-neutral-600 outline-none transition duration-300 hover:border-white/30 focus:border-kuning focus:ring-1 focus:ring-kuning">
                                <button type="button" id="togglePassword" aria-label="Tampilkan password"
                                    aria-controls="password" aria-pressed="false"
                                    class="absolute inset-y-0 right-0 flex w-14 items-center justify-center text-neutral-500 transition hover:text-kuning focus-visible:text-kuning focus-visible:ring-1 focus-visible:ring-inset focus-visible:ring-kuning">
                                    <svg id="eyeOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    <svg id="eyeClosed" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                                        <circle cx="12" cy="12" r="3" />
                                        <path stroke-linecap="round" d="M4 4l16 16" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <button type="submit"
                            class="h-14 w-full bg-gradient-to-r from-kuning via-emas to-kuning bg-[length:200%_100%] bg-left font-bold uppercase tracking-[0.35em] text-black transition-all duration-500 hover:bg-right focus-visible:underline focus-visible:decoration-2 focus-visible:underline-offset-4 [clip-path:polygon(14px_0,100%_0,100%_calc(100%-14px),calc(100%-14px)_100%,0_100%,0_14px)]">
                            Masuk
                        </button>

                    </form>
                </div>
            </div>
        </section>

    </main>

    <script>
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('togglePassword');

        toggleButton.addEventListener('click', () => {
            const show = passwordInput.type === 'password';
            passwordInput.type = show ? 'text' : 'password';
            document.getElementById('eyeOpen').classList.toggle('hidden', show);
            document.getElementById('eyeClosed').classList.toggle('hidden', !show);
            toggleButton.setAttribute('aria-pressed', show);
        });
    </script>

</body>

</html>
