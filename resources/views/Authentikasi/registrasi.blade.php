<!doctype html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DN ROBOCO 2027</title>
    <link rel="icon" type="image/x-icon" href="image/logo_dn-roboco.png">
    <meta name="description" content="Formulir pendaftaran tim DN Roboco 2027.">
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

    <a href="#main"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:bg-volt focus:px-4 focus:py-3 focus:font-bold">Lompat
        ke konten</a>



    <main id="main">

        <!-- ===== FORMULIR PENDAFTARAN ===== -->
        <section id="register"
            class="on-dark relative min-h-[calc(100vh-5rem)] bg-ink pb-32 pt-12 text-white sm:pt-16">
            <div class="bg-layer" aria-hidden="true">
                <div class="floor"></div>
            </div>

            <div class="relative mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-[2fr_3fr]">
                <div>
                    <a href="/"
                        class="mb-8 flex min-h-[44px] w-fit items-center font-bold uppercase tracking-wider text-volt">←
                        Kembali ke beranda</a>
                    <span class="tag cut">Register</span>
                    <h1 class="mt-5 font-display text-3xl uppercase leading-tight sm:text-5xl">Daftarkan tim robotmu
                    </h1>

                    <p class="mt-6 max-w-sm leading-8 text-silver">Pendaftaran: 5 Desember 2026 sampai 10 Januari 2027.
                        Semua kolom wajib diisi.</p>
                    <p class="mt-4 max-w-sm leading-8 text-silver">Biaya: RP. 100.008<br>Buku aturan: <a href="https://drive.google.com/drive/folders/1MO1unbgFkbQih-2vso_wHJOXhonE0V6k"
                            class="text-blue-500 underline">GUIDE BOOK</a></p>
                    <img src="image/robot-sumo-soccer-wide.png" alt=""
                        class="cut-lg mt-8 hidden h-48 w-72 bg-mist  lg:block aspect-video  object-cover">
                </div>

                <div class="cut-lg self-start bg-volt p-1.5">

                    <form action="/registrasipost" method="post" enctype="multipart/form-data"
                        class="panel cut-lg grid gap-5 bg-white p-6 text-ink sm:grid-cols-2 sm:p-10">
                        @csrf

                        @if ($errors->any())
                            <ul role="alert"
                                class="border-l-4 border-red-600 bg-red-50 p-4 text-sm leading-6 text-red-700 sm:col-span-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        @endif
                        <label class="block font-bold sm:col-span-2">Nama tim
                            <input name="nama_tim" value="{{ old('nama_tim') }}" required autocomplete="off"
                                class="mt-2 h-12 w-full border-2 border-graphite bg-white px-3 font-normal">
                            @error('nama_tim')
                                <span class="mt-2 block text-sm text-red-700">{{ $message }}</span>
                            @enderror
                        </label>
                        <fieldset class="sm:col-span-2">
                            <legend class="font-bold">Kategori lomba</legend>
                            <div class="mt-2 grid gap-3 sm:grid-cols-2">
                                <label
                                    class="flex min-h-[60px] cursor-pointer items-center gap-3 border-2 border-graphite bg-white px-4 transition hover:bg-mist has-[:checked]:border-ink has-[:checked]:bg-volt">
                                    <input type="radio" name="kategori" id="sumo" value="Robot Sumo" required
                                        @checked(old('kategori') === 'Robot Sumo') class="h-5 w-5 shrink-0 accent-black">
                                    <span class="font-bold">Robot Sumo</span>
                                </label>

                                <label
                                    class="flex min-h-[60px] cursor-pointer items-center gap-3 border-2 border-graphite bg-white px-4 transition hover:bg-mist has-[:checked]:border-ink has-[:checked]:bg-volt">
                                    <input type="radio" name="kategori" id="soccer" value="Robot Soccer"
                                        @checked(old('kategori') === 'Robot Soccer') class="h-5 w-5 shrink-0 accent-black">
                                    <span class="font-bold">Robot Soccer</span>
                                </label>
                            </div>
                        </fieldset>

                        <label class="block font-bold">Email ketua tim
                            <input name="email_tim" type="email" value="{{ old('email_tim') }}" required
                                autocomplete="off" placeholder="nama@gmail.com"
                                class="mt-2 h-12 w-full border-2 border-graphite bg-white px-3 font-normal">
                        </label>


                        <label class="block font-bold">No whatsapp ketua tim
                        <input type="tel" name="no_telpon" value="{{ old('no_telpon') }}" required inputmode="tel"
                                autocomplete="tel" placeholder="08123456789" minlength="9" maxlength="20" pattern="[0-9+\-\s]{9,20}"
                                oninput="this.value = this.value.replace(/[^0-9+\-\s]/g, '').slice(0, 20)"
                                class="mt-2 h-12 w-full border-2 border-graphite bg-white px-3 font-normal">
                            @error('no_telpon')
                                <span class="mt-2 block text-sm text-red-700">{{ $message }}</span>
                            @enderror
                        </label>

                        <!-- ANGGOTA 1 -->
                        <label class="block font-bold sm:col-span-2">Nama Anggota 1
                            <input name="anggota1" type="text" value="{{ old('anggota1') }}" required
                                autocomplete="off"
                                class="mt-2 h-12 w-full border-2 border-graphite bg-white px-3 font-normal">
                        </label>
                        <label class="block font-bold">Kartu Identitas Anggota 1
                            <input name="identitas1" type="file" required accept=".jpg,.jpeg,.png,.pdf"
                                class="mt-2 block h-12 w-full cursor-pointer border-2 border-graphite bg-white p-1.5 text-sm font-normal
               file:mr-3 file:h-8 file:cursor-pointer file:border-0 file:bg-ink file:px-4 file:font-bold file:text-volt
               hover:file:bg-graphite">
                            <span class="mt-1 block text-sm font-normal text-graphite">JPG, PNG, atau PDF. Maksimal 2
                                MB.</span>
                        </label>
                        <label class="block font-bold">Pas Foto Anggota 1
                            <input name="foto1" type="file" required accept=".jpg,.jpeg,.png"
                                class="mt-2 block h-12 w-full cursor-pointer border-2 border-graphite bg-white p-1.5 text-sm font-normal
               file:mr-3 file:h-8 file:cursor-pointer file:border-0 file:bg-ink file:px-4 file:font-bold file:text-volt
               hover:file:bg-graphite">
                            <span class="mt-1 block text-sm font-normal text-graphite">JPG, PNG. Maksimal 2 MB.</span>
                        </label>

                        <!-- ANGGOTA 2 -->
                        <label class="block font-bold sm:col-span-2">Nama Anggota 2
                            <input name="anggota2" type="text" value="{{ old('anggota2') }}" required
                                autocomplete="off"
                                class="mt-2 h-12 w-full border-2 border-graphite bg-white px-3 font-normal">
                        </label>
                        <label class="block font-bold">Kartu Identitas Anggota 2
                            <input name="identitas2" type="file" required accept=".jpg,.jpeg,.png,.pdf"
                                class="mt-2 block h-12 w-full cursor-pointer border-2 border-graphite bg-white p-1.5 text-sm font-normal
               file:mr-3 file:h-8 file:cursor-pointer file:border-0 file:bg-ink file:px-4 file:font-bold file:text-volt
               hover:file:bg-graphite">
                            <span class="mt-1 block text-sm font-normal text-graphite">JPG, PNG, atau PDF. Maksimal 2
                                MB.</span>
                        </label>
                        <label class="block font-bold">Pas Foto Anggota 2
                            <input name="foto2" type="file" required accept=".jpg,.jpeg,.png"
                                class="mt-2 block h-12 w-full cursor-pointer border-2 border-graphite bg-white p-1.5 text-sm font-normal
               file:mr-3 file:h-8 file:cursor-pointer file:border-0 file:bg-ink file:px-4 file:font-bold file:text-volt
               hover:file:bg-graphite">
                            <span class="mt-1 block text-sm font-normal text-graphite">JPG, PNG. Maksimal 2 MB.</span>
                        </label>

                        <!-- ANGGOTA 3: hanya untuk Robot Soccer -->
                        <fieldset id="blokAnggota3" class="hidden min-w-0 sm:col-span-2" disabled>
                            <div class="grid gap-5 sm:grid-cols-2">
                                <label class="block font-bold sm:col-span-2">Nama Anggota 3
                                    <input name="anggota3" type="text" value="{{ old('anggota3') }}" required
                                        autocomplete="off"
                                        class="mt-2 h-12 w-full border-2 border-graphite bg-white px-3 font-normal">
                                </label>
                                <label class="block min-w-0 font-bold">Kartu Identitas Anggota 3
                                    <input name="identitas3" type="file" required accept=".jpg,.jpeg,.png,.pdf"
                                        class="mt-2 block h-12 w-full cursor-pointer border-2 border-graphite bg-white p-1.5 text-sm font-normal
                                        file:mr-3 file:h-8 file:cursor-pointer file:border-0 file:bg-ink file:px-4 file:font-bold file:text-volt
                                        hover:file:bg-graphite">
                                    <span class="mt-1 block text-sm font-normal text-graphite">JPG, PNG, atau PDF.
                                        Maksimal 2 MB.</span>
                                </label>
                                <label class="block min-w-0 font-bold">Pas Foto Anggota 3
                                    <input name="foto3" type="file" required accept=".jpg,.jpeg,.png"
                                        class="mt-2 block h-12 w-full cursor-pointer border-2 border-graphite bg-white p-1.5 text-sm font-normal
                                        file:mr-3 file:h-8 file:cursor-pointer file:border-0 file:bg-ink file:px-4 file:font-bold file:text-volt
                                        hover:file:bg-graphite">
                                    <span class="mt-1 block text-sm font-normal text-graphite">JPG, PNG. Maksimal 2
                                        MB.</span>
                                </label>
                            </div>
                        </fieldset>



                        <!-- INFORMASI REKENING -->

                        <div
                            class="flex items-center justify-between gap-3 bg-white border border-gray-300 p-3 sm:col-span-2">
                            <div>
                                <p class="text-xs text-gray-500">Bank Jateng</p>

                                <p class="font-bold text-lg tracking-wider text-amber-600 " id="nomorRekening">
                                    3099070268
                                </p>

                                <p class="text-xs text-gray-600">
                                    a.n. Kemahasiswaan Udinus
                                </p>
                            </div>

                            <button type="button" onclick="salinRekening()"
                                class="bg-black text-yellow-400 px-4 py-2 text-sm font-bold hover:bg-gray-800">
                                SALIN
                            </button>

                        </div>
                        <p id="pesanSalin" class="text-xs text-green-600 mt-2 hidden">
                            Nomor rekening berhasil disalin!
                        </p>





                        <label class="block font-bold sm:col-span-2">Bukti Pembayaran
                            <input name="bukti_pembayaran" type="file" required accept=".jpg,.jpeg,.png"
                                class="mt-2 block h-12 w-full cursor-pointer border-2 border-graphite bg-white p-1.5 text-sm font-normal
               file:mr-3 file:h-8 file:cursor-pointer file:border-0 file:bg-ink file:px-4 file:font-bold file:text-volt
               hover:file:bg-graphite">
                            <span class="mt-1 block text-sm font-normal text-graphite">JPG atau PNG. Maksimal 2
                                MB.</span>
                        </label>

                        <label class="flex min-h-[44px] items-center gap-3 sm:col-span-2">
                            <input type="checkbox" name="setuju" required class="h-5 w-5 shrink-0 accent-black">
                            Data yang saya isi benar dan tim saya bersedia mengikuti buku aturan.
                        </label>
                        <button type="submit" class="btn cut bg-volt disabled:opacity-60 sm:col-span-2">Kirim
                            pendaftaran</button>
                        <p id="formStatus" role="status"
                            class="border-l-4 border-ink bg-mist p-4 leading-6 empty:hidden sm:col-span-2"></p>
                    </form>
                </div>
            </div>
        </section>
    </main>


    <script src="js/main.js"></script>
    <script src="js/register.js"></script>
    <script>
        // Anggota 3 hanya tampil dan wajib saat memilih Robot Soccer
        (() => {
            const blok = document.getElementById('blokAnggota3');
            const radio = document.querySelectorAll('input[name="kategori"]');

            function aturAnggota() {
                const soccer = document.getElementById('soccer').checked;
                blok.classList.toggle('hidden', !soccer);
                blok.disabled = !soccer; // saat Sumo: tidak wajib dan tidak terkirim
            }

            radio.forEach(r => r.addEventListener('change', aturAnggota));
            aturAnggota();
        })();


        function salinRekening() {
            const rekening = document.getElementById('nomorRekening').innerText;

            navigator.clipboard.writeText(rekening).then(() => {
                const pesan = document.getElementById('pesanSalin');

                pesan.classList.remove('hidden');

                setTimeout(() => {
                    pesan.classList.add('hidden');
                }, 2000);
            });
        }
    </script>
</body>

</html>
