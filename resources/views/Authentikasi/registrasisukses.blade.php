<!doctype html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran Berhasil - DN ROBOCO 2027</title>
    <link rel="icon" type="image/x-icon" href="/image/logo_dn-roboco.png">
    <meta name="robots" content="noindex">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;500;700&family=Russo+One&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="/js/tailwind-config.js"></script>
    <link rel="stylesheet" href="/css/page.css">
</head>

<body class="overflow-x-hidden bg-white font-sans text-ink antialiased">

    <main id="main">
        <section class="on-dark relative min-h-screen bg-ink pb-32 pt-10 text-white sm:pt-16">
            <div class="bg-layer" aria-hidden="true">
                <div class="floor"></div>
            </div>

            <div class="relative mx-auto max-w-2xl px-5 sm:px-8">
                <div class="cut-lg bg-volt p-1.5">
                    <div class="panel cut-lg bg-white p-6 text-ink sm:p-10">

                        {{-- Penanda berhasil + nomor pendaftaran --}}
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <span class="tag cut">Pendaftaran sukses</span>
                            <span class="bg-ink px-3 py-1 text-xs font-bold tracking-widest text-volt">
                                ID #{{ str_pad($reg->id, 4, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>

                        <hr class="my-6 border-t-4 border-ink">

                        <h1 class="font-display text-3xl uppercase leading-tight sm:text-4xl">Terima kasih,<br>data diterima!</h1>
                        <p class="mt-4 leading-7 text-graphite">
                            Tim <strong class="text-ink">{{ $reg->nama_tim }}</strong> sudah terdaftar di
                            <strong class="text-ink">DN Roboco 2027</strong>. Berikut ringkasan data yang kamu kirim.
                        </p>

                        {{-- Ringkasan data --}}
                        <dl class="mt-8 border-4 border-ink bg-mist px-5 sm:px-6">
                            @php
                                $baris = [
                                    'Nama tim' => $reg->nama_tim,
                                    'Anggota 1' => $reg->anggota1,
                                    'Anggota 2' => $reg->anggota2,
                                ];
                                if ($reg->anggota3) {
                                    $baris['Anggota 3'] = $reg->anggota3;
                                }
                                $baris['Email ketua'] = $reg->email_tim;
                                $baris['WhatsApp ketua'] = $reg->no_telpon;
                            @endphp

                            <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1 border-b-2 border-dashed border-silver py-4">
                                <dt class="text-xs font-bold uppercase tracking-wider text-graphite">Kategori</dt>
                                <dd class="min-w-0">
                                    <span class="tag">{{ $reg->kategori }}</span>
                                </dd>
                            </div>

                            @foreach ($baris as $label => $nilai)
                                <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1 border-b-2 border-dashed border-silver py-4">
                                    <dt class="text-xs font-bold uppercase tracking-wider text-graphite">{{ $label }}</dt>
                                    <dd class="min-w-0 break-words text-right font-bold">{{ $nilai }}</dd>
                                </div>
                            @endforeach

                            <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1 border-b-2 border-dashed border-silver py-4">
                                <dt class="text-xs font-bold uppercase tracking-wider text-graphite">Bukti pembayaran</dt>
                                <dd class="min-w-0 font-bold">Sudah diunggah</dd>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1 py-4">
                                <dt class="text-xs font-bold uppercase tracking-wider text-graphite">Status</dt>
                                <dd class="min-w-0">
                                    <span class="inline-block bg-ink px-3 py-1 text-xs font-bold uppercase tracking-wider text-volt">Menunggu verifikasi</span>
                                </dd>
                            </div>
                        </dl>

                        {{-- Langkah berikutnya --}}
                        {{-- <p class="mt-6 border-l-4 border-ink bg-volt/30 p-4 text-sm leading-6">
                            Hasil verifikasi dikirim ke <strong class="break-words">{{ $reg->email_tim }}</strong>.
                            Periksa juga folder spam jika belum masuk.
                        </p> --}}

                        <a href="/" class="btn cut mt-8 w-full bg-volt text-ink">Selesai <span aria-hidden="true">&#8634;</span></a>
                    </div>
                </div>
            </div>
        </section>
    </main>

</body>

</html>
