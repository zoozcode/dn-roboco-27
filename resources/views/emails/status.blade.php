<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DN Roboco 2027</title>
</head>

<body style="margin:0;padding:0;background:#e5e5e5;font-family:Arial,Helvetica,sans-serif;color:#111111;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#e5e5e5;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0"
                    style="width:100%;max-width:600px;background:#ffffff;">

                    {{-- Header --}}
                    <tr>
                        <td style="background:#0a0a0a;padding:18px 28px;border-bottom:4px solid #ecd800;">
                            <span style="color:#ecd800;font-size:13px;font-weight:bold;letter-spacing:3px;">&#9656; DN
                                ROBOCO 2027</span>
                        </td>
                    </tr>

                    {{-- Judul --}}
                    <tr>
                        <td style="background:#0a0a0a;padding:36px 28px 40px;text-align:center;">
                            @if ($lolos)
                                <p style="margin:0;color:#ecd800;font-size:13px;font-weight:bold;letter-spacing:3px;">
                                    PENGUMUMAN VERIFIKASI</p>
                                <h1 style="margin:12px 0 0;color:#ffffff;font-size:30px;line-height:1.2;">
                                    SELAMAT!<br><span style="color:#ecd800;">TIM KAMU DISETUJUI</span></h1>
                            @else
                                <p style="margin:0;color:#ecd800;font-size:13px;font-weight:bold;letter-spacing:3px;">
                                    PENGUMUMAN VERIFIKASI</p>
                                <h1 style="margin:12px 0 0;color:#ffffff;font-size:26px;line-height:1.3;">MOHON
                                    MAAF,<br><span style="color:#ecd800;">BELUM DAPAT DILANJUTKAN</span></h1>
                            @endif
                        </td>
                    </tr>

                    {{-- Isi --}}
                    <tr>
                        <td style="padding:32px 28px 8px;font-size:15px;line-height:1.7;">
                            <p style="margin:0 0 14px;">Halo, <strong>{{ $reg->nama_tim }}</strong>,</p>

                            @if ($lolos)
                                <p style="margin:0 0 14px;">Terima kasih telah mendaftar di <strong>DN Roboco
                                        2027</strong>. Data pendaftaran dan bukti pembayaran tim kamu sudah kami
                                    periksa, dan hasilnya: <strong>pendaftaran tim kamu DISETUJUI</strong>.</p>
                            @else
                                <p style="margin:0 0 14px;">Terima kasih telah mendaftar di <strong>DN Roboco
                                        2027</strong>. Setelah memeriksa data pendaftaran dan bukti pembayaran, dengan
                                    berat hati kami sampaikan bahwa <strong>pendaftaran tim kamu belum dapat kami
                                        lanjutkan</strong>.</p>
                            @endif
                        </td>
                    </tr>

                    {{-- Data tim --}}
                    <tr>
                        <td style="padding:0 28px 8px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="border:2px solid #0a0a0a;font-size:14px;">
                                <tr>
                                    <td
                                        style="padding:10px 14px;background:#f3f3f3;width:130px;font-weight:bold;border-bottom:1px solid #d4d4d4;">
                                        Nama Tim</td>
                                    <td style="padding:10px 14px;border-bottom:1px solid #d4d4d4;">{{ $reg->nama_tim }}
                                    </td>
                                </tr>
                                <tr>
                                    <td
                                        style="padding:10px 14px;background:#f3f3f3;font-weight:bold;border-bottom:1px solid #d4d4d4;">
                                        Kategori</td>
                                    <td style="padding:10px 14px;border-bottom:1px solid #d4d4d4;">{{ $reg->kategori }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 14px;background:#f3f3f3;font-weight:bold;">Anggota</td>
                                    <td style="padding:10px 14px;">
                                        {{ $reg->anggota1 }}<br>{{ $reg->anggota2 }}@if ($reg->anggota3)
                                            <br>{{ $reg->anggota3 }}
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    @if ($lolos)
                        {{-- Langkah selanjutnya --}}
                        <tr>
                            <td style="padding:24px 28px 8px;font-size:15px;line-height:1.7;">
                                <h2 style="margin:0 0 8px;font-size:15px;letter-spacing:2px;">&#9656; LANGKAH
                                    SELANJUTNYA</h2>
                                <p style="margin:0 0 18px;">Untuk koordinasi agenda lomba, informasi teknis, dan
                                    pengarahan awal, silakan bergabung ke grup WhatsApp resmi peserta melalui tombol di
                                    bawah ini.</p>
                                @if ($grupWa)
                                    <table role="presentation" cellpadding="0" cellspacing="0"
                                        style="margin:0 auto 14px;">
                                        <tr>
                                            <td style="background:#ecd800;border:2px solid #0a0a0a;">
                                                <a href="{{ $grupWa }}"
                                                    style="display:inline-block;padding:14px 30px;color:#0a0a0a;font-weight:bold;font-size:15px;text-decoration:none;">Gabung
                                                    Grup WhatsApp</a>
                                            </td>
                                        </tr>
                                    </table>
                                @endif
                                <p style="margin:0;font-size:13px;color:#555555;">Jika tidak berhasil bergabung ke grup
                                    WhatsApp melalui tombol yang tersedia, silakan klik <a
                                        href="https://chat.whatsapp.com/CE0myCoqQKOLYWCdCnQkGK"
                                        class="underline text-blue-700">tautan WhatsApp</a> berikut untuk
                                    bergabung secara langsung.</p>
                            </td>
                        </tr>
                    @else
                        <tr>
                            <td style="padding:24px 28px 8px;font-size:15px;line-height:1.7;">
                                <h2 style="margin:0 0 8px;font-size:15px;letter-spacing:2px;">&#9656; APA YANG BISA KAMU
                                    LAKUKAN</h2>
                                <p style="margin:0;">Jika menurut kamu ada kekeliruan, atau kamu ingin memperbaiki data
                                    dan bukti pembayaran, silakan hubungi narahubung di bawah ini. Kami senang membantu.
                                </p>
                            </td>
                        </tr>
                    @endif

                    {{-- Narahubung --}}
                    @if (!empty($kontak))
                        <tr>
                            <td style="padding:24px 28px 8px;font-size:14px;line-height:1.8;">
                                <h2 style="margin:0 0 6px;font-size:15px;letter-spacing:2px;">&#9656; INFORMASI LEBIH
                                    LANJUT</h2>
                                @foreach ($kontak as $k)
                                    <strong>CP: {{ $k['nama'] }}</strong><br>
                                    @if (!empty($k['nomor']))
                                        <a href="https://wa.me/{{ $k['nomor'] }}"
                                            style="color:#0a0a0a;">{{ $k['nomor'] }}</a><br>
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                    @endif

                    {{-- Penutup --}}
                    <tr>
                        <td style="padding:24px 28px 32px;font-size:15px;line-height:1.7;">
                            @if ($lolos)
                                <p style="margin:0;"><strong>Selamat berlomba dan sampai jumpa di arena!</strong></p>
                            @else
                                <p style="margin:0;">Terima kasih atas antusiasmu. Semoga kita bisa bertemu di
                                    kesempatan berikutnya.</p>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <td
                            style="background:#0a0a0a;padding:18px 28px;text-align:center;font-size:12px;color:#a3a3a3;">
                            DN Roboco 2027 &middot; Email ini dikirim otomatis, mohon tidak membalas langsung.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
