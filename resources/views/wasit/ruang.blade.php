@extends('wasit.layout')

@section('judul', 'Ruang Pertandingan')

@section('isi')
    @php
        $live = $m->status === 'live';
        $selesai = $m->status === 'finished';
        $wib = $m->jadwal?->copy()->timezone('Asia/Jakarta');
        $labelSkor = $sumo ? 'Ronde dimenangkan' : 'Gol';
        $tim = ['a' => ($m->timA?->nama_tim ?? 'Menunggu'), 'b' => ($m->timB?->nama_tim ?? 'Menunggu')];
        $namaAksi = ['mulai' => 'Pertandingan dimulai', 'tambah' => '+1', 'kurang' => '-1', 'selesai' => 'Pertandingan selesai', 'batal' => 'Mulai dibatalkan',
                     'jam_mulai' => 'Jam dimulai', 'jam_jeda' => 'Jam dijeda', 'jam_lanjut' => 'Jam dilanjutkan', 'jam_fase' => 'Pindah fase jam', 'jam_ulang' => 'Waktu fase diulang',
                     'tiebreak_mulai' => 'Perpanjangan / penalti dimulai', 'tiebreak_lanjut' => 'Lanjut adu penalti', 'tiebreak_tambah' => '+1 tie-break', 'tiebreak_kurang' => '-1 tie-break', 'tiebreak_batal' => 'Tie-break dibatalkan'];
        $gugur = $m->tahap !== 'grup';
        $namaTb = ['perpanjangan' => 'Perpanjangan waktu', 'penalti' => 'Adu penalti'];
        // skor tahap yang sedang berjalan (perpanjangan atau penalti)
        $tbA = $m->tb_jenis === 'penalti' ? (int) $m->tb_a : (int) $m->ot_a;
        $tbB = $m->tb_jenis === 'penalti' ? (int) $m->tb_b : (int) $m->ot_b;
    @endphp

    <a href="{{ url('wasit') }}" class="mb-4 inline-flex items-center gap-1.5 rounded-full border border-gray-200 bg-white px-3.5 py-1.5 text-sm font-semibold text-gray-600 transition hover:border-amber-400 hover:text-amber-700">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg> Daftar tugas
    </a>

    <div class="mb-4 flex flex-wrap items-center gap-1.5 text-[11px]">
        <span @class(['rounded-full px-2.5 py-1 font-semibold', 'bg-red-50 text-red-700' => $sumo, 'bg-indigo-50 text-indigo-600' => ! $sumo])>{{ $m->kategori }}</span>
        <span class="rounded-full bg-amber-50 px-2.5 py-1 font-semibold text-amber-700">{{ $m->grup ? 'Grup ' . $m->grup->nama . ' · Ronde ' . $m->ronde : $m->labelTahap() }}</span>
        @if ($wib) <span class="rounded-full bg-gray-100 px-2.5 py-1 font-semibold text-gray-600">{{ $wib->locale('id')->translatedFormat('d M, H.i') }} WIB</span> @endif
    </div>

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
                            <button type="button" data-skor data-tim="{{ $k }}" data-aksi="tambah"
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

    {{-- JAM PERTANDINGAN (hanya Robot Soccer): 2 ronde x 3 menit + 1 menit pergantian sisi --}}
    @if (! $sumo && ($live || $m->jam_fase))
        <section id="panelJam" class="mt-4 rounded-3xl border border-gray-200 bg-white p-5 text-center shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-[.2em] text-gray-400">Jam pertandingan &middot; 2 ronde &times; 3 menit + 1 menit pergantian sisi</p>
            <p id="jamFase" class="mt-3 text-sm font-bold uppercase tracking-widest text-amber-700">Belum dimulai</p>
            <p id="jamAngka" class="num mt-1 text-6xl font-bold leading-none text-gray-900 sm:text-7xl">3:00</p>
            <p id="jamHabis" hidden class="mt-3 animate-pulse text-sm font-extrabold uppercase tracking-widest text-red-600">Waktu habis</p>
            <p class="mt-3 text-xs text-gray-500">Waktu tetap berjalan saat ronde berlangsung, termasuk saat retry, kecuali wasit menekan Jeda. Waktu habis hanya memberi tanda: pindah fase dengan tombol di bawah.</p>
            @if ($live)
                <div class="mt-4 flex flex-wrap items-center justify-center gap-2">
                    <button type="button" id="jamMulai" data-jam="mulai" class="rounded-2xl bg-amber-500 px-6 py-3 text-sm font-bold text-white shadow transition active:scale-95 hover:bg-amber-600 disabled:opacity-50">Mulai Ronde 1</button>
                    <button type="button" id="jamJeda" data-jam="jeda" class="rounded-2xl bg-gray-800 px-6 py-3 text-sm font-bold text-white shadow transition active:scale-95 hover:bg-gray-900 disabled:opacity-50" hidden>Jeda</button>
                    <button type="button" id="jamLanjut" data-jam="lanjut" class="rounded-2xl bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow transition active:scale-95 hover:bg-emerald-700 disabled:opacity-50" hidden>Lanjut</button>
                    <button type="button" id="jamFaseBtn" data-jam="fase" class="rounded-2xl border border-amber-400 bg-amber-50 px-5 py-3 text-sm font-bold text-amber-800 transition active:scale-95 hover:bg-amber-100 disabled:opacity-50" hidden>Berikutnya</button>
                    <button type="button" id="jamUlang" data-jam="ulang" class="rounded-xl border border-gray-200 px-4 py-2.5 text-xs font-semibold text-gray-500 transition hover:border-red-300 hover:text-red-600 disabled:opacity-50" hidden>Ulang waktu fase</button>
                </div>
            @endif
        </section>
    @endif

    {{-- PERPANJANGAN & ADU PENALTI (hanya babak gugur, hanya saat live) --}}
    @if ($live && $gugur)
        <section id="panelTb" class="mt-4 overflow-hidden rounded-3xl border border-amber-300 bg-amber-50" @if ((int) $m->skor_a !== (int) $m->skor_b && ! $m->tb_jenis) hidden @endif>
            <div id="tbPilih" @if ($m->tb_jenis) hidden @endif>
                <div class="p-5 text-center">
                    <p class="text-sm font-bold text-amber-900">Skor seri. Babak gugur harus ada pemenang.</p>
                    <p class="mt-1 text-xs text-amber-800/80">Mulai perpanjangan waktu. Bila masih seri, lanjut ke adu penalti. Skornya dicatat terpisah dari skor pertandingan.</p>
                    <div class="mt-4">
                        <button type="button" data-tb data-aksi="mulai" data-jenis="perpanjangan" class="w-full rounded-2xl bg-amber-500 py-3.5 text-base font-bold text-white shadow transition active:scale-95 hover:bg-amber-600 disabled:opacity-50">Mulai perpanjangan waktu</button>
                        <button type="button" data-tb data-aksi="mulai" data-jenis="penalti" class="mt-3 text-xs font-semibold text-amber-800 underline decoration-amber-400 underline-offset-2 hover:text-amber-950 disabled:opacity-50">Lewati, langsung adu penalti</button>
                    </div>
                </div>
            </div>

            <div id="tbAktif" @unless ($m->tb_jenis) hidden @endunless>
                <div class="flex items-center justify-between gap-3 border-b border-amber-200 bg-amber-100/70 px-5 py-3">
                    <p class="text-sm font-bold text-amber-900"><span id="tbJudul">{{ $namaTb[$m->tb_jenis] ?? '' }}</span></p>
                    <button type="button" data-tb data-aksi="batal" class="text-xs font-semibold text-amber-800 underline decoration-amber-400 underline-offset-2 hover:text-red-600 disabled:opacity-50">Batalkan</button>
                </div>
                <div id="tbInfoOt" class="border-b border-amber-200 bg-white/60 px-5 py-2 text-center text-xs font-medium text-amber-900/80" @if ($m->tb_jenis !== 'penalti' || $m->ot_a === null) hidden @endif>
                    Perpanjangan waktu: <b id="otInfoA">{{ (int) $m->ot_a }}</b> - <b id="otInfoB">{{ (int) $m->ot_b }}</b> (seri)
                </div>
                <div class="grid grid-cols-2 divide-x divide-amber-200">
                    @foreach (['a', 'b'] as $k)
                        <div class="flex min-w-0 flex-col items-center px-3 py-5 text-center">
                            <p class="w-full truncate text-xs font-semibold text-amber-900/80 sm:text-sm" title="{{ $tim[$k] }}">{{ $tim[$k] }}</p>
                            <p id="tb-{{ $k }}" class="num mt-1 text-6xl font-bold leading-none text-gray-900">{{ $k === 'a' ? $tbA : $tbB }}</p>
                            <div class="mt-4 flex w-full max-w-[200px] flex-col gap-2">
                                <button type="button" data-tb data-aksi="tambah" data-tim="{{ $k }}" class="rounded-xl bg-amber-500 py-3 text-base font-bold text-white shadow transition active:scale-95 hover:bg-amber-600 disabled:opacity-50">+1</button>
                                <button type="button" data-tb data-aksi="kurang" data-tim="{{ $k }}" class="rounded-lg border border-amber-300 bg-white py-2 text-xs font-semibold text-amber-800/80 transition active:scale-95 hover:border-red-400 hover:text-red-600 disabled:opacity-50">&minus;1 koreksi</button>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div id="tbLanjut" class="border-t border-amber-200 bg-amber-100/60 px-5 py-4 text-center" hidden>
                    <p class="text-xs font-semibold text-amber-900">Perpanjangan masih seri.</p>
                    <button type="button" data-tb data-aksi="lanjut" class="mt-2 w-full rounded-xl bg-amber-600 py-3 text-sm font-bold text-white shadow transition active:scale-95 hover:bg-amber-700 disabled:opacity-50">Lanjut adu penalti</button>
                </div>
                <p id="tbCatatan" class="border-t border-amber-200 bg-amber-100/50 px-5 py-2.5 text-center text-xs text-amber-900/80"></p>
            </div>
        </section>
    @endif

    <p id="pesanSkor" role="alert" class="mt-3 hidden rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700"></p>

    {{-- TOMBOL STATUS --}}
    <div class="mt-5 space-y-3">
        @if ($m->status === 'scheduled')
            <form action="{{ url('wasit/pertandingan/' . $m->id . '/mulai') }}" method="POST">
                @csrf
                <button type="submit" class="w-full rounded-2xl bg-amber-500 py-4 text-base font-bold text-white shadow transition hover:bg-amber-600">&#9654; Mulai pertandingan</button>
            </form>
        @elseif ($live)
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
        var otA = @json($m->ot_a === null ? null : (int) $m->ot_a), otB = @json($m->ot_b === null ? null : (int) $m->ot_b);
        var NAMA_TB = { perpanjangan: 'Perpanjangan waktu', penalti: 'Adu penalti' };
        var NAMA_AKSI_TB = { tiebreak_mulai: 'Perpanjangan / penalti dimulai', tiebreak_lanjut: 'Lanjut adu penalti', tiebreak_batal: 'Tie-break dibatalkan', tiebreak_tambah: '+1 tie-break', tiebreak_kurang: '-1 tie-break' };
        var pesan = document.getElementById('pesanSkor');

        function tampilPesan(teks) {
            pesan.textContent = teks; pesan.classList.remove('hidden');
            clearTimeout(tampilPesan.t); tampilPesan.t = setTimeout(function () { pesan.classList.add('hidden'); }, 4000);
        }

        // ---------- Jam pertandingan Robot Soccer ----------
        var urlJam = "{{ url('wasit/pertandingan/' . $m->id . '/jam') }}";
        var jam = @json($m->jamData());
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
        var TOMBOL_FASE = { ronde1: 'Akhiri ronde 1 \u2192 pergantian sisi', sisi: 'Selesai \u2192 siapkan ronde 2', ronde2: 'Akhiri waktu pertandingan' };
        function segarJam() {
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
            var fb = document.getElementById('jamFaseBtn'); if (fb && jam) fb.textContent = TOMBOL_FASE[fase] || 'Berikutnya';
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
        // Tampilan panel tie-break mengikuti skor: muncul saat seri, atau selama tie-break berjalan
        function segarTb() {
            var panel = document.getElementById('panelTb'); if (!panel) return;
            var seri = document.getElementById('skor-a').textContent === document.getElementById('skor-b').textContent;
            panel.hidden = !seri && !tbJenis;
            document.getElementById('tbPilih').hidden = !!tbJenis;
            document.getElementById('tbAktif').hidden = !tbJenis;
            document.getElementById('tbJudul').textContent = NAMA_TB[tbJenis] || '';
            var sama = document.getElementById('tb-a').textContent === document.getElementById('tb-b').textContent;
            document.getElementById('tbLanjut').hidden = !(tbJenis === 'perpanjangan' && sama);
            var info = document.getElementById('tbInfoOt');
            info.hidden = !(tbJenis === 'penalti' && otA !== null);
            if (otA !== null) { document.getElementById('otInfoA').textContent = otA; document.getElementById('otInfoB').textContent = otB; }
            // skor kecil di papan skor utama
            ['a', 'b'].forEach(function (k) {
                var e = document.getElementById('tbkecil-' + k); if (!e) return;
                var pen = tbJenis === 'penalti';
                if (pen) e.textContent = 'Pen ' + document.getElementById('tb-' + k).textContent;
                e.hidden = !pen;
            });
            document.getElementById('tbCatatan').textContent = tbJenis === 'penalti'
                ? 'Tombol Selesai aktif bila skor adu penalti sudah berbeda.'
                : 'Bila skor perpanjangan berbeda, pemenang sudah ditentukan. Bila sama, lanjut adu penalti.';
            // selama tie-break, skor pertandingan dikunci
            document.querySelectorAll('[data-skor]').forEach(function (b) { b.disabled = !!tbJenis; });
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
                    sibuk = false; semua.forEach(function (b) { b.disabled = false; }); segarTb();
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
                    body: JSON.stringify({ aksi: tb.dataset.aksi, jenis: tb.dataset.jenis || null, tim: tb.dataset.tim || null })
                }).then(function (res) {
                    return res.json().then(function (d) { return { ok: res.ok, d: d }; });
                }).then(function (r) {
                    if (!r.ok) { tampilPesan(r.d.pesan || 'Gagal menyimpan tie-break. Coba lagi.'); return; }
                    tbJenis = r.d.tb_jenis; otA = r.d.ot_a; otB = r.d.ot_b;
                    document.getElementById('tb-a').textContent = r.d.a;
                    document.getElementById('tb-b').textContent = r.d.b;
                    tambahRiwayat('tiebreak_' + tb.dataset.aksi, tb.dataset.tim, r.d.a, r.d.b);
                    if (navigator.vibrate) navigator.vibrate(30);
                }).catch(function () {
                    tampilPesan('Koneksi terputus. Tie-break belum tersimpan, coba lagi.');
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
                        + (otA !== null ? '<br>Perpanjangan <b>' + (tbJenis === 'penalti' ? otA + ' - ' + otB : document.getElementById('tb-a').textContent + ' - ' + document.getElementById('tb-b').textContent) + '</b>' : '')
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
