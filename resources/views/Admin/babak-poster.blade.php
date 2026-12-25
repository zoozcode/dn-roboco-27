{{--
    Bagan babak gugur ala poster: dua sisi simetris, piala di tengah.
    Butuh: $judul, $kiri, $kanan (daftar ronde: ['judul' =>, 'laga' => [...]]), $barisAwal,
           $final, $juara3 (boleh null), $sumber, $nJuara (nama juara, boleh null)
--}}
<style>
    .pos-bungkus { overflow-x: auto; border-radius: 16px; border: 1px solid #e5e7eb; }
    .pos { --w: 150px; --g: 34px; --garis: #d1d5db; position: relative; width: max-content; min-width: 100%; margin: 0 auto; padding: 26px 30px 34px; color: #1f2937;
           background: radial-gradient(900px 420px at 50% 38%, rgba(245,158,11,.16), transparent 70%), linear-gradient(180deg, #fffdf7, #ffffff 60%, #fffbeb); }
    .pos > * { position: relative; }
    .pos-judul { text-align: center; margin-bottom: 18px; }
    .pos-judul small { display: block; font-size: 12px; letter-spacing: .4em; text-transform: uppercase; color: #b45309; font-weight: 600; }
    .pos-judul h3 { margin: 4px 0 0; font-size: 30px; line-height: 1.1; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; color: #111827; }
    .pos-judul span { display: inline-block; margin-top: 8px; padding: 4px 14px; border-radius: 999px; background: #fef3c7; color: #92400e; font-size: 12px; font-weight: 600; letter-spacing: .12em; }

    .pos-isi { display: flex; justify-content: center; align-items: stretch; min-height: max(380px, calc(var(--n1) * 150px)); }
    .pos-sisi { display: grid; align-self: stretch; }
    .pos-sisi.kiri { grid-template-columns: repeat(var(--R), var(--w) var(--g)); }
    .pos-sisi.kanan { grid-template-columns: repeat(var(--R), var(--g) var(--w)); }
    .pos-sel { display: flex; align-items: center; justify-content: center; padding: 6px 0; }

    .pos-konek { position: relative; }
    .pos-konek i { position: absolute; top: 25%; bottom: 25%; width: 50%; border: 2px solid var(--garis); }
    .pos-konek i::after { content: ''; position: absolute; top: 50%; width: 100%; border-top: 2px solid var(--garis); margin-top: -1px; }
    .kiri .pos-konek i { left: 0; border-left: 0; } .kiri .pos-konek i::after { left: 100%; }
    .kanan .pos-konek i { right: 0; border-right: 0; } .kanan .pos-konek i::after { right: 100%; }
    .pos-konek.lurus::before { content: ''; position: absolute; top: 50%; left: 0; right: 0; border-top: 2px solid var(--garis); margin-top: -1px; }

    .pos-tengah { width: 210px; flex: none; display: grid; grid-template-rows: 1fr auto 1fr; justify-items: center; }
    .pos-piala { align-self: end; text-align: center; padding-bottom: 14px; }
    .pos-piala svg { display: block; margin: 0 auto; width: 118px; height: auto; filter: drop-shadow(0 8px 18px rgba(217,119,6,.35)); }
    .pos-piala .juara { margin-top: 8px; font-size: 11px; letter-spacing: .3em; text-transform: uppercase; color: #b45309; font-weight: 600; }
    .pos-piala .juara-nama { margin-top: 2px; font-size: 17px; font-weight: 800; color: #111827; max-width: 200px; overflow-wrap: anywhere; }
    .pos-final { position: relative; display: flex; justify-content: center; width: 100%; }
    .pos-final::before, .pos-final::after { content: ''; position: absolute; top: 50%; width: 30px; border-top: 2px solid var(--garis); margin-top: -1px; }
    .pos-final::before { left: 0; } .pos-final::after { right: 0; }
    .pos-j3 { align-self: start; padding-top: 22px; text-align: center; }
    .pos-j3 h4 { margin: 0 0 8px; font-size: 11px; letter-spacing: .24em; text-transform: uppercase; color: #6b7280; font-weight: 700; }

    .pk { width: var(--w); text-align: center; }
    .pk-baris { display: flex; align-items: flex-start; justify-content: center; gap: 4px; }
    .pk-tim { width: 58px; display: flex; flex-direction: column; align-items: center; gap: 5px; }
    .pk-lencana { width: 46px; height: 46px; border-radius: 999px; display: grid; place-items: center; font-weight: 700; font-size: 15px; color: #fff;
                  background: hsl(var(--h, 0) 55% 42%); border: 2px solid #fff; box-shadow: 0 0 0 1px #e5e7eb, 0 3px 8px rgba(0,0,0,.18); }
    .pk-tim.kosong .pk-lencana { background: #f9fafb; border: 2px dashed #d1d5db; color: #9ca3af; box-shadow: none; }
    .pk-nama { font-size: 10.5px; line-height: 1.15; font-weight: 600; color: #374151; max-width: 62px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; overflow-wrap: anywhere; }
    .pk-tim.kosong .pk-nama { font-weight: 500; font-style: italic; color: #9ca3af; font-size: 9.5px; }
    .pk-tim.menang .pk-lencana { border-color: #f59e0b; box-shadow: 0 0 0 3px rgba(245,158,11,.28), 0 3px 8px rgba(0,0,0,.18); }
    .pk-tim.menang .pk-nama { color: #92400e; font-weight: 700; }
    .pk-tim.kalah { opacity: .45; }
    .pk-vs { flex: none; min-width: 24px; margin-top: 15px; font-size: 11px; font-weight: 700; letter-spacing: .08em; color: #9ca3af; }
    .pk-pen { display: block; margin-top: 3px; padding: 1px 5px; border-radius: 999px; background: #f59e0b; color: #fff; font-size: 10px; font-weight: 700; letter-spacing: .04em; white-space: nowrap; }
    .pk-vs.skor { font-size: 14px; color: #b45309; letter-spacing: 0; margin-top: 13px; white-space: nowrap; }
    .pk-ket { margin-top: 7px; font-size: 10px; letter-spacing: .06em; color: #9ca3af; }
    .pk-ket b { color: #4b5563; }
    .pk-ket em { margin-left: 4px; padding: 1px 6px; border-radius: 999px; background: #dc2626; color: #fff; font-style: normal; font-weight: 700; }
    .pk-live .pk-lencana { box-shadow: 0 0 0 3px rgba(220,38,38,.45), 0 3px 8px rgba(0,0,0,.18); }
</style>

@php
    $R = count($kiri);
@endphp

<div class="pos-bungkus" id="posBungkus">
<div class="pos" id="poster" style="--n1: {{ $barisAwal }}; --R: {{ $R }}">
    <div class="pos-judul">
        <small>Knockout round</small>
        <h3>{{ $judul }}</h3>
        <span>DN Roboco 2027</span>
    </div>

    <div class="pos-isi">
        {{-- SISI KIRI --}}
        <div class="pos-sisi kiri" style="grid-template-rows: repeat({{ $barisAwal }}, 1fr)">
            @foreach ($kiri as $ri => $r)
                @php $span = 2 ** $ri; @endphp
                @foreach ($r['laga'] as $j => $m)
                    <div class="pos-sel" style="grid-column: {{ $ri * 2 + 1 }}; grid-row: {{ $j * $span + 1 }} / span {{ $span }}">
                        @include('Admin.babak-poster-kartu', ['m' => $m, 'sumber' => $sumber])
                    </div>
                @endforeach
                @if ($ri < $R - 1)
                    @for ($k = 0; $k < intdiv(count($r['laga']), 2); $k++)
                        <div class="pos-konek" style="grid-column: {{ $ri * 2 + 2 }}; grid-row: {{ $k * $span * 2 + 1 }} / span {{ $span * 2 }}"><i></i></div>
                    @endfor
                @else
                    <div class="pos-konek lurus" style="grid-column: {{ $ri * 2 + 2 }}; grid-row: 1 / span {{ $barisAwal }}"></div>
                @endif
            @endforeach
        </div>

        {{-- TENGAH --}}
        <div class="pos-tengah">
            <div class="pos-piala">
                <svg viewBox="0 0 120 160" role="img" aria-label="Piala">
                    <defs>
                        <linearGradient id="emas" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" stop-color="#fff6c2"/><stop offset=".45" stop-color="#f7c948"/><stop offset="1" stop-color="#b7791f"/>
                        </linearGradient>
                        <linearGradient id="emasGelap" x1="0" y1="0" x2="1" y2="0">
                            <stop offset="0" stop-color="#b7791f"/><stop offset=".5" stop-color="#f7c948"/><stop offset="1" stop-color="#b7791f"/>
                        </linearGradient>
                    </defs>
                    <path d="M30 22 C8 22 8 58 34 64" fill="none" stroke="url(#emas)" stroke-width="7" stroke-linecap="round"/>
                    <path d="M90 22 C112 22 112 58 86 64" fill="none" stroke="url(#emas)" stroke-width="7" stroke-linecap="round"/>
                    <path d="M28 12 H92 V52 C92 82 76 98 60 102 C44 98 28 82 28 52 Z" fill="url(#emas)"/>
                    <path d="M40 18 H50 V56 C50 74 56 88 60 96 C48 90 40 76 40 56 Z" fill="#fff" opacity=".45"/>
                    <path d="M60 28 l5.2 10.6 11.7 1.7 -8.5 8.3 2 11.6 -10.4 -5.5 -10.4 5.5 2 -11.6 -8.5 -8.3 11.7 -1.7 Z" fill="#92400e" opacity=".55"/>
                    <rect x="54" y="100" width="12" height="26" fill="url(#emasGelap)"/>
                    <path d="M36 124 H84 L90 142 H30 Z" fill="url(#emas)"/>
                    <rect x="26" y="140" width="68" height="14" rx="4" fill="url(#emasGelap)"/>
                </svg>
                @if ($nJuara)
                    <div class="juara">Juara</div>
                    <div class="juara-nama">{{ $nJuara }}</div>
                @endif
            </div>

            <div class="pos-final">
                @include('Admin.babak-poster-kartu', ['m' => $final, 'sumber' => $sumber])
            </div>

            <div class="pos-j3">
                @if ($juara3)
                    <h4>Perebutan juara 3</h4>
                    @include('Admin.babak-poster-kartu', ['m' => $juara3, 'sumber' => $sumber])
                @endif
            </div>
        </div>

        {{-- SISI KANAN (cermin): kolom dihitung terbalik --}}
        <div class="pos-sisi kanan" style="grid-template-rows: repeat({{ $barisAwal }}, 1fr)">
            <div class="pos-konek lurus" style="grid-column: 1; grid-row: 1 / span {{ $barisAwal }}"></div>
            @foreach ($kanan as $ri => $r)
                @php
                    $span = 2 ** $ri;
                    $kolKartu = ($R - 1 - $ri) * 2 + 2;
                @endphp
                @foreach ($r['laga'] as $j => $m)
                    <div class="pos-sel" style="grid-column: {{ $kolKartu }}; grid-row: {{ $j * $span + 1 }} / span {{ $span }}">
                        @include('Admin.babak-poster-kartu', ['m' => $m, 'sumber' => $sumber])
                    </div>
                @endforeach
                @if ($ri < $R - 1)
                    @for ($k = 0; $k < intdiv(count($r['laga']), 2); $k++)
                        <div class="pos-konek" style="grid-column: {{ $kolKartu - 1 }}; grid-row: {{ $k * $span * 2 + 1 }} / span {{ $span * 2 }}"><i></i></div>
                    @endfor
                @endif
            @endforeach
        </div>
    </div>
</div>
</div>

<script>
    // Muat penuh di lebar layar: kecilkan poster kalau wadahnya lebih sempit (zoom didukung Chrome, Edge, Safari, Firefox baru)
    (function () {
        var w = document.getElementById('posBungkus'), p = document.getElementById('poster');
        if (!w || !p) return;
        function pas() {
            p.style.zoom = 1;
            var lebar = p.scrollWidth, ruang = w.clientWidth;
            p.style.zoom = lebar > ruang ? Math.max(0.65, ruang / lebar) : 1;
        }
        pas();
        window.addEventListener('resize', pas);
        window.addEventListener('load', pas);
    })();
</script>
