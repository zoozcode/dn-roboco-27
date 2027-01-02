@extends('Template.template')

@section('content')
    <style>
        .tab-kat { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 12px; font-size: 14px; font-weight: 600; border: 1px solid #e5e7eb; background: #fff; color: #4b5563; transition: .15s; }
        .tab-kat:hover { border-color: #f59e0b; color: #b45309; }
        .tab-kat.aktif { background: #f59e0b; border-color: #f59e0b; color: #fff; box-shadow: 0 4px 12px rgba(245,158,11,.3); }
        .tbl-klas { width: 100%; border-collapse: collapse; font-size: 14px; }
        .tbl-klas th { padding: 10px 8px; background: #f3f4f6; color: #6b7280; font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; text-align: center; border-bottom: 1px solid #d1d5db; }
        .tbl-klas td { padding: 11px 8px; text-align: center; border-bottom: 1px solid #f3f4f6; color: #4b5563; font-variant-numeric: tabular-nums; }
        .tbl-klas th:nth-child(2), .tbl-klas td:nth-child(2) { text-align: left; }
        .tbl-klas tr.lolos td { background: #fffbeb; }
        .tbl-klas tr.lolos td:first-child { box-shadow: inset 4px 0 0 #f59e0b; }
        .tbl-klas td.poin { font-weight: 800; color: #111827; }
        .no-urut { display: inline-flex; width: 26px; height: 26px; align-items: center; justify-content: center; border-radius: 999px; font-size: 12px; font-weight: 700; background: #f3f4f6; color: #6b7280; }
        tr.lolos .no-urut { background: #f59e0b; color: #fff; }
        .cat { margin-left: 6px; padding: 1px 8px; border-radius: 999px; font-size: 10px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; }
        .cat.h2h { background: #e0e7ff; color: #4338ca; } .cat.undian { background: #fce7f3; color: #be185d; }
        .swal2-container { z-index: 99999; }
        @media (max-width: 520px) { .kolom-opsional { display: none; } }
    </style>

    @php $sumo = $kategori === 'Robot Sumo'; @endphp

    <div class="min-h-screen bg-gray-50 py-2 sm:p-6 lg:p-8">

        <div class="mb-6 flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-600">Klasemen</h1>
                <p class="mt-1 text-sm text-gray-400">Dihitung otomatis dari pertandingan yang sudah selesai. Tiap grup meloloskan {{ $lolosPerGrup }} tim terbaik.</p>
            </div>
            <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-600">
                <input type="checkbox" id="autoRefresh" class="h-4 w-4 accent-amber-500"> Perbarui otomatis (15 detik)
            </label>
        </div>

        <div class="mb-6 flex flex-wrap gap-2">
            @foreach ($daftarKategori as $k)
                <a href="{{ url('klasemen?kategori=' . urlencode($k)) }}" @class(['tab-kat', 'aktif' => $k === $kategori])>{{ $k }}</a>
            @endforeach
        </div>

        {{-- Aturan peringkat & seri --}}
        <div class="mb-6 grid gap-4 lg:grid-cols-2">
            <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
                <h2 class="text-sm font-bold text-gray-700">Aturan peringkat babak grup</h2>
                <p class="mt-1 text-xs text-gray-400">Dipakai berurutan, pindah ke aturan berikutnya hanya bila masih sama.</p>
                <ol class="mt-3 list-decimal space-y-1.5 pl-5 text-sm text-gray-600">
                    @foreach ($aturan as $a) <li>{{ $a }}</li> @endforeach
                </ol>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
                <h2 class="text-sm font-bold text-gray-700">Seri</h2>
                <ul class="mt-3 list-disc space-y-1.5 pl-5 text-sm text-gray-600">
                    @if ($sumo)
                        <li><b>Babak grup:</b> selesai saat salah satu tim menang {{ \App\Http\Controllers\WasitController::SUMO_MENANG }} ronde (skor akhir 2-0 atau 2-1). Tidak ada seri. Bila peringkat masih sama persis dan memengaruhi kelolosan: laga penentu Best of Three.</li>
                        <li><b>Babak gugur:</b> tidak ada seri. BO3: menang {{ \App\Http\Controllers\WasitController::SUMO_MENANG }} ronde. <b>Final BO5</b>: menang {{ \App\Http\Controllers\WasitController::SUMO_MENANG_FINAL }} ronde.</li>
                    @else
                        <li><b>Babak grup:</b> seri diperbolehkan tanpa adu penalti (menang 3 poin, seri 1 poin, kalah 0). Bila peringkat masih sama persis dan memengaruhi kelolosan: laga penentu 1 ronde (2 menit), gol terbanyak menang, bila masih seri adu penalti.</li>
                        <li><b>Babak gugur:</b> tidak boleh seri. Skor seri setelah 2 ronde langsung <b>adu penalti</b> (tanpa perpanjangan waktu): 3 tendangan per tim bergantian, bila masih sama <b>sudden death</b> satu tendangan per tim tiap putaran.</li>
                        <li>Skor adu penalti hanya menentukan pemenang dan tidak dihitung di klasemen.</li>
                    @endif
                    <li>Hasil laga penentu hanya menentukan peringkat, tidak menambah poin atau skor klasemen.</li>
                </ul>
            </div>
        </div>

        @if ($data->isEmpty())
            <div class="rounded-2xl border border-gray-200 bg-white px-6 py-14 text-center text-gray-500 shadow-sm">
                Belum ada grup {{ $kategori }}. Buat dulu di halaman <a href="{{ url('grup?kategori=' . urlencode($kategori)) }}" class="font-semibold text-amber-600 underline">Grup &amp; Jadwal</a>.
            </div>
        @else
            {{-- Progres keseluruhan --}}
            <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
                    <span class="font-semibold text-gray-700">Progres babak grup</span>
                    <span class="text-gray-500">{{ $totalSelesai }} dari {{ $totalLaga }} pertandingan selesai</span>
                </div>
                <div class="mt-3 h-2.5 w-full overflow-hidden rounded-full bg-gray-100">
                    <div class="h-full rounded-full bg-amber-500 transition-all" style="width: {{ $totalLaga ? round($totalSelesai / $totalLaga * 100) : 0 }}%"></div>
                </div>
                @if ($semuaTuntas)
                    <p class="mt-3 text-sm font-semibold text-emerald-700">Semua pertandingan grup selesai. Tim di bawah ini lolos ke babak gugur.</p>
                @endif
            </div>

            <div class="grid gap-5 xl:grid-cols-2">
                @foreach ($data as $d)
                    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                        <header class="flex items-center justify-between gap-3 border-b border-amber-200 bg-amber-50 px-4 py-3">
                            <h2 class="font-bold tracking-wide text-amber-800">GRUP {{ $d['grup']->nama }}</h2>
                            <span @class(['rounded-full px-3 py-1 text-xs font-semibold', 'bg-emerald-100 text-emerald-700' => $d['tuntas'], 'bg-white text-gray-500' => ! $d['tuntas']])>
                                {{ $d['tuntas'] ? 'Selesai' : $d['selesai'] . '/' . $d['total'] . ' laga' }}
                            </span>
                        </header>

                        @if ($d['perluPenentu'])
                            @php
                                $daftarWasit = \App\Models\Wasit::orderBy('nama')->get();
                                $lagaPenentu = \App\Models\Pertandingan::whereIn('id', collect($d['penentu'])->pluck('laga')->filter())->where('status', 'scheduled')->get();
                                $kurang = $lagaPenentu->contains(fn ($x) => ! $x->jadwal || ! $x->wasit_id);
                            @endphp
                            <div class="m-4 rounded-xl border border-amber-300 bg-amber-50 p-4">
                                <p class="text-sm font-bold text-amber-900">Perlu laga penentu{{ $sumo ? ' (Best of Three)' : ' (1 ronde 2 menit)' }}</p>
                                <p class="mt-1 text-sm text-amber-800">Poin, selisih, {{ $sumo ? 'ronde' : 'gol' }}, dan head-to-head masih sama. @if ($sumo) Laga penentu dimainkan Best of Three. @else Laga penentu 1 ronde (2 menit), gol terbanyak menang, bila seri adu penalti. @endif Hasilnya hanya menentukan peringkat, tidak menambah poin atau skor klasemen.</p>
                                <ul class="mt-2 space-y-1 text-sm text-amber-900">
                                    @foreach ($d['penentu'] as $p)
                                        <li>
                                            <b>{{ $p['a']['nama'] }}</b> vs <b>{{ $p['b']['nama'] }}</b>
                                            <span class="text-xs text-amber-700">
                                                @if (! $p['laga']) belum dibuat @elseif ($p['selesai']) selesai @else menunggu dimainkan @endif
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                                @if ($gugurAda)
                                    <p class="mt-2 text-xs text-amber-700">Babak gugur sudah dibuat, laga penentu dikunci.</p>
                                @elseif (collect($d['penentu'])->contains(fn ($p) => ! $p['laga']))
                                    @php
                                        $t = now('Asia/Jakarta')->addMinutes(10)->second(0);
                                        $t->addMinutes((5 - $t->minute % 5) % 5);
                                    @endphp
                                    <form action="{{ url('klasemen/penentu') }}" method="POST" class="mt-3">
                                        @csrf
                                        <input type="hidden" name="kategori" value="{{ $kategori }}">
                                        <input type="hidden" name="grup_id" value="{{ $d['grup']->id }}">
                                        <div class="grid gap-3 sm:grid-cols-3">
                                            <label class="text-xs font-semibold text-amber-900">Mulai pukul (WIB)
                                                <input type="datetime-local" name="mulai" value="{{ $t->format('Y-m-d\TH:i') }}" class="mt-1 w-full rounded-lg border border-amber-300 bg-white px-3 py-2 text-sm">
                                            </label>
                                            <label class="text-xs font-semibold text-amber-900">Selang antar laga (menit)
                                                <input type="number" name="selang" min="1" max="180" value="{{ $sumo ? 15 : 8 }}" class="mt-1 w-full rounded-lg border border-amber-300 bg-white px-3 py-2 text-sm">
                                            </label>
                                            <label class="text-xs font-semibold text-amber-900">{{ $sumo ? 'Arena' : 'Arena / meja' }} (opsional)
                                                <input type="text" name="arena" maxlength="30" placeholder="mis. Arena 1" class="mt-1 w-full rounded-lg border border-amber-300 bg-white px-3 py-2 text-sm">
                                            </label>
                                            <label class="text-xs font-semibold text-amber-900 sm:col-span-3">Wasit
                                                <select name="wasit_id" class="mt-1 w-full rounded-lg border border-amber-300 bg-white px-3 py-2 text-sm">
                                                    <option value="">Otomatis (wasit laga grup terakhir)</option>
                                                    @foreach ($daftarWasit as $w) <option value="{{ $w->id }}">{{ $w->nama }}</option> @endforeach
                                                </select>
                                            </label>
                                        </div>
                                        <button type="submit" class="mt-3 rounded-xl bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">Buat laga penentu</button>
                                        <p class="mt-2 text-xs text-amber-700">Alur: buat laga &rarr; wasit memainkan (sama seperti laga biasa) &rarr; hasilnya otomatis menentukan peringkat. Wasit mengikuti laga grup terakhir; bisa diganti di halaman Penugasan.</p>
                                    </form>
                                @else
                                    @if ($kurang && ! $gugurAda)
                                        <div class="mt-3 rounded-lg border border-red-200 bg-red-50 p-3">
                                            <p class="text-sm font-bold text-red-700">Ada laga penentu tanpa jadwal atau wasit, jadi belum bisa dimainkan.</p>
                                            <form action="{{ url('klasemen/penentu/lengkapi') }}" method="POST" class="mt-2">
                                                @csrf
                                                <input type="hidden" name="kategori" value="{{ $kategori }}">
                                                <input type="hidden" name="grup_id" value="{{ $d['grup']->id }}">
                                                <div class="grid gap-3 sm:grid-cols-3">
                                                    <label class="text-xs font-semibold text-red-800">Mulai pukul (WIB)
                                                        <input type="datetime-local" name="mulai" value="{{ now('Asia/Jakarta')->format('Y-m-d\TH:i') }}" class="mt-1 w-full rounded-lg border border-red-200 bg-white px-3 py-2 text-sm">
                                                    </label>
                                                    <label class="text-xs font-semibold text-red-800">Selang (menit)
                                                        <input type="number" name="selang" min="1" max="180" value="{{ $sumo ? 15 : 8 }}" class="mt-1 w-full rounded-lg border border-red-200 bg-white px-3 py-2 text-sm">
                                                    </label>
                                                    <label class="text-xs font-semibold text-red-800">Arena (opsional)
                                                        <input type="text" name="arena" maxlength="30" class="mt-1 w-full rounded-lg border border-red-200 bg-white px-3 py-2 text-sm">
                                                    </label>
                                                    <label class="text-xs font-semibold text-red-800 sm:col-span-3">Wasit
                                                        <select name="wasit_id" class="mt-1 w-full rounded-lg border border-red-200 bg-white px-3 py-2 text-sm">
                                                            <option value="">Otomatis</option>
                                                            @foreach ($daftarWasit as $w) <option value="{{ $w->id }}">{{ $w->nama }}</option> @endforeach
                                                        </select>
                                                    </label>
                                                </div>
                                                <button type="submit" class="mt-3 rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">Lengkapi jadwal &amp; wasit</button>
                                            </form>
                                        </div>
                                    @else
                                        <p class="mt-2 text-xs text-amber-700">Laga penentu sudah dibuat dan dijadwalkan. Wasit memainkannya seperti laga biasa; peringkat terisi otomatis setelah selesai.</p>
                                    @endif
                                @endif
                            </div>
                        @endif

                        @if ($d['perluUndian'])
                            <div class="m-4 rounded-xl border border-amber-300 bg-amber-50 p-4">
                                <p class="text-sm font-bold text-amber-900">Perlu undian</p>
                                @foreach ($d['seriUndian'] as $kel)
                                    <p class="mt-1 text-sm text-amber-800">Masih sama persis (poin, selisih, skor masuk, dan head-to-head): <b>{{ collect($kel)->pluck('nama')->implode(', ') }}</b>.</p>
                                @endforeach
                                @if ($gugurAda)
                                    <p class="mt-2 text-xs text-amber-700">Babak gugur sudah dibuat, undian dikunci.</p>
                                @else
                                    <form action="{{ url('klasemen/undi') }}" method="POST" class="mt-3">
                                        @csrf
                                        <input type="hidden" name="kategori" value="{{ $kategori }}">
                                        <input type="hidden" name="grup_id" value="{{ $d['grup']->id }}">
                                        <button type="submit" class="rounded-xl bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600"
                                            data-konfirmasi="Tim yang masih sama persis diundi secara acak. Hasilnya dicatat dan menentukan peringkat." data-judul="Undi sekarang?" data-ya="Ya, undi">Undi sekarang</button>
                                    </form>
                                @endif
                            </div>
                        @elseif ($d['sudahUndi'])
                            <div class="m-4 flex flex-wrap items-center justify-between gap-2 rounded-xl border border-pink-200 bg-pink-50 px-4 py-3">
                                <p class="text-sm text-pink-800">Sebagian peringkat ditentukan lewat <b>undian</b>.</p>
                                @unless ($gugurAda)
                                    <form action="{{ url('klasemen/undi') }}" method="POST">
                                        @csrf @method('DELETE')
                                        <input type="hidden" name="kategori" value="{{ $kategori }}">
                                        <input type="hidden" name="grup_id" value="{{ $d['grup']->id }}">
                                        <button type="submit" class="text-xs font-semibold text-pink-700 underline" data-konfirmasi="Hasil undian grup ini dihapus, lalu bisa diundi ulang." data-judul="Hapus hasil undian?" data-ya="Ya, hapus" data-warna="#dc2626" data-icon="warning">Hapus hasil undian</button>
                                    </form>
                                @endunless
                            </div>
                        @endif

                        <div class="overflow-x-auto">
                            <table class="tbl-klas">
                                <thead>
                                    <tr>
                                        <th style="width:48px">#</th>
                                        <th>Tim</th>
                                        <th title="Main">M</th>
                                        <th title="Menang">Mn</th>
                                        <th title="Seri" class="kolom-opsional">S</th>
                                        <th title="Kalah">K</th>
                                        <th title="{{ $sumo ? 'Ronde dimenangkan' : 'Gol masuk' }}" class="kolom-opsional">{{ $sumo ? 'RM' : 'GM' }}</th>
                                        <th title="{{ $sumo ? 'Ronde kalah' : 'Gol kemasukan' }}" class="kolom-opsional">{{ $sumo ? 'RK' : 'GK' }}</th>
                                        <th title="Selisih">{{ $sumo ? 'SR' : 'SG' }}</th>
                                        <th title="Poin">Poin</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($d['baris'] as $b)
                                        <tr @class(['lolos' => $b['lolos']])>
                                            <td><span class="no-urut">{{ $b['peringkat'] }}</span></td>
                                            <td class="font-semibold text-gray-800">
                                                {{ $b['nama'] }}
                                                @if ($b['catatan'] === 'Head-to-head') <span class="cat h2h" title="Dipisahkan oleh hasil pertemuan langsung">H2H</span> @endif
                                                @if ($b['catatan'] === 'Laga penentu') <span class="cat h2h" title="Dipisahkan oleh laga penentu Best of Three">PENENTU</span> @endif
                                                @if ($b['catatan'] === 'Tercepat') <span class="cat h2h" title="Dipisahkan oleh kecepatan memenangkan laga penentu">TERCEPAT</span> @endif
                                                @if ($b['catatan'] === 'Undian') <span class="cat undian" title="Dipisahkan oleh undian panitia">Undian</span> @endif
                                                @if ($b['lolos'] && $d['tuntas'] && ! $b['perlu_undian'])
                                                    <span class="ml-1 rounded-full bg-amber-500 px-2 py-0.5 text-[10px] font-bold uppercase text-white">Lolos</span>
                                                @endif
                                            </td>
                                            <td>{{ $b['main'] }}</td>
                                            <td>{{ $b['menang'] }}</td>
                                            <td class="kolom-opsional">{{ $b['seri'] }}</td>
                                            <td>{{ $b['kalah'] }}</td>
                                            <td class="kolom-opsional">{{ $b['gm'] }}</td>
                                            <td class="kolom-opsional">{{ $b['gk'] }}</td>
                                            <td>{{ $b['selisih'] > 0 ? '+' . $b['selisih'] : $b['selisih'] }}</td>
                                            <td class="poin">{{ $b['poin'] }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="10" class="py-8 text-gray-400">Belum ada tim di grup ini.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </section>
                @endforeach
            </div>

            <p class="mt-5 text-xs leading-relaxed text-gray-400">
                Keterangan: M = main, Mn = menang, S = seri, K = kalah, {{ $sumo ? 'RM/RK = ronde menang/kalah, SR = selisih ronde' : 'GM/GK = gol masuk/kemasukan, SG = selisih gol' }}.
                {{ $sumo ? 'Menang = 1 poin, kalah = 0 (menang 2-0 atau 2-1 sama-sama 1 poin; tidak ada seri).' : 'Menang = 3 poin, seri = 1, kalah = 0.' }} Urutan peringkat lengkap ada di kartu Aturan di atas. H2H = dipisahkan hasil pertemuan langsung.
                Baris berlatar kuning adalah zona lolos ({{ $lolosPerGrup }} teratas).
            </p>
        @endif
    </div>

    <script>
        (function () {
            var cek = document.getElementById('autoRefresh'), timer = null;
            try { cek.checked = localStorage.getItem('klasemenAuto') === '1'; } catch (e) {}
            function atur() {
                clearInterval(timer);
                try { localStorage.setItem('klasemenAuto', cek.checked ? '1' : '0'); } catch (e) {}
                if (cek.checked) timer = setInterval(function () { location.reload(); }, 15000);
            }
            cek.addEventListener('change', atur); atur();
        })();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
    <script>
        (function () {
            var lolos = false;
            document.addEventListener('click', function (e) {
                var b = e.target.closest('[data-konfirmasi]');
                if (!b) return;
                if (lolos) { lolos = false; return; }
                e.preventDefault();
                Swal.fire({
                    icon: b.dataset.icon || 'question', title: b.dataset.judul || 'Yakin?', text: b.dataset.konfirmasi,
                    showCancelButton: true, confirmButtonColor: b.dataset.warna || '#f59e0b', cancelButtonColor: '#6b7280',
                    confirmButtonText: b.dataset.ya || 'Ya', cancelButtonText: 'Batal', reverseButtons: true
                }).then(function (r) { if (r.isConfirmed && b.form) { lolos = true; b.form.requestSubmit(b); } });
            });
        })();
    </script>
@endsection
