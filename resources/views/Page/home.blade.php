<!doctype html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DN ROBOCO 2027</title>
    <link rel="icon" type="image/x-icon" href="image/logo_dn-roboco.png">
    <meta name="description"
        content="DN Roboco 2027: kategori lomba robot, timeline, pendaftaran tim, sponsor, dan pertanyaan umum.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;500;700&family=Russo+One&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="js/tailwind-config.js"></script>
    <script>
        document.documentElement.classList.add('js');
    </script>
    <link rel="stylesheet" href="css/page.css">
</head>

<body class="overflow-x-hidden bg-white font-sans text-ink antialiased">
    @if (session('success'))
        <div id="alertSukses" role="alert"
            class="fixed inset-x-4 top-24 z-[1000] mx-auto flex max-w-md items-start gap-3 border-4 border-ink bg-volt p-4 text-ink shadow-2xl">
            <div class="min-w-0 flex-1">
                <p class="font-display uppercase">Berhasil</p>
                <p class="mt-1 leading-6">{{ session('success') }}</p>
            </div>
            <button type="button" aria-label="Tutup" onclick="this.parentElement.remove()"
                class="flex h-11 w-11 shrink-0 items-center justify-center text-3xl leading-none">&times;</button>
        </div>

        <script>
            // Hilang sendiri setelah 5 detik
            setTimeout(() => document.getElementById('alertSukses')?.remove(), 5000);
        </script>
    @endif
    <a href="#main"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:bg-volt focus:px-4 focus:py-3 focus:font-bold">Lompat
        ke konten</a>

    <!-- ===== HEADER ===== -->
    <header class="sticky top-0 z-50 bg-white shadow-[0_4px_16px_rgba(10,10,10,.08)]">
        <div
            class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-3 px-4 sm:h-20 sm:px-8 lg:grid lg:grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] lg:gap-6">

            <!-- Logo di kiri -->
            <a href="#home" aria-label="DN Roboco, ke beranda"
                class="flex min-h-[44px] min-w-0 items-center gap-2 sm:gap-3 lg:justify-self-start">
                <img src="image/logo_dn-roboco.png" alt="" width="80" height="48"
                    class="h-8 w-[52px] shrink-0 object-contain sm:h-10 sm:w-16">
                <span class="truncate font-display text-base sm:text-lg">DN <span
                        class="text-[#EEE000]">ROBOCO</span></span>
            </a>

            <!-- Menu di tengah (desktop) -->
            <nav aria-label="Menu utama"
                class="hidden items-center gap-5 text-[13px] font-bold uppercase tracking-wider xl:gap-8 xl:text-sm lg:flex">
                <a href="#home" data-nav class="navlink">Home</a>
                <a href="#about" data-nav class="navlink">About</a>
                <a href="#category" data-nav class="navlink">Category</a>
                <a href="#sponsor" data-nav class="navlink">Sponsor</a>
                <a href="#faq" data-nav class="navlink">FAQ</a>
                <a href="#pembayaran" data-nav class="navlink">Pembayaran</a>
                <a href="#" data-nav class="navlink">Papan Liga</a>
            </nav>

            <!-- Tombol di kanan (desktop) -->
            <a href="/registrasi"
                class="btn cut !hidden justify-self-end lg:!inline-flex !min-h-[46px] !px-6 bg-ink text-[13px] text-volt xl:text-sm">Register</a>

            <!-- Tombol ponsel/tablet -->
            <div class="flex shrink-0 items-center gap-3 lg:hidden">
                <a href="/registrasi"
                    class="btn cut !hidden !min-h-[48px] !px-6 bg-volt text-sm sm:!inline-flex">Register</a>
                <button id="menuBtn" type="button"
                    class="cut inline-flex h-11 w-11 items-center justify-center bg-ink text-volt sm:h-12 sm:w-12"
                    aria-expanded="false" aria-controls="mobileMenu" aria-label="Buka menu">
                    <svg id="iconOpen" class="h-5 w-5" viewBox="0 0 20 20" stroke="currentColor" stroke-width="2.5"
                        fill="none" aria-hidden="true">
                        <path d="M2 5h16M2 10h16M2 15h16" />
                    </svg>
                    <svg id="iconClose" class="hidden h-5 w-5" viewBox="0 0 20 20" stroke="currentColor"
                        stroke-width="2.5" fill="none" aria-hidden="true">
                        <path d="M4 4l12 12M16 4L4 16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Menu ponsel/tablet: menimpa konten, bisa digulir -->
        <nav id="mobileMenu" aria-label="Menu ponsel"
            class="absolute inset-x-0 top-full hidden overflow-y-auto overscroll-contain border-t-4 border-volt bg-white shadow-xl lg:!hidden">
            <ul
                class="mx-auto grid max-w-3xl gap-2 p-4 font-bold uppercase tracking-wider sm:grid-cols-3 sm:px-8 sm:py-6">
                <li><a href="#home" data-nav
                        class="flex min-h-[48px] items-center border-l-4 border-line px-4 transition aria-[current=true]:border-volt aria-[current=true]:bg-mist">Home</a>
                </li>
                <li><a href="#about" data-nav
                        class="flex min-h-[48px] items-center border-l-4 border-line px-4 transition aria-[current=true]:border-volt aria-[current=true]:bg-mist">About</a>
                </li>
                <li><a href="#category" data-nav
                        class="flex min-h-[48px] items-center border-l-4 border-line px-4 transition aria-[current=true]:border-volt aria-[current=true]:bg-mist">Category</a>
                </li>
                <li><a href="#sponsor" data-nav
                        class="flex min-h-[48px] items-center border-l-4 border-line px-4 transition aria-[current=true]:border-volt aria-[current=true]:bg-mist">Sponsor</a>
                </li>
                <li><a href="#faq" data-nav
                        class="flex min-h-[48px] items-center border-l-4 border-line px-4 transition aria-[current=true]:border-volt aria-[current=true]:bg-mist">FAQ</a>
                </li>
                <li><a href="#pembayaran" data-nav
                        class="flex min-h-[48px] items-center border-l-4 border-line px-4 transition aria-[current=true]:border-volt aria-[current=true]:bg-mist">Pembayaran</a>
                </li>
                <li><a href="#" data-nav
                        class="flex min-h-[48px] items-center border-l-4 border-line px-4 transition aria-[current=true]:border-volt aria-[current=true]:bg-mist">Papan
                        Liga</a>
                </li>
                <li class="sm:hidden"><a href="/registrasi" class="btn cut w-full bg-volt">Register</a></li>
            </ul>
        </nav>
    </header>

    <main id="main">

        <!-- ===== HOME ===== -->
        <section id="home" class="relative scroll-mt-20">
            <div class="bg-layer" aria-hidden="true">
                <div class="bg-tiles fade-center absolute inset-0"></div>
            </div>

            <div class="relative mx-auto max-w-7xl px-5 pb-40 pt-16 text-center sm:px-8 sm:pb-52 sm:pt-20">
                <img src="image/robot-sumo.png" alt=""
                    class="hover-bot pointer-events-none absolute left-4 top-52 hidden h-44 w-60 xl:block object-contain">
                <img src="image/robot-soccer.png" alt=""
                    class="hover-bot pointer-events-none absolute right-4 top-72 hidden h-44 w-60 xl:block object-contain"
                    style="animation-delay:-2.5s">

                <img src="image/logo_dn-roboco.png" alt="Logo DN Roboco"
                    class="rise mx-auto h-32 w-52 sm:h-44 sm:w-72 object-contain">
                <p class="rise mt-8 text-base font-bold uppercase tracking-[.2em] sm:text-lg"
                    style="animation-delay:.1s">Selamat datang di arena</p>
                <h1 class="rise extrude mt-4 font-display text-[clamp(2.75rem,12vw,7rem)] uppercase leading-[1.1]"
                    style="animation-delay:.2s">DN Roboco<br>2027</h1>
                <p class="rise mx-auto mt-8 max-w-xl text-lg leading-8 text-graphite" style="animation-delay:.3s">
                    Kompetisi robotika untuk tim yang berani merakit, memprogram, dan mengadu robotnya di lintasan.</p>

                <div class="rise mt-9 flex flex-wrap justify-center gap-4" style="animation-delay:.4s">
                    <a href="register.html" class="btn cut bg-volt text-ink">Daftar sekarang</a>
                    <a href="#category" class="btn cut bg-ink text-white">Lihat kategori</a>
                </div>

                <!-- Hitung mundur -->
                <div class="rise mx-auto mt-14 max-w-xl" style="animation-delay:.5s">
                    <p id="countLabel"
                        class="flex items-center justify-center gap-3 text-xs font-bold uppercase tracking-wider sm:text-sm sm:tracking-[.16em]">
                        <span class="blink h-2.5 w-2.5 shrink-0 bg-volt ring-2 ring-ink"
                            aria-hidden="true"></span>Menuju main event · 24 Januari 2027
                    </p>
                    <div id="countdown" role="timer" aria-labelledby="countLabel"
                        class="mt-4 grid grid-cols-4 gap-2 sm:gap-3">
                        <div class="cut bg-ink py-4 text-white"><span data-unit="d"
                                class="block font-display text-3xl tabular-nums text-volt sm:text-4xl">--</span><span
                                class="text-xs uppercase tracking-widest">Hari</span></div>
                        <div class="cut bg-ink py-4 text-white"><span data-unit="h"
                                class="block font-display text-3xl tabular-nums text-volt sm:text-4xl">--</span><span
                                class="text-xs uppercase tracking-widest">Jam</span></div>
                        <div class="cut bg-ink py-4 text-white"><span data-unit="m"
                                class="block font-display text-3xl tabular-nums text-volt sm:text-4xl">--</span><span
                                class="text-xs uppercase tracking-widest">Menit</span></div>
                        <div class="cut bg-ink py-4 text-white"><span data-unit="s"
                                class="block font-display text-3xl tabular-nums text-volt sm:text-4xl">--</span><span
                                class="text-xs uppercase tracking-widest">Detik</span></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== ABOUT ===== -->
        <section id="about" class="relative scroll-mt-20 bg-mist pb-40 pt-12 sm:pb-48">
            <svg class="edge" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 62L70 38H190L230 56H360L440 14H760L800 0H870L900 14H990L1070 62H1250L1350 30L1440 58V100H0Z"
                    fill="#ECD800" />
                <path
                    d="M0 80L80 56H200L240 74H370L450 32H750L790 18H880L910 32H980L1060 80H1260L1350 52L1440 76V100H0Z"
                    fill="#EFEFEC" />
            </svg>
            <div class="bg-layer" aria-hidden="true">
                <div class="bg-circuit absolute inset-0"></div>
            </div>

            <div class="reveal relative mx-auto max-w-6xl px-5 sm:px-8">
                <div class="cut-lg bg-ink p-1">
                    <div class="cut-lg grid items-center gap-10 bg-white p-7 sm:p-12 lg:grid-cols-[3fr_2fr]">
                        <div>
                            <span class="tag cut">About</span>
                            <h2 class="mt-5 font-display text-3xl uppercase leading-tight sm:text-5xl">Apa itu DN
                                Roboco?</h2>
                            <p class="mt-6 text-lg leading-8">DN Roboco 2026 hadir mewadahi inovator dan pecinta
                                robotika Indonesia! Bersainglah dalam dua kategori seru Robot Soccer dan Robot Summo.
                                Ini adalah ajang pertandingan intelektualitas dan ketangkasan teknik, di mana setiap
                                sirkuit dan kode diuji di medan pertandingan sesungguhnya. Siapkan robot terbaikmu dan
                                buktikan siapa yang paling tangguh!</p>

                        </div>
                        <img src="image/about-robot.png" alt=""
                            class="hover-bot mx-auto h-70 w-full max-w-sm object-contain">
                    </div>
                </div>
                <ul class="mt-6 grid gap-4 sm:grid-cols-3">
                    <li class="cut bg-ink p-6 text-white">
                        <h3 class="font-display text-xl uppercase text-volt">Mekanik</h3>
                        <p class="mt-2 leading-7 text-silver">Rangka, penggerak, dan bobot robot.</p>
                    </li>
                    <li class="cut bg-ink p-6 text-white">
                        <h3 class="font-display text-xl uppercase text-volt">Elektronik</h3>
                        <p class="mt-2 leading-7 text-silver">Sensor, motor, daya, dan pengkabelan.</p>
                    </li>
                    <li class="cut bg-ink p-6 text-white">
                        <h3 class="font-display text-xl uppercase text-volt">Program</h3>
                        <p class="mt-2 leading-7 text-silver">Logika kendali dan strategi di arena.</p>
                    </li>
                </ul>
            </div>
        </section>

        <!-- ===== CATEGORY ===== -->
        <section id="category" class="on-dark relative scroll-mt-20 bg-ink pb-40 pt-12 text-white sm:pb-48">
            <svg class="edge" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 30L90 52H240L330 8H520L560 28H700L760 60H900L980 18H1180L1220 2H1300L1330 18L1440 52V100H0Z"
                    fill="#B2B2B2" />
                <path
                    d="M0 50L90 72H250L340 28H510L550 48H690L750 80H910L990 38H1170L1210 22H1310L1340 38L1440 72V100H0Z"
                    fill="#0A0A0A" />
            </svg>
            <div class="bg-layer" aria-hidden="true">
                <div class="bg-hex absolute inset-0"></div>
            </div>

            <div class="relative mx-auto max-w-7xl px-5 sm:px-8">
                <div class="reveal text-center">
                    <span class="tag cut">Category</span>
                    <h2 class="mt-5 font-display text-3xl uppercase sm:text-5xl">Pilih arena tandingmu</h2>
                    <p class="mx-auto mt-4 max-w-md leading-7 text-silver">Satu formulir pendaftaran untuk satu tim dan
                        satu kategori.</p>
                </div>

                <div class="reveal mt-12 grid gap-5 xl:grid-cols-2">

                    <article
                        class="group cut-lg flex flex-col bg-white p-5 text-ink transition duration-300 hover:-translate-y-2">
                        <div class="-mx-5 -mt-5 overflow-hidden">
                            <img src="{{ asset('image/robot-sumo-wide.png') }}" alt="Dua robot soccer di lapangan"
                                class="block aspect-video w-full object-cover transition duration-300 group-hover:scale-110">
                        </div>
                        <h3 class="mt-5 font-display text-2xl uppercase">Robot Sumo</h3>
                        <p class="mt-2 flex-1 leading-7 text-graphite">Sumo Robot Competition 1 kg adalah kompetisi adu
                            kekuatan dan strategi antara dua robot otonom maupun remote yang masing-masing memiliki
                            berat maksimum 1 kg. Robot bertarung di atas arena dohyo untuk mendorong lawan keluar dari
                            garis arena. Peserta ditantang merancang robot yang kuat, cepat, stabil, serta responsif
                            terhadap kondisi pertandingan. Kompetisi ini menguji kemampuan desain mekanik, kontrol, dan
                            taktik bertarung robot secara intens dan penuh aksi.</p>
                        <p class="mt-4 border-t-2 border-dashed border-line pt-4 text-sm font-medium">Jenjang:
                            SMA/SMK<br>Biaya: RP. 100.008</p>
                        <div class="flex gap-6">

                            <a href="/registrasi" class="btn cut mt-5 !px-3 bg-volt text-sm">daftar</a>
                            <a href="/" class="btn cut mt-5 !px-3  text-sm bg-black text-white">guidebook</a>
                        </div>
                    </article>

                    <article
                        class="group cut-lg flex flex-col bg-white p-5 text-ink transition duration-300 hover:-translate-y-2">
                        <div class="-mx-5 -mt-5 overflow-hidden">
                            <img src="{{ asset('image/robot-soccer-wide.png') }}" alt="Dua robot soccer di lapangan"
                                class="block aspect-video w-full object-cover transition duration-300 group-hover:scale-110">
                        </div>
                        <h3 class="mt-5 font-display text-2xl uppercase">Robot Soccer</h3>
                        <p class="mt-2 flex-1 leading-7 text-graphite">Soccer Robot Competition 1 kg adalah
                            pertandingan sepak bola robot di mana dua tim robot berukuran dan berbobot maksimal 1 kg
                            beradu strategi untuk mencetak gol sebanyak mungkin. Peserta harus merancang dan
                            mengoperasikan robot kendali jarak jauh (remote control) yang mampu bermanuver di lapangan,
                            menggiring serta menendang bola, bekerja sama antaranggota tim (jika menggunakan lebih dari
                            satu robot per tim), dan beradaptasi dengan cepat selama pertandingan. Lomba ini menguji
                            kreativitas serta keterampilan peserta dalam desain mekanik, sistem kendali (control),
                            kelincahan manuver, serta strategi permainan tim.</p>
                        <p class="mt-4 border-t-2 border-dashed border-line pt-4 text-sm font-medium">Jenjang:
                            SMA/SMK<br>Biaya: RP. 100.008</p>
                        <div class="flex gap-6">

                            <a href="/registrasi" class="btn cut mt-5 !px-3 bg-volt text-sm">daftar</a>
                            <a href="/" class="btn cut mt-5 !px-3  text-sm bg-black text-white">guidebook</a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- ===== TIMELINE ===== -->
        <section id="timeline" class="relative scroll-mt-20 bg-white pb-40 pt-12 sm:pb-48">
            <svg class="edge" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 58H120L190 16H420L470 38H640L700 4H780L820 24H960L1040 62H1200L1280 28H1440V100H0Z"
                    fill="#ECD800" />
                <path d="M0 78H130L200 36H410L460 58H650L710 24H770L810 44H950L1030 82H1210L1290 48H1440V100H0Z"
                    fill="#fff" />
            </svg>
            <div class="bg-layer" aria-hidden="true">
                <div class="bg-grid absolute inset-0"></div>
            </div>

            <div class="relative mx-auto max-w-6xl px-5 sm:px-8">
                <div class="reveal text-center">
                    <span class="tag cut">Timeline</span>
                    <h2 class="mt-5 font-display text-3xl uppercase sm:text-5xl">Jadwal lomba</h2>
                </div>

                <ol id="timelineList" class="relative mt-14 space-y-10 md:space-y-4">
                    <li aria-hidden="true"
                        class="absolute bottom-0 left-8 top-0 !mt-0 w-1.5 -translate-x-1/2 bg-ink md:left-1/2"><span
                            id="progress" class="block w-full bg-volt ring-2 ring-ink" style="height:0"></span></li>

                    <li data-date="2026-12-01"
                        class="tl reveal relative !mt-0 grid grid-cols-[4rem_1fr] items-center gap-x-5 md:grid-cols-[1fr_5rem_1fr] md:gap-x-10">
                        <span
                            class="relative z-10 col-start-1 row-start-1 flex h-16 w-16 items-center justify-center self-start rounded-full bg-ink text-volt ring-4 ring-white md:col-start-2 md:self-center md:justify-self-center">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" aria-hidden="true">
                                <path d="M6 3h12v18H6zM9 8h6M9 12h6M9 16h3" />
                            </svg>
                        </span>
                        <div class="cut col-start-2 row-start-1 bg-ink p-[3px] md:col-start-1">
                            <div class="cut h-full bg-white p-6">
                                <time datetime="2026-12-01" class="font-bold md:hidden">1 Desember 2026</time>
                                <h3 class="mt-1 font-display text-xl uppercase sm:text-2xl md:mt-0">Pendaftaran dibuka
                                </h3>
                                <p class="mt-2 leading-7 text-graphite">Tim mulai mendaftar dan memilih kategori lomba.
                                </p>
                                <p class="tl-status mt-3 empty:hidden"></p>
                            </div>
                        </div>
                        <time datetime="2026-12-01"
                            class="hidden font-display text-xl md:col-start-3 md:row-start-1 md:block">1 Desember
                            2026</time>
                    </li>

                    <li data-date="2027-01-08"
                        class="tl reveal relative grid grid-cols-[4rem_1fr] items-center gap-x-5 md:grid-cols-[1fr_5rem_1fr] md:gap-x-10">
                        <span
                            class="relative z-10 col-start-1 row-start-1 flex h-16 w-16 items-center justify-center self-start rounded-full bg-ink text-volt ring-4 ring-white md:col-start-2 md:self-center md:justify-self-center">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" aria-hidden="true">
                                <path d="M5 11h14v10H5zM8 11V7a4 4 0 018 0v4M12 15v2" />
                            </svg>
                        </span>
                        <div class="cut col-start-2 row-start-1 bg-ink p-[3px] md:col-start-3">
                            <div class="cut h-full bg-white p-6">
                                <time datetime="2027-01-08" class="font-bold md:hidden">8 Januari 2027</time>
                                <h3 class="mt-1 font-display text-xl uppercase sm:text-2xl md:mt-0">Pendaftaran ditutup
                                </h3>
                                <p class="mt-2 leading-7 text-graphite">Batas akhir pengiriman data tim dan pembayaran.
                                </p>
                                <p class="tl-status mt-3 empty:hidden"></p>
                            </div>
                        </div>
                        <time datetime="2027-01-08"
                            class="hidden justify-self-end font-display text-xl md:col-start-1 md:row-start-1 md:block">8
                            Januari 2027</time>
                    </li>

                    <li data-date="2027-01-10"
                        class="tl reveal relative grid grid-cols-[4rem_1fr] items-center gap-x-5 md:grid-cols-[1fr_5rem_1fr] md:gap-x-10">
                        <span
                            class="relative z-10 col-start-1 row-start-1 flex h-16 w-16 items-center justify-center self-start rounded-full bg-ink text-volt ring-4 ring-white md:col-start-2 md:self-center md:justify-self-center">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" aria-hidden="true">
                                <circle cx="9" cy="8" r="4" />
                                <path d="M2 21c0-4 3-6 7-6s7 2 7 6M16 4a4 4 0 010 8M18 15c2.500.8 4 2.800 4 6" />
                            </svg>
                        </span>
                        <div class="cut col-start-2 row-start-1 bg-ink p-[3px] md:col-start-1">
                            <div class="cut h-full bg-white p-6">
                                <time datetime="2027-01-10" class="font-bold md:hidden">10 Januari 2027</time>
                                <h3 class="mt-1 font-display text-xl uppercase sm:text-2xl md:mt-0">Technical meeting
                                </h3>
                                <p class="mt-2 leading-7 text-graphite">Pengarahan aturan, pembagian jadwal tanding,
                                    dan tanya jawab.</p>
                                <p class="tl-status mt-3 empty:hidden"></p>
                            </div>
                        </div>
                        <time datetime="2027-01-10"
                            class="hidden font-display text-xl md:col-start-3 md:row-start-1 md:block">10 Januari
                            2027</time>
                    </li>

                    <li data-date="2027-01-24"
                        class="tl reveal relative grid grid-cols-[4rem_1fr] items-center gap-x-5 md:grid-cols-[1fr_5rem_1fr] md:gap-x-10">
                        <span
                            class="relative z-10 col-start-1 row-start-1 flex h-16 w-16 items-center justify-center self-start rounded-full bg-volt text-ink ring-4 ring-ink md:col-start-2 md:self-center md:justify-self-center">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" aria-hidden="true">
                                <path
                                    d="M7 4h10v5a5 5 0 01-10 0zM7 6H3c0 4 2 5 4 5M17 6h4c0 4-2 5-4 5M12 14v4M8 21h8M9 18h6" />
                            </svg>
                        </span>
                        <div class="cut col-start-2 row-start-1 bg-ink p-[3px] md:col-start-3">
                            <div class="cut h-full bg-volt p-6">
                                <time datetime="2027-01-24" class="font-bold md:hidden">24 Januari 2027</time>
                                <h3 class="mt-1 font-display text-2xl uppercase sm:text-3xl md:mt-0">Main event</h3>
                                <p class="mt-2 leading-7">Pemeriksaan robot, babak penyisihan, final, dan pengumuman
                                    juara di UDINUS.</p>
                                <p class="tl-status mt-3 empty:hidden"></p>
                            </div>
                        </div>
                        <time datetime="2027-01-24"
                            class="hidden justify-self-end font-display text-xl md:col-start-1 md:row-start-1 md:block">24
                            Januari 2027</time>
                    </li>
                </ol>
            </div>
        </section>

        <!-- ===== REGISTER ===== -->
        <section id="register" class="on-dark relative scroll-mt-20 bg-ink pb-40 pt-12 text-white sm:pb-48">
            <svg class="edge" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 20L80 4H160L240 48H420L480 22H620L690 56H860L930 10H1100L1180 50H1320L1370 28H1440V100H0Z"
                    fill="#ECD800" />
                <path d="M0 40L80 24H150L230 68H430L490 42H610L680 76H870L940 30H1090L1170 70H1330L1380 48H1440V100H0Z"
                    fill="#0A0A0A" />
            </svg>
            <div class="bg-layer" aria-hidden="true">
                <div class="floor"></div>
            </div>

            <div class="reveal relative mx-auto max-w-3xl px-5 text-center sm:px-8">

                <h2 class="mt-5 font-display text-3xl uppercase leading-tight sm:text-5xl">Buktikan Dirimu dan</h2>
                <h2 class="mt-5 font-display text-3xl uppercase leading-tight sm:text-5xl">Jadilah yang Terbaik</h2>
                <p class="mx-auto mt-6 max-w-md leading-8 text-silver">Pendaftaran: 1 Desember 2026 sampai 8 Januari
                    2027.</p>
                <a href="/registrasi" class="btn cut mt-8 bg-volt text-ink">Buka formulir pendaftaran</a>
            </div>
        </section>

        <!-- ===== SPONSOR ===== -->
        <section id="sponsor" class="relative scroll-mt-20 bg-mist pb-40 pt-12 sm:pb-48">
            <svg class="edge" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path
                    d="M0 52L100 52L170 10H330L380 36H560L640 60H820L870 20H950L990 2H1060L1100 20H1180L1260 62H1440V100H0Z"
                    fill="#B2B2B2" />
                <path
                    d="M0 72H110L180 30H320L370 56H550L630 80H830L880 40H940L980 22H1070L1110 40H1170L1250 82H1440V100H0Z"
                    fill="#EFEFEC" />
            </svg>
            <div class="bg-layer" aria-hidden="true">
                <div class="bg-tiles absolute inset-0"></div>
            </div>

            <div class="reveal relative mx-auto max-w-6xl px-5 text-center sm:px-8">
                <span class="tag cut">Sponsor</span>
                <h2 class="mt-5 font-display text-3xl uppercase sm:text-5xl">Didukung oleh</h2>

                <h3 class="mt-12 font-bold uppercase tracking-[.16em]">Sponsor utama</h3>
                <ul class="mt-4 grid gap-5 sm:grid-cols-4">
                    {{-- @foreach ($sponsor as $spon)
                        <li class="cut-lg bg-ink p-1">
                            <div class="cut-lg flex h-36 items-center justify-center bg-white text-graphite"> <img
                                    src="{{ asset('storage/' . $spon->foto_sponsor) }}" alt="Partner 1"
                                    class="max-h-full max-w-full object-contain">
                            </div>
                        </li>
                    @endforeach --}}

                    <li class="cut-lg bg-ink p-1">
                        <div class="cut-lg flex h-36 items-center justify-center bg-white text-graphite">
                            <p>open sponsor</p>
                        </div>
                    </li>
                    <li class="cut-lg bg-ink p-1">
                        <div class="cut-lg flex h-36 items-center justify-center bg-white text-graphite">
                            <p>open sponsor</p>
                        </div>
                    </li>
                    <li class="cut-lg bg-ink p-1">
                        <div class="cut-lg flex h-36 items-center justify-center bg-white text-graphite">
                            <p>open sponsor</p>
                        </div>
                    </li>
                    <li class="cut-lg bg-ink p-1">
                        <div class="cut-lg flex h-36 items-center justify-center bg-white text-graphite">
                            <p>open sponsor</p>
                        </div>
                    </li>



                </ul>

                <h3 class="mt-10 font-bold uppercase tracking-[.16em]">Media Partner</h3>
                <div class="mp-marquee mt-4">
                    <!-- Daftar asli -->
                    <ul class="mp-list">
                        <li class="mp-card">
                            <img src="/media-partner/dncc.png" alt="DNCC">
                            <span>DNCC</span>
                        </li>
                        <li class="mp-card">
                            <img src="/media-partner/doscom.png" alt="Doscom">
                            <span>Doscom</span>
                        </li>
                        <li class="mp-card">
                            <img src="/media-partner/hmtein.png" alt="HMTEIN">
                            <span>HMTEIN</span>
                        </li>
                        <li class="mp-card">
                            <img src="/media-partner/ichibot.png" alt="Ichibot">
                            <span>Ichibot</span>
                        </li>
                        <li class="mp-card">
                            <img src="/media-partner/info.png" alt="Info">
                            <span>Info</span>
                        </li>
                        <li class="mp-card">
                            <img src="/media-partner/kaka.png" alt="Kaka">
                            <span>Kaka</span>
                        </li>
                        <li class="mp-card">
                            <img src="/media-partner/lomba.png" alt="Lomba">
                            <span>Lomba</span>
                        </li>
                        <li class="mp-card">
                            <img src="/media-partner/tvku.png" alt="TVKU">
                            <span>TVKU</span>
                        </li>
                    </ul>

                    <!-- Salinan, agar sambungannya tidak putus -->
                    <ul class="mp-list" aria-hidden="true">
                        <li class="mp-card">
                            <img src="/media-partner/dncc.png" alt="">
                            <span>DNCC</span>
                        </li>
                        <li class="mp-card">
                            <img src="/media-partner/doscom.png" alt="">
                            <span>Doscom</span>
                        </li>
                        <li class="mp-card">
                            <img src="/media-partner/hmtein.png" alt="">
                            <span>HMTEIN</span>
                        </li>
                        <li class="mp-card">
                            <img src="/media-partner/ichibot.png" alt="">
                            <span>Ichibot</span>
                        </li>
                        <li class="mp-card">
                            <img src="/media-partner/info.png" alt="">
                            <span>Info</span>
                        </li>
                        <li class="mp-card">
                            <img src="/media-partner/kaka.png" alt="">
                            <span>Kaka</span>
                        </li>
                        <li class="mp-card">
                            <img src="/media-partner/lomba.png" alt="">
                            <span>Lomba</span>
                        </li>
                        <li class="mp-card">
                            <img src="/media-partner/tvku.png" alt="">
                            <span>TVKU</span>
                        </li>
                    </ul>
                </div>


            </div>
        </section>

        <!-- ===== FAQ ===== -->
        <section id="faq" class="relative scroll-mt-20 bg-white pb-28 pt-12">
            <svg class="edge" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 34H90L150 60H300L380 14H560L610 34H760L820 6H920L1000 52H1160L1220 24H1360L1440 56V100H0Z"
                    fill="#ECD800" />
                <path d="M0 54H80L140 80H310L390 34H550L600 54H770L830 26H910L990 72H1170L1230 44H1350L1440 76V100H0Z"
                    fill="#fff" />
            </svg>
            <div class="bg-layer" aria-hidden="true">
                <div class="bg-circuit absolute inset-0"></div>
            </div>

            <div class="reveal relative mx-auto max-w-3xl px-5 sm:px-8">
                <div class="text-center">
                    <span class="tag cut">FAQ</span>
                    <h2 class="mt-5 font-display text-3xl uppercase sm:text-5xl">Pertanyaan umum</h2>
                </div>
                <div class="mt-12 space-y-4">
                    <details class="cut bg-ink p-[3px]">
                        <summary
                            class="cut flex min-h-[68px] cursor-pointer list-none items-center justify-between gap-4 bg-white px-6 py-3 text-lg font-bold">
                            Siapa yang boleh mengikuti DN ROBOCO 2027?<span
                                class="plus font-display text-2xl transition" aria-hidden="true">+</span></summary>
                        <p class="bg-mist px-6 py-5 leading-7">Warga Negara Indonesia dari kalangan umum, termasuk
                            pelajar, mahasiswa, dan komunitas robotika.</p>
                    </details>
                    <details class="cut bg-ink p-[3px]">
                        <summary
                            class="cut flex min-h-[68px] cursor-pointer list-none items-center justify-between gap-4 bg-white px-6 py-3 text-lg font-bold">
                            Berapa jumlah anggota dalam satu tim?<span class="plus font-display text-2xl transition"
                                aria-hidden="true">+</span></summary>
                        <p class="bg-mist px-6 py-5 leading-7">Setiap tim maksimal terdiri dari 2 orang.</p>
                    </details>
                    <details class="cut bg-ink p-[3px]">
                        <summary
                            class="cut flex min-h-[68px] cursor-pointer list-none items-center justify-between gap-4 bg-white px-6 py-3 text-lg font-bold">
                            Apakah robot disediakan panitia?<span class="plus font-display text-2xl transition"
                                aria-hidden="true">+</span></summary>
                        <p class="bg-mist px-6 py-5 leading-7">Tidak. Peserta harus membawa robot dan perlengkapan
                            masing-masing, termasuk baterai dan alat kerja.</p>
                    </details>
                    <details class="cut bg-ink p-[3px]">
                        <summary
                            class="cut flex min-h-[68px] cursor-pointer list-none items-center justify-between gap-4 bg-white px-6 py-3 text-lg font-bold">
                            Berapa batas ukuran, berat, dan baterai robot?<span
                                class="plus font-display text-2xl transition" aria-hidden="true">+</span></summary>
                        <p class="bg-mist px-6 py-5 leading-7">Maksimal 15cm x 15cm x 20cm, berat 1 kg, dan baterai
                            maksimal 12.6V.</p>
                    </details>
                    <details class="cut bg-ink p-[3px]">
                        <summary
                            class="cut flex min-h-[68px] cursor-pointer list-none items-center justify-between gap-4 bg-white px-6 py-3 text-lg font-bold">
                            Apa controller yang boleh digunakan?<span class="plus font-display text-2xl transition"
                                aria-hidden="true">+</span></summary>
                        <p class="bg-mist px-6 py-5 leading-7">Robot dapat dikendalikan menggunakan smartphone,
                            joystick, atau controller sejenis.</p>
                    </details>
                    <details class="cut bg-ink p-[3px]">
                        <summary
                            class="cut flex min-h-[68px] cursor-pointer list-none items-center justify-between gap-4 bg-white px-6 py-3 text-lg font-bold">
                            Bagaimana format babak grup?<span class="plus font-display text-2xl transition"
                                aria-hidden="true">+</span></summary>
                        <p class="bg-mist px-6 py-5 leading-7">Sistem poin: Menang 3 poin, seri 1 poin, kalah 0. Tiga
                            tim terbaik dari tiap grup maju ke playoff.</p>
                    </details>
                    <details class="cut bg-ink p-[3px]">
                        <summary
                            class="cut flex min-h-[68px] cursor-pointer list-none items-center justify-between gap-4 bg-white px-6 py-3 text-lg font-bold">
                            Apa saja yang dapat menyebabkan diskualifikasi?<span
                                class="plus font-display text-2xl transition" aria-hidden="true">+</span></summary>
                        <p class="bg-mist px-6 py-5 leading-7">Tidak hadir saat dipanggil, merusak arena, membuat
                            keributan, atau membawa jammer sinyal.</p>
                    </details>
                    <details class="cut bg-ink p-[3px]">
                        <summary
                            class="cut flex min-h-[68px] cursor-pointer list-none items-center justify-between gap-4 bg-white px-6 py-3 text-lg font-bold">
                            Apakah peraturan bisa berubah?<span class="plus font-display text-2xl transition"
                                aria-hidden="true">+</span></summary>
                        <p class="bg-mist px-6 py-5 leading-7">Ya, peraturan dapat berubah hingga technical meeting dan
                            akan dijelaskan oleh moderator.</p>
                    </details>
                </div>
            </div>
        </section>
    </main>

    <!-- ===== PEMBAYARAN ===== -->
    <section id="pembayaran" class="relative scroll-mt-20 bg-white pb-40 pt-12 sm:pb-48">
        <svg class="edge" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 40H100L170 6H390L450 34H610L680 62H890L950 18H1120L1190 50H1330L1390 24H1440V100H0Z"
                fill="#ECD800" />
            <path d="M0 60H110L180 26H380L440 54H600L670 82H900L960 38H1110L1180 70H1340L1400 44H1440V100H0Z"
                fill="#fff" />
        </svg>
        <div class="bg-layer" aria-hidden="true">
            <div class="bg-grid absolute inset-0"></div>
        </div>

        <div class="reveal relative mx-auto max-w-3xl px-5 sm:px-8">
            <div class="text-center">
                <span class="tag cut">Pembayaran</span>
                <h2 class="mt-5 font-display text-3xl uppercase sm:text-5xl">Info rekening</h2>
                <p class="mx-auto mt-4 max-w-md leading-7 text-graphite">Transfer biaya pendaftaran ke rekening
                    berikut, lalu unggah bukti pembayaran di formulir pendaftaran.</p>
            </div>

            <div class="cut-lg mt-10 bg-ink p-1">
                <dl class="cut-lg bg-white">
                    <div class="flex flex-col gap-1 px-6 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-10">
                        <dt class="text-sm font-bold uppercase tracking-widest text-graphite">Nama bank</dt>
                        <dd class="font-display text-2xl uppercase">Bank Jateng</dd>
                    </div>

                    <div class="bg-volt px-6 py-6 sm:px-10">
                        <dt class="text-sm font-bold uppercase tracking-widest">No. rekening</dt>
                        <dd class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <span id="noRekening"
                                class="select-all whitespace-nowrap font-display text-[clamp(1.35rem,7.5vw,2.75rem)] leading-tight">3.099.07026.8</span>
                            <button type="button" id="salinRekening" data-rekening="3099070268"
                                class="btn cut shrink-0 bg-ink text-volt">Salin nomor</button>
                        </dd>
                    </div>

                    <div class="flex flex-col gap-1 px-6 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-10">
                        <dt class="text-sm font-bold uppercase tracking-widest text-graphite">Atas nama</dt>
                        <dd class="font-display text-xl uppercase sm:text-right sm:text-2xl">Kemahasiswaan Udinus</dd>
                    </div>
                </dl>
            </div>

            <p id="statusSalin" role="status" class="mt-4 min-h-[1.75rem] text-center font-bold"></p>

            <div class="mt-4 text-center">
                <a href="/registrasi" class="btn cut bg-ink text-white">Unggah bukti pembayaran</a>
            </div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer class="on-dark relative bg-ink text-white">
        <svg class="edge" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 80H260L330 46H520L570 62H870L920 46H1110L1180 80H1440V100H0Z" fill="#0A0A0A" />
        </svg>

        <div class="mx-auto grid max-w-7xl gap-10 px-5 pb-12 pt-8 sm:px-8 md:grid-cols-2 lg:grid-cols-12">

            <!-- Brand & Contact -->
            <div class="lg:col-span-4">
                <div class="flex items-center gap-4">
                    <span class="cut flex h-14 w-20 items-center justify-center bg-white">
                        <img src="image/logo_udinus.png" alt="" class="h-10 w-16 object-contain">
                    </span>
                    <span class="cut flex h-14 w-20 items-center justify-center bg-white">
                        <img src="image/logo_unggul.png" alt="" class="h-10 w-16 object-contain">
                    </span>
                    <span class="cut flex h-14 w-20 items-center justify-center bg-white">
                        <img src="image/logo_drc.png" alt="" class="h-10 w-16 object-contain">
                    </span>
                </div>

                <h2 class="mt-8 font-display text-lg uppercase text-volt">Contact</h2>
                <address class="mt-3 space-y-1 not-italic">
                    <p class="flex items-start gap-3 py-2 leading-7 text-silver">
                        <svg class="mt-1 h-5 w-5 shrink-0 text-volt" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M12 22s7-6.2 7-12a7 7 0 10-14 0c0 5.8 7 12 7 12z" />
                            <circle cx="12" cy="10" r="2.5" />
                        </svg>
                        <span>Gedung I Universitas Dian Nuswantoro. Jl. Nakula I no 5-11
                            , Bengkel Robot – Gedung I Lt. 4</span>
                    </p>
                    <a href="mailto:email@example.com"
                        class="flex min-h-[44px] items-center gap-3 text-silver hover:text-volt">
                        <svg class="h-5 w-5 shrink-0 text-volt" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M3 5h18v14H3z" />
                            <path d="M3 6l9 7 9-7" />
                        </svg>
                        <span class="break-all">dinusrobotic@gmail.com</span>
                    </a>
                    <a href="https://wa.me/62XXXXXXXXXXX" target="_blank" rel="noopener"
                        class="flex min-h-[44px] items-center gap-3 text-silver hover:text-volt">
                        <svg class="h-5 w-5 shrink-0 text-volt" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path
                                d="M5 3h4l2 5-2.500 1.500a11 11 0 006 6L16 13l5 2v4a2 2 0 01-2 2A16 16 0 013 5a2 2 0 012-2z" />
                        </svg>
                        <span>+62 838-2611-9251</span>
                    </a>
                    <a href="https://www.instagram.com/" target="_blank" rel="noopener"
                        class="flex min-h-[44px] items-center gap-3 text-silver hover:text-volt">
                        <svg class="h-5 w-5 shrink-0 text-volt" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="5" />
                            <circle cx="12" cy="12" r="4" />
                            <path d="M17.500 6.500h.01" />
                        </svg>
                        <span>dinus_robotic_club</span>
                    </a>
                </address>
            </div>

            <!-- Menu -->
            <nav aria-label="Menu footer" class="lg:col-span-4">
                <h2 class="font-display text-lg uppercase text-volt">Menu</h2>
                <ul class="mt-3 grid gap-x-6 font-bold uppercase tracking-wider">
                    <li><a href="#" class="flex min-h-[44px] items-center hover:text-volt">Home</a></li>
                    <li><a href="#about" class="flex min-h-[44px] items-center hover:text-volt">About</a></li>
                    <li><a href="#category" class="flex min-h-[44px] items-center hover:text-volt">Category</a></li>
                    <li><a href="#timeline" class="flex min-h-[44px] items-center hover:text-volt">Timeline</a></li>
                    <li><a href="#sponsor" class="flex min-h-[44px] items-center hover:text-volt">Sponsor</a></li>
                    <li><a href="#faq" class="flex min-h-[44px] items-center hover:text-volt">FAQ</a></li>
                </ul>
            </nav>

            <!-- Maps -->
            <div class="md:col-span-2 lg:col-span-4">
                <h2 class="font-display text-lg uppercase text-volt">Lokasi</h2>
                <div class="cut-lg mt-4 bg-volt p-1">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.2373500249128!2d110.40684307379148!3d-6.981294668362423!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708b4ea9efeffd%3A0x4b9fea91170c31f1!2sFakultas%20Teknik%20Udinus!5e0!3m2!1sid!2sid!4v1795877345798!5m2!1sid!2sid"
                        class="cut-lg block h-64 w-full border-0 bg-mist lg:h-72"></iframe>
                </div>

            </div>
        </div>

        <!-- Bar bawah -->
        <div class="border-t border-graphite">
            <div
                class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-5 py-5 text-center sm:flex-row sm:px-8">
                <p class="text-silver text-center w-full">© copyright<span> 2027</span> DN Roboco Competition</p>
            </div>
        </div>

        <!-- ===== CONTACT US ===== -->
        <div id="contactWidget" class="fixed bottom-6 right-6 z-[999] flex flex-col items-end gap-4">

            <!-- Pop-up -->
            <div id="contactPopup" role="dialog" aria-labelledby="contactTitle"
                class="hidden w-80 max-w-[calc(100vw-3rem)] bg-[#ecd800] p-0.5 drop-shadow-2xl [clip-path:polygon(20px_0,100%_0,100%_calc(100%-20px),calc(100%-20px)_100%,0_100%,0_20px)]">
                <div
                    class="bg-[#0a0a0a] text-white [clip-path:polygon(19px_0,100%_0,100%_calc(100%-19px),calc(100%-19px)_100%,0_100%,0_19px)]">

                    <!-- Judul -->
                    <div class="flex items-start justify-between gap-4 border-b border-white/10 p-5">
                        <div>
                            <h2 id="contactTitle" class="text-lg font-bold uppercase tracking-widest text-[#ecd800]">
                                Contact Us</h2>
                            <p class="mt-1 text-xs text-neutral-400">Pilih panitia yang ingin dihubungi</p>
                        </div>
                        <button type="button" id="contactClose" aria-label="Tutup"
                            class="text-2xl leading-none text-neutral-400 transition hover:text-[#ecd800]">&times;</button>
                    </div>

                    <!-- Daftar kontak -->
                    <ul class="max-h-[50vh] space-y-3 overflow-y-auto p-4">
                        <li>
                            <a href="https://wa.me/62XXXXXXXXXXX" target="_blank" rel="noopener noreferrer"
                                class="group flex items-center gap-3 border border-white/10 bg-white/5 p-3 transition hover:border-[#ecd800]">
                                <span
                                    class="flex h-11 w-11 shrink-0 items-center justify-center bg-[#ecd800] font-bold text-black">1</span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-bold">Nama Kontak 1</span>
                                    <span class="block text-xs text-neutral-400">Informasi Pendaftaran</span>
                                </span>
                                <span class="text-[#ecd800] transition group-hover:translate-x-1">&rarr;</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://wa.me/62XXXXXXXXXXX" target="_blank" rel="noopener noreferrer"
                                class="group flex items-center gap-3 border border-white/10 bg-white/5 p-3 transition hover:border-[#ecd800]">
                                <span
                                    class="flex h-11 w-11 shrink-0 items-center justify-center bg-[#ecd800] font-bold text-black">2</span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-bold">Nama Kontak 2</span>
                                    <span class="block text-xs text-neutral-400">Lomba Robot Sumo</span>
                                </span>
                                <span class="text-[#ecd800] transition group-hover:translate-x-1">&rarr;</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://wa.me/62XXXXXXXXXXX" target="_blank" rel="noopener noreferrer"
                                class="group flex items-center gap-3 border border-white/10 bg-white/5 p-3 transition hover:border-[#ecd800]">
                                <span
                                    class="flex h-11 w-11 shrink-0 items-center justify-center bg-[#ecd800] font-bold text-black">3</span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-bold">Nama Kontak 3</span>
                                    <span class="block text-xs text-neutral-400">Lomba Robot Soccer</span>
                                </span>
                                <span class="text-[#ecd800] transition group-hover:translate-x-1">&rarr;</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Tombol -->
            <!-- Tombol -->
            <button type="button" id="contactToggle" aria-label="Contact Us" aria-expanded="false"
                aria-controls="contactPopup"
                class="flex h-14 w-14 items-center justify-center gap-3 bg-[#ecd800] text-sm font-bold uppercase tracking-widest text-black transition hover:bg-[#fff3a3] [clip-path:polygon(14px_0,100%_0,100%_calc(100%-14px),calc(100%-14px)_100%,0_100%,0_14px)] sm:w-auto sm:px-6">
                <svg class="h-6 w-6 shrink-0 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 15a2 2 0 0 1-2 2H8l-5 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                </svg>
                <span class="hidden sm:inline">Contact Us</span>
            </button>
        </div>

    </footer>

    <script src="js/main.js"></script>
    <script src="js/page.js"></script>
</body>

</html>
