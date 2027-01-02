@extends('wasit.layout')

@section('judul', 'Ruang Pertandingan')

@section('isi')
    @php
        $live = $m->status === 'live';
        $selesai = $m->status === 'finished';
        $labelSkor = $sumo ? 'Ronde dimenangkan' : 'Gol';
        $tim = ['a' => ($m->timA?->nama_tim ?? 'Menunggu'), 'b' => ($m->timB?->nama_tim ?? 'Menunggu')];
        $namaAksi = ['mulai' => 'Pertandingan dimulai', 'tambah' => '+1', 'kurang' => '-1', 'selesai' => 'Pertandingan selesai', 'batal' => 'Mulai dibatalkan',
                     'jam_mulai' => 'Jam dimulai', 'jam_jeda' => 'Jam dijeda', 'jam_lanjut' => 'Jam dilanjutkan', 'jam_fase' => 'Pindah fase jam', 'jam_ulang' => 'Waktu fase diulang',
                     'penalti_mulai' => 'Adu penalti dimulai', 'penalti_gol' => 'Penalti: gol', 'penalti_gagal' => 'Penalti: gagal', 'penalti_urung' => 'Tendangan diurungkan', 'penalti_batal' => 'Adu penalti dibatalkan'];
        // Adu penalti: hanya Robot Soccer, di babak gugur dan di laga penentu grup (tanpa perpanjangan waktu)
        $bisaPenalti = ! $sumo && ($m->tahap !== 'grup' || $m->penentu);
    @endphp

    <a href="{{ url('wasit') }}" class="mb-4 inline-flex items-center gap-1.5 rounded-full border border-gray-200 bg-white px-3.5 py-1.5 text-sm font-semibold text-gray-600 transition hover:border-amber-400 hover:text-amber-700">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg> Daftar tugas
    </a>

    <div class="mb-4 flex flex-wrap items-center gap-1.5 text-[11px]">
        <span @class(['rounded-full px-2.5 py-1 font-semibold', 'bg-red-50 text-red-700' => $sumo, 'bg-indigo-50 text-indigo-600' => ! $sumo])>{{ $m->kategori }}</span>
        <span class="rounded-full bg-amber-50 px-2.5 py-1 font-semibold text-amber-700">{{ $m->penentu ? 'Grup ' . $m->grup?->nama . ' · Laga penentu' : ($m->grup ? 'Grup ' . $m->grup->nama . ' · Ronde ' . $m->ronde : $m->labelTahap()) }}</span>
        @if ($m->penentu) <span class="rounded-full bg-amber-500 px-2.5 py-1 font-semibold text-white">Hanya menentukan peringkat</span> @endif
        @if ($sumo) <span class="rounded-full bg-gray-900 px-2.5 py-1 font-bold text-white">BO{{ $targetSumo * 2 - 1 }} &middot; menang {{ $targetSumo }} ronde</span> @endif
        @if ($m->arena) <span class="rounded-full bg-gray-900 px-2.5 py-1 font-bold text-amber-300">{{ $m->labelMeja() }}</span> @endif
    </div>

    @if ($m->status === 'scheduled')
        <form action="{{ url('wasit/pertandingan/' . $m->id . '/mulai') }}" method="POST" class="mb-4">
            @csrf
            <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-2xl bg-amber-500 py-4 text-lg font-bold text-white shadow-lg shadow-amber-500/25 transition active:scale-95 hover:bg-amber-600">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg> Mulai pertandingan
            </button>
        </form>
    @endif

    {{-- JAM PERTANDINGAN (hanya Robot Soccer): 2 ronde x 3 menit + 1 menit pergantian sisi --}}
    @if (! $sumo && ($live || $m->jam_fase))
        <section id="panelJam" class="mb-4 rounded-3xl border border-gray-200 bg-white p-3.5 shadow-sm sm:p-4 min-[1300px]:p-5">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p id="jamFase" class="text-[11px] font-bold uppercase tracking-widest text-amber-700 sm:text-xs min-[1300px]:text-sm">Belum dimulai</p>
                    <p id="jamAngka" class="num mt-0.5 text-4xl font-bold leading-none text-gray-900 sm:text-5xl min-[1300px]:mt-1 min-[1300px]:text-6xl">3:00</p>
                    <p id="jamHabis" hidden class="mt-1 animate-pulse text-[11px] font-extrabold min-[1300px]:mt-2 min-[1300px]:text-sm uppercase tracking-widest text-red-600">Waktu habis</p>
                </div>
                @if ($live)
                    <div class="shrink-0">
                        <button type="button" id="jamMulai" data-jam="mulai" class="rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-bold sm:px-6 sm:py-3 min-[1300px]:rounded-2xl min-[1300px]:px-6 min-[1300px]:py-3 min-[1300px]:text-base text-white shadow transition active:scale-95 hover:bg-amber-600 disabled:opacity-50">Mulai Ronde 1</button>
                        <button type="button" id="jamJeda" data-jam="jeda" class="rounded-xl bg-gray-800 px-6 py-2.5 text-sm font-bold sm:px-8 sm:py-3 min-[1300px]:rounded-2xl min-[1300px]:px-8 min-[1300px]:py-3 min-[1300px]:text-base text-white shadow transition active:scale-95 hover:bg-gray-900 disabled:opacity-50" hidden>Jeda</button>
                        <button type="button" id="jamLanjut" data-jam="lanjut" class="max-w-[9rem] rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-bold sm:max-w-none sm:px-6 sm:py-3 min-[1300px]:rounded-2xl min-[1300px]:px-6 min-[1300px]:py-3 min-[1300px]:text-base leading-tight text-white shadow transition active:scale-95 hover:bg-amber-600 disabled:opacity-50" hidden>Lanjut</button>
                    </div>
                @endif
            </div>

            @if ($live)
                <div class="flex gap-2">
                    <button type="button" id="jamFaseBtn" data-jam="fase" class="mt-2.5 flex-1 rounded-lg border border-teal-500 bg-teal-500 px-3 py-2 text-xs font-bold sm:py-2.5 sm:text-sm min-[1300px]:mt-4 min-[1300px]:rounded-xl min-[1300px]:py-3 min-[1300px]:text-base leading-snug text-white transition active:scale-95 hover:bg-teal-600 disabled:opacity-50" hidden>Berikutnya</button>
                    <button type="button" id="jamUlang" data-jam="ulang" class="mt-2.5 shrink-0 rounded-lg border-2 border-gray-300 bg-gray-100 px-3 py-2 text-xs font-semibold sm:px-4 sm:py-2.5 sm:text-sm min-[1300px]:mt-4 min-[1300px]:rounded-xl min-[1300px]:px-6 min-[1300px]:py-3 min-[1300px]:text-base text-gray-600 transition hover:border-red-300 hover:bg-red-50 hover:text-red-600 disabled:opacity-50" hidden><svg class="mr-1.5 inline h-3.5 w-3.5 align-[-2px] sm:h-4 sm:w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>Ulang waktu</button>
                </div>
            @endif

            <p class="mt-2.5 text-[11px] leading-relaxed text-gray-500 sm:text-xs min-[1300px]:mt-4 min-[1300px]:text-sm">{!! $m->penentu ? '1 ronde 2 menit (laga penentu)' : '2 ronde &times; 3 menit + 1 menit pergantian sisi' !!}. Waktu terus berjalan (termasuk retry) kecuali wasit menekan Jeda. Waktu habis hanya memberi tanda.</p>
        </section>
    @endif

    @if ($live && ! $sumo && ! $m->jam_fase)
        <p id="kunciSkor" class="mb-4 rounded-2xl border border-amber-300 bg-amber-50 px-4 py-3 text-center text-sm font-semibold text-amber-800">Tekan <b>Mulai Ronde 1</b> dulu. Skor baru bisa ditambah setelah waktu pertandingan dimulai.</p>
    @endif

    {{-- PAPAN SKOR --}}
    <div class="overflow-hidden rounded-3xl bg-gradient-to-br from-gray-900 to-slate-800 text-white shadow-xl">
        <div class="flex items-center justify-between px-5 pt-5 sm:px-8">
            <span class="text-[11px] font-bold uppercase tracking-[.22em] text-white/45">{{ $labelSkor }}</span>
            <span id="badgeStatus" @class(['inline-flex items-center gap-2 rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-wider', 'bg-red-600 text-white' => $live, 'bg-emerald-500/15 text-emerald-300' => $selesai, 'bg-white/10 text-white/60' => ! $live && ! $selesai])>
                @if ($live) <span class="denyut h-1.5 w-1.5 rounded-full bg-white"></span> Live @elseif ($selesai) Selesai @else Terjadwal @endif
            </span>
        </div>

        <div class="relative grid grid-cols-2">
            <span class="num pointer-events-none absolute left-1/2 top-[3.2rem] z-10 -translate-x-1/2 text-xs font-bold tracking-widest text-white/30 sm:top-[3.6rem]" aria-hidden="true">VS</span>
            <div class="pointer-events-none absolute inset-y-6 left-1/2 w-px bg-white/10" aria-hidden="true"></div>

            @foreach (['a', 'b'] as $k)
                <div class="flex min-w-0 flex-col items-center px-3 pb-7 pt-5 text-center sm:px-8 min-[1300px]:pb-10">
                    <p class="flex h-[2.6rem] w-full items-center justify-center text-[13px] font-semibold leading-tight text-white/90 sm:h-[3.2rem] sm:text-lg min-[1300px]:h-[4.2rem] min-[1300px]:text-3xl" title="{{ $tim[$k] }}"><span class="line-clamp-2 break-words">{{ $tim[$k] }}</span></p>
                    <p id="skor-{{ $k }}" class="num mt-2 text-[5.5rem] font-bold leading-none text-white sm:text-[8rem] min-[1300px]:text-[13rem]">{{ (int) ($k === 'a' ? $m->skor_a : $m->skor_b) }}</p>
                    {{-- skor kecil perpanjangan / adu penalti --}}
                    <p id="tbkecil-{{ $k }}" class="num mt-2 text-xs font-bold uppercase tracking-widest text-amber-300 sm:text-sm min-[1300px]:text-2xl" @if ($m->tb_jenis !== 'penalti') hidden @endif>Pen {{ (int) ($k === 'a' ? $m->tb_a : $m->tb_b) }}</p>

                    @if ($sumo)
                        <div class="mt-3 flex gap-1.5" aria-hidden="true">
                            @for ($i = 1; $i <= $targetSumo; $i++)
                                <span data-titik="{{ $k }}" data-ke="{{ $i }}" class="h-1.5 w-8 rounded-full {{ (int) ($k === 'a' ? $m->skor_a : $m->skor_b) >= $i ? 'bg-amber-400' : 'bg-white/15' }}"></span>
                            @endfor
                        </div>
                    @endif

                    @if ($live)
                        <div class="mt-6 flex w-full max-w-[210px] flex-col gap-2 min-[1300px]:max-w-[340px]">
                            <button type="button" data-skor data-tim="{{ $k }}" data-aksi="tambah" @if (! $sumo && ! $m->jam_fase) disabled @endif
                                class="rounded-2xl bg-amber-500 py-4 text-lg font-bold text-white shadow-lg transition active:scale-95 hover:bg-amber-600 disabled:opacity-50 sm:text-xl min-[1300px]:py-6 min-[1300px]:text-3xl">
                                {{ $sumo ? '+ Ronde' : '+1 Gol' }}
                            </button>
                            <button type="button" data-skor data-tim="{{ $k }}" data-aksi="kurang"
                                class="rounded-xl border border-white/15 bg-white/5 py-2.5 text-xs font-semibold text-white/65 transition active:scale-95 hover:border-red-400 hover:text-red-300 disabled:opacity-50 sm:text-sm">
                                &minus;1 koreksi
                            </button>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        @if ($selesai)
            <div class="border-t border-white/10 bg-emerald-500/10 px-5 py-4 text-center text-sm font-semibold text-emerald-300">
                @if ($m->pemenang_id)
                    Pemenang: {{ (int) $m->pemenang_id === (int) $m->tim_a_id ? $tim['a'] : $tim['b'] }}
                    @if ($m->tb_jenis)
                        <span class="mt-0.5 block text-xs font-medium text-emerald-200">Skor {{ (int) $m->skor_a }} - {{ (int) $m->skor_b }}, dimenangkan lewat {{ $m->ringkasTiebreak() }}</span>
                    @endif
                @else
                    Hasil seri
                @endif
                <span class="mt-0.5 block text-xs font-normal text-emerald-300/70">Skor sudah terkunci. Hubungi admin bila ada kesalahan.</span>
            </div>
        @endif
    </div>

    {{-- ADU PENALTI (Soccer: babak gugur dan laga penentu, hanya saat live). Tanpa perpanjangan waktu. --}}
    @if ($live && $bisaPenalti)
        <section id="panelTb" class="mt-4 overflow-hidden rounded-3xl border border-amber-300 bg-amber-50" @if ((int) $m->skor_a !== (int) $m->skor_b && ! $m->tb_jenis) hidden @endif>
            <div id="tbPilih" @if ($m->tb_jenis) hidden @endif>
                <div class="p-5 text-center">
                    <p class="text-sm font-bold text-amber-900">Skor seri setelah 2 ronde. Pemenang harus ditentukan lewat adu penalti.</p>
                    <p class="mt-1 text-xs text-amber-800/80">Tiap tim 3 tendangan bergantian. Bila masih sama, sudden death: satu tendangan per tim tiap putaran, pemenang bila unggul satu gol setelah jumlah tendangan sama.</p>
                    <button type="button" data-tb data-aksi="mulai" class="mt-4 w-full rounded-2xl bg-amber-500 py-3.5 text-base font-bold text-white shadow transition active:scale-95 hover:bg-amber-600 disabled:opacity-50">Mulai adu penalti</button>
                </div>
            </div>

            <div id="tbAktif" @unless ($m->tb_jenis) hidden @endunless>
                <div class="flex items-center justify-between gap-3 border-b border-amber-200 bg-amber-100/70 px-5 py-3">
                    <p class="text-sm font-bold text-amber-900">Adu penalti <span id="tbMode" class="ml-1 rounded-full bg-amber-500 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white"></span></p>
                    <button type="button" data-tb data-aksi="batal" class="text-xs font-semibold text-amber-800 underline decoration-amber-400 underline-offset-2 hover:text-red-600 disabled:opacity-50">Batalkan</button>
                </div>
                <div class="grid grid-cols-2 divide-x divide-amber-200">
                    @foreach (['a', 'b'] as $k)
                        <div id="tbKolom-{{ $k }}" class="flex min-w-0 flex-col items-center px-3 py-5 text-center">
                            <p class="w-full truncate text-xs font-semibold text-amber-900/80 sm:text-sm" title="{{ $tim[$k] }}">{{ $tim[$k] }}</p>
                            <p id="tb-{{ $k }}" class="num mt-1 text-6xl font-bold leading-none text-gray-900">{{ (int) ($k === 'a' ? $m->tb_a : $m->tb_b) }}</p>
                            <div id="tbDots-{{ $k }}" class="mt-3 flex min-h-[28px] flex-wrap justify-center gap-1.5"></div>
                        </div>
                    @endforeach
                </div>
                <div id="tbMenang" class="border-t border-amber-200 bg-emerald-50 px-5 py-3 text-center text-sm font-bold text-emerald-700" hidden></div>
                <div id="tbAksi" class="border-t border-amber-200 bg-white/60 px-5 py-4">
                    <p id="tbGiliran" class="mb-3 text-center text-sm font-bold text-amber-900"></p>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" data-tb data-aksi="gol" class="rounded-2xl bg-emerald-600 py-4 text-lg font-bold text-white shadow transition active:scale-95 hover:bg-emerald-700 disabled:opacity-50">&#9917; GOL</button>
                        <button type="button" data-tb data-aksi="gagal" class="rounded-2xl bg-red-600 py-4 text-lg font-bold text-white shadow transition active:scale-95 hover:bg-red-700 disabled:opacity-50">&times; GAGAL</button>
                    </div>
                </div>
                <div class="border-t border-amber-200 bg-amber-100/50 px-5 py-2.5 text-center">
                    <button type="button" data-tb data-aksi="urung" class="text-xs font-semibold text-amber-800 underline decoration-amber-400 underline-offset-2 hover:text-red-600 disabled:opacity-50">Urungkan tendangan terakhir</button>
                    <p id="tbCatatan" class="mt-1 text-xs text-amber-900/80"></p>
                </div>
            </div>
        </section>
    @endif

    <p id="pesanSkor" role="alert" class="mt-3 hidden rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700"></p>

    {{-- TOMBOL STATUS --}}
    <div class="mt-5 space-y-3">
        @if ($live)
            <form id="formSelesai" action="{{ url('wasit/pertandingan/' . $m->id . '/selesai') }}" method="POST">
                @csrf
                <button type="button" id="btnSelesai" class="w-full rounded-2xl bg-emerald-600 py-4 text-base font-bold text-white shadow transition hover:bg-emerald-700">&#10003; Selesai pertandingan</button>
            </form>
            <form id="formBatal" action="{{ url('wasit/pertandingan/' . $m->id . '/batal') }}" method="POST">
                @csrf
                <button type="button" id="btnBatal" class="w-full rounded-xl border border-gray-300 bg-white py-3 text-sm font-semibold text-gray-500 transition hover:border-red-300 hover:text-red-600">Salah mulai? Batalkan (hanya jika skor 0 - 0)</button>
            </form>
        @endif
    </div>

    {{-- RIWAYAT --}}
    <section class="mt-8">
        <h2 class="mb-3 text-xs font-bold uppercase tracking-[.2em] text-gray-500">Riwayat terakhir</h2>
        <ul id="riwayat" class="divide-y divide-gray-100 overflow-hidden rounded-2xl border border-gray-200 bg-white text-sm shadow-sm">
            @forelse ($logs as $l)
                <li class="flex items-center justify-between gap-3 px-4 py-3">
                    <span class="font-medium text-gray-700">
                        {{ $namaAksi[$l->aksi] ?? $l->aksi }}{{ $l->tim ? ' · ' . $tim[$l->tim] : '' }}
                    </span>
                    <span class="shrink-0 text-xs text-gray-400">{{ $l->skor_a }} - {{ $l->skor_b }} &middot; {{ $l->created_at->timezone('Asia/Jakarta')->format('H.i.s') }}</span>
                </li>
            @empty
                <li id="riwayatKosong" class="px-4 py-6 text-center text-gray-400">Belum ada aktivitas.</li>
            @endforelse
        </ul>
    </section>
@endsection

@push('skrip')
<script>
    (function () {
        var urlSkor = "{{ url('wasit/pertandingan/' . $m->id . '/skor') }}";
        var csrf = document.querySelector('meta[name="csrf-token"]').content;
        var nama = { a: @json($tim['a']), b: @json($tim['b']) };
        var sumo = @json($sumo);
        var target = {{ $targetSumo }};
        var sibuk = false;
        var urlTb = "{{ url('wasit/pertandingan/' . $m->id . '/tiebreak') }}";
        var tbJenis = @json($m->tb_jenis);
        var urut = @json((string) $m->pen_urut);
        var penentu = @json((bool) $m->penentu);
        var NAMA_AKSI_TB = { penalti_mulai: 'Adu penalti dimulai', penalti_gol: 'Penalti: gol', penalti_gagal: 'Penalti: gagal', penalti_urung: 'Tendangan diurungkan', penalti_batal: 'Adu penalti dibatalkan' };
        var pesan = document.getElementById('pesanSkor');

        function tampilPesan(teks) {
            pesan.textContent = teks; pesan.classList.remove('hidden');
            clearTimeout(tampilPesan.t); tampilPesan.t = setTimeout(function () { pesan.classList.add('hidden'); }, 4000);
        }

        // ---------- Jam pertandingan Robot Soccer ----------
        var urlJam = "{{ url('wasit/pertandingan/' . $m->id . '/jam') }}";
        var jam = @json($m->jamData());
        var jamPenentu = penentu;
        var selisihJam = {{ now()->getTimestampMs() }} - Date.now();   // koreksi selisih jam HP/laptop dengan server
        var bunyiUntuk = null;
        function sisaJam() {
            if (!jam) return 180;
            return jam.jalan ? Math.max(0, Math.ceil((jam.akhir - (Date.now() + selisihJam)) / 1000)) : jam.sisa;
        }
        function fmtJam(s) { return Math.floor(s / 60) + ':' + ('0' + (s % 60)).slice(-2); }
        function bunyi() {
            try {
                var c = new (window.AudioContext || window.webkitAudioContext)();
                [0, .35, .7].forEach(function (t) {
                    var o = c.createOscillator(), g = c.createGain();
                    o.frequency.value = 880; o.connect(g); g.connect(c.destination);
                    g.gain.setValueAtTime(.25, c.currentTime + t); o.start(c.currentTime + t); o.stop(c.currentTime + t + .25);
                });
            } catch (e) {}
        }
        var TOMBOL_FASE = { ronde1: jamPenentu ? 'Akhiri waktu pertandingan' : 'Akhiri ronde 1 \u2192 pergantian sisi', sisi: 'Selesai \u2192 siapkan ronde 2', ronde2: 'Akhiri waktu pertandingan' };
        // Soccer: skor baru bisa ditambah setelah jam dimulai (Mulai Ronde 1). Koreksi -1 tetap boleh.
        function aturTombolSkor() {
            var kunci = !sumo && !jam;
            document.querySelectorAll('[data-skor]').forEach(function (b) {
                b.disabled = !!tbJenis || (kunci && b.dataset.aksi === 'tambah');
            });
            var info = document.getElementById('kunciSkor'); if (info) info.hidden = !kunci;
        }
        function segarJam() {
            aturTombolSkor();
            var angka = document.getElementById('jamAngka'); if (!angka) return;
            var s = sisaJam(), fase = jam ? jam.fase : null;
            var habis = !!jam && fase !== 'selesai' && s === 0;
            angka.textContent = fmtJam(s);
            angka.classList.toggle('text-red-600', habis || (!!jam && jam.jalan && s <= 10));
            angka.classList.toggle('text-gray-900', !(habis || (!!jam && jam.jalan && s <= 10)));
            document.getElementById('jamFase').textContent = jam ? jam.label + (jam.jalan ? '' : (fase === 'selesai' ? '' : ' \u00b7 dijeda')) : 'Belum dimulai';
            document.getElementById('jamHabis').hidden = !habis;
            if (habis && jam.jalan && bunyiUntuk !== fase) { bunyiUntuk = fase; bunyi(); }

            var tampil = function (id, ya) { var e = document.getElementById(id); if (e) e.hidden = !ya; };
            tampil('jamMulai', !jam);
            tampil('jamJeda', !!jam && jam.jalan);
            tampil('jamLanjut', !!jam && !jam.jalan && fase !== 'selesai' && s > 0);
            tampil('jamFaseBtn', !!jam && fase !== 'selesai');
            tampil('jamUlang', !!jam && fase !== 'selesai');
            var lanjut = document.getElementById('jamLanjut');
            if (lanjut && jam) lanjut.textContent = (jam.fase !== 'ronde1' && s === (jam.fase === 'sisi' ? 60 : 180)) ? 'Mulai ' + jam.label.toLowerCase() : 'Lanjut';
            var fb = document.getElementById('jamFaseBtn');
            if (fb && jam) {
                fb.textContent = TOMBOL_FASE[fase] || 'Berikutnya';
                // "Akhiri waktu pertandingan" (fase terakhir) tampil merah, fase lain teal
                var akhir = fase === 'ronde2' || (fase === 'ronde1' && jamPenentu);
                ['border-teal-500', 'bg-teal-500', 'hover:bg-teal-600'].forEach(function (c) { fb.classList.toggle(c, !akhir); });
                ['border-red-600', 'bg-red-600', 'hover:bg-red-700'].forEach(function (c) { fb.classList.toggle(c, akhir); });
            }
        }
        function kirimJam(aksi, tombol) {
            var tanya = null;
            if (aksi === 'ulang') tanya = { judul: 'Ulang waktu fase?', teks: 'Waktu fase ini dikembalikan penuh dan dijeda.', ya: 'Ya, ulang', warna: '#dc2626', icon: 'warning' };
            else if (aksi === 'fase' && jam && jam.jalan && sisaJam() > 0) tanya = { judul: 'Pindah fase sekarang?', teks: 'Waktu masih berjalan (' + fmtJam(sisaJam()) + '). Tetap pindah ke fase berikutnya?', ya: 'Ya, pindah', warna: '#d97706', icon: 'question' };
            if (!tanya) { jalankanJam(aksi, tombol); return; }
            Swal.fire({
                icon: tanya.icon, title: tanya.judul, text: tanya.teks,
                showCancelButton: true, confirmButtonColor: tanya.warna, cancelButtonColor: '#6b7280',
                confirmButtonText: tanya.ya, cancelButtonText: 'Batal', reverseButtons: true, focusCancel: true
            }).then(function (r) { if (r.isConfirmed) jalankanJam(aksi, tombol); });
        }
        function jalankanJam(aksi, tombol) {
            tombol.disabled = true;
            fetch(urlJam, { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }, body: JSON.stringify({ aksi: aksi }) })
                .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); })
                .then(function (h) {
                    if (!h.ok) { tampilPesan(h.d.pesan || 'Gagal mengubah jam.'); return; }
                    jam = h.d.jam; selisihJam = h.d.ms - Date.now(); segarJam();
                })
                .catch(function () { tampilPesan('Koneksi bermasalah. Coba lagi.'); })
                .then(function () { tombol.disabled = false; });
        }
        document.querySelectorAll('[data-jam]').forEach(function (b) { b.addEventListener('click', function () { kirimJam(b.dataset.jam, b); }); });
        segarJam(); setInterval(segarJam, 250);
        function setSkor(a, b) {
            document.getElementById('skor-a').textContent = a;
            document.getElementById('skor-b').textContent = b;
            document.querySelectorAll('[data-titik]').forEach(function (t) {
                var nilai = t.dataset.titik === 'a' ? a : b;
                t.classList.toggle('bg-amber-400', nilai >= +t.dataset.ke);
                t.classList.toggle('bg-white/15', nilai < +t.dataset.ke);
            });
        }
        // Keadaan adu penalti dari urutan tendangan (sama dengan WasitController::statusPenalti)
        function statusP(u) {
            var a = 0, b = 0, ka = 0, kb = 0;
            for (var i = 0; i < u.length; i++) {
                if (i % 2 === 0) { ka++; if (u[i] === 'g') a++; } else { kb++; if (u[i] === 'g') b++; }
            }
            var pem = (ka === kb && ka >= 3 && a !== b) ? (a > b ? 'a' : 'b') : null;
            return { a: a, b: b, ka: ka, kb: kb, giliran: u.length % 2 === 0 ? 'a' : 'b', pemenang: pem, sudden: Math.min(ka, kb) >= 3 && pem === null };
        }
        function gambarTitik(k, st) {
            var box = document.getElementById('tbDots-' + k); if (!box) return;
            box.textContent = '';
            var hasil = [];
            for (var i = (k === 'a' ? 0 : 1); i < urut.length; i += 2) hasil.push(urut[i]);
            var slot = Math.max(3, hasil.length);
            for (var j = 0; j < slot; j++) {
                var d = document.createElement('span');
                d.className = 'inline-flex h-7 w-7 items-center justify-center rounded-full text-sm font-bold ';
                if (hasil[j] === 'g') { d.className += 'bg-emerald-500 text-white'; d.textContent = '\u25CF'; }
                else if (hasil[j] === 'x') { d.className += 'bg-red-500 text-white'; d.textContent = '\u2715'; }
                else { d.className += 'border border-amber-300 bg-white text-amber-300'; d.textContent = '\u25CB'; }
                box.appendChild(d);
            }
        }
        // Tampilan panel adu penalti mengikuti skor: muncul saat seri, atau selama adu penalti berjalan
        function segarTb() {
            var panel = document.getElementById('panelTb'); if (!panel) return;
            var seri = document.getElementById('skor-a').textContent === document.getElementById('skor-b').textContent;
            panel.hidden = !seri && !tbJenis;
            document.getElementById('tbPilih').hidden = !!tbJenis;
            document.getElementById('tbAktif').hidden = !tbJenis;
            var st = statusP(urut);
            if (tbJenis) {
                document.getElementById('tb-a').textContent = st.a; document.getElementById('tb-b').textContent = st.b;
                gambarTitik('a', st); gambarTitik('b', st);
                var mode = document.getElementById('tbMode');
                mode.textContent = st.sudden ? 'Sudden death' : '3 tendangan';
                var menang = document.getElementById('tbMenang');
                menang.hidden = !st.pemenang;
                if (st.pemenang) menang.textContent = 'Pemenang adu penalti: ' + nama[st.pemenang] + ' (' + st.a + ' - ' + st.b + ')';
                document.getElementById('tbAksi').hidden = !!st.pemenang;
                document.getElementById('tbGiliran').textContent = 'Giliran menendang: ' + nama[st.giliran] + (st.sudden ? ' (sudden death)' : ' (tendangan ke-' + (Math.floor(urut.length / 2) + 1) + ')');
                document.getElementById('tbCatatan').textContent = st.pemenang
                    ? 'Tombol Selesai sudah aktif. Salah catat? Urungkan tendangan terakhir.'
                    : 'Pemenang ditentukan setelah kedua tim menendang sama banyak (minimal 3) dan golnya berbeda.';
            }
            // skor kecil di papan skor utama
            ['a', 'b'].forEach(function (k) {
                var e = document.getElementById('tbkecil-' + k); if (!e) return;
                var pen = tbJenis === 'penalti';
                if (pen) e.textContent = 'Pen ' + st[k];
                e.hidden = !pen;
            });
            // selama adu penalti, skor pertandingan dikunci
            aturTombolSkor();
        }
        function tambahRiwayat(aksi, tim, a, b) {
            var kosong = document.getElementById('riwayatKosong'); if (kosong) kosong.remove();
            var li = document.createElement('li');
            li.className = 'flex items-center justify-between gap-3 px-4 py-3';
            var kiri = document.createElement('span'); kiri.className = 'font-medium text-gray-700';
            kiri.textContent = NAMA_AKSI_TB[aksi] ? NAMA_AKSI_TB[aksi] + (tim ? ' · ' + nama[tim] : '') : (aksi === 'tambah' ? '+1' : '-1') + ' · ' + nama[tim];
            var kanan = document.createElement('span'); kanan.className = 'shrink-0 text-xs text-gray-400';
            kanan.textContent = a + ' - ' + b + ' · ' + new Date().toLocaleTimeString('id-ID', { timeZone: 'Asia/Jakarta' }).replace(/:/g, '.');
            li.appendChild(kiri); li.appendChild(kanan);
            var ul = document.getElementById('riwayat'); ul.insertBefore(li, ul.firstChild);
            while (ul.children.length > 10) ul.removeChild(ul.lastChild);
        }

        document.addEventListener('click', function (e) {
            var tombol = e.target.closest('[data-skor]');
            if (tombol) {
                if (sibuk) return;
                sibuk = true;
                var semua = document.querySelectorAll('[data-skor]');
                semua.forEach(function (b) { b.disabled = true; });

                fetch(urlSkor, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ tim: tombol.dataset.tim, aksi: tombol.dataset.aksi })
                }).then(function (res) {
                    return res.json().then(function (d) { return { ok: res.ok, d: d }; });
                }).then(function (r) {
                    if (!r.ok) { tampilPesan(r.d.pesan || 'Gagal menyimpan skor. Coba lagi.'); return; }
                    setSkor(r.d.skor_a, r.d.skor_b);
                    segarTb();
                    tambahRiwayat(tombol.dataset.aksi, tombol.dataset.tim, r.d.skor_a, r.d.skor_b);
                    if (navigator.vibrate) navigator.vibrate(30);
                }).catch(function () {
                    tampilPesan('Koneksi terputus. Skor belum tersimpan, coba lagi.');
                }).finally(function () {
                    sibuk = false; aturTombolSkor(); segarTb();
                });
                return;
            }

            var tb = e.target.closest('[data-tb]');
            if (tb) {
                if (sibuk) return;
                sibuk = true;
                var semuaTb = document.querySelectorAll('[data-tb]');
                semuaTb.forEach(function (b) { b.disabled = true; });
                fetch(urlTb, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ aksi: tb.dataset.aksi })
                }).then(function (res) {
                    return res.json().then(function (d) { return { ok: res.ok, d: d }; });
                }).then(function (r) {
                    if (!r.ok) { tampilPesan(r.d.pesan || 'Gagal menyimpan adu penalti. Coba lagi.'); return; }
                    tbJenis = r.d.tb_jenis; urut = r.d.urut;
                    tambahRiwayat('penalti_' + tb.dataset.aksi, r.d.giliran_sebelum || null, r.d.a, r.d.b);
                    if (navigator.vibrate) navigator.vibrate(30);
                }).catch(function () {
                    tampilPesan('Koneksi terputus. Adu penalti belum tersimpan, coba lagi.');
                }).finally(function () {
                    sibuk = false; semuaTb.forEach(function (b) { b.disabled = false; }); segarTb();
                });
                return;
            }

            if (e.target.closest('#btnSelesai')) {
                var a = document.getElementById('skor-a').textContent, b = document.getElementById('skor-b').textContent;
                Swal.fire({
                    icon: 'question', title: 'Akhiri pertandingan?',
                    html: '<b>' + esc(nama.a) + ' ' + a + ' - ' + b + ' ' + esc(nama.b) + '</b>'
                        + (tbJenis === 'penalti' ? '<br>Adu penalti <b>' + document.getElementById('tb-a').textContent + ' - ' + document.getElementById('tb-b').textContent + '</b>' : '')
                        + '<br>Setelah selesai, skor terkunci dan tidak bisa diubah wasit.',
                    showCancelButton: true, confirmButtonColor: '#059669', cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, selesai', cancelButtonText: 'Cek lagi', reverseButtons: true, focusCancel: true
                }).then(function (r) { if (r.isConfirmed) document.getElementById('formSelesai').submit(); });
                return;
            }
            if (e.target.closest('#btnBatal')) {
                Swal.fire({
                    icon: 'warning', title: 'Batalkan mulai?',
                    text: 'Pertandingan kembali ke status terjadwal. Hanya bisa jika skor masih 0 - 0.',
                    showCancelButton: true, confirmButtonColor: '#dc2626', cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, batalkan', cancelButtonText: 'Kembali', reverseButtons: true, focusCancel: true
                }).then(function (r) { if (r.isConfirmed) document.getElementById('formBatal').submit(); });
            }
        });

        segarTb();
        function esc(t) { var d = document.createElement('div'); d.textContent = t || ''; return d.innerHTML; }
    })();
</script>
@endpush
