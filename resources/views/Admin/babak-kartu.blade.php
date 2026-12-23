@extends('Template.template')

@section('content')
    <style>
        .tab-kat { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 12px; font-size: 14px; font-weight: 600;
                   border: 1px solid #e5e7eb; background: #fff; color: #4b5563; transition: .15s; }
        .tab-kat:hover { border-color: #f59e0b; color: #b45309; }
        .tab-kat.aktif { background: #f59e0b; border-color: #f59e0b; color: #fff; box-shadow: 0 4px 12px rgba(245,158,11,.3); }

        .langkah { display: flex; gap: 12px; align-items: flex-start; padding: 14px 16px; border-radius: 14px; border: 1px solid #e5e7eb; background: #fff; }
        .langkah .no { flex: none; width: 34px; height: 34px; border-radius: 999px; display: flex; align-items: center; justify-content: center;
                       font-weight: 700; font-size: 14px; background: #f3f4f6; color: #9ca3af; }
        .langkah.sekarang { border-color: #f59e0b; box-shadow: 0 0 0 3px #fef3c7; }
        .langkah.sekarang .no { background: #f59e0b; color: #fff; }
        .langkah.selesai .no { background: #059669; color: #fff; }
        .langkah h3 { margin: 0; font-size: 14px; font-weight: 700; color: #374151; }
        .langkah p { margin: 2px 0 0; font-size: 12px; color: #6b7280; }

        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 10px 18px; border-radius: 12px; font-size: 14px;
               font-weight: 600; border: 1px solid transparent; cursor: pointer; transition: .15s; text-decoration: none; }
        .btn-amber { background: #f59e0b; color: #fff; } .btn-amber:hover { background: #d97706; }
        .btn-line { background: #fff; color: #374151; border-color: #d1d5db; } .btn-line:hover { border-color: #f59e0b; color: #b45309; background: #fffbeb; }
        .btn-merah { background: #fff; color: #dc2626; border-color: #fca5a5; } .btn-merah:hover { background: #dc2626; color: #fff; border-color: #dc2626; }
        .btn[disabled] { opacity: .45; cursor: not-allowed; pointer-events: none; }

        .kotak { border: 1px solid #e5e7eb; border-radius: 16px; background: #fff; box-shadow: 0 1px 2px rgba(0,0,0,.04); }
        .kotak > header { padding: 14px 18px; border-bottom: 1px solid #f3f4f6; }
        .kotak > header h2 { margin: 0; font-size: 15px; font-weight: 700; color: #374151; }
        .kotak > header p { margin: 2px 0 0; font-size: 12px; color: #9ca3af; }

        .bar { height: 8px; border-radius: 999px; background: #f3f4f6; overflow: hidden; }
        .bar > i { display: block; height: 100%; background: linear-gradient(90deg, #f59e0b, #fbbf24); border-radius: 999px; }

        .lolos-tabel { border-collapse: collapse; width: 100%; font-size: 14px; }
        .lolos-tabel th, .lolos-tabel td { border: 1px solid #e5e7eb; padding: 10px 14px; text-align: left; }
        .lolos-tabel thead th { background: #f9fafb; color: #6b7280; font-size: 12px; text-transform: uppercase; letter-spacing: .05em; }
        .lencana { display: inline-flex; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; }
        .lencana.satu { background: #fef3c7; color: #92400e; } .lencana.dua { background: #f3f4f6; color: #4b5563; }

        .pair { min-width: 0; display: flex; align-items: center; gap: 10px; padding: 12px 14px; border: 1px solid #e5e7eb; border-radius: 12px; background: #fff; font-size: 14px; }
        .pair .kode { flex: none; font-size: 11px; font-weight: 700; color: #b45309; background: #fffbeb; border-radius: 8px; padding: 4px 8px; }
        .pair .vs { color: #9ca3af; font-size: 12px; }
        .pair small { color: #9ca3af; }

        /* Bagan */
        .bagan { display: flex; gap: 26px; overflow-x: auto; padding: 4px 4px 18px; align-items: stretch; }
        .ronde { flex: none; width: 268px; display: flex; flex-direction: column; }
        .ronde h3 { margin: 0 0 12px; font-size: 12px; letter-spacing: .14em; text-transform: uppercase; font-weight: 700; color: #92400e; }
        .ronde .daftar { display: flex; flex-direction: column; justify-content: space-around; gap: 14px; flex: 1; }
        .ronde .tambahan { margin-top: 22px; }
        .laga { position: relative; background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,.05); }
        .laga.live { border-color: #fca5a5; box-shadow: 0 0 0 3px #fee2e2; }
        .laga .tim { display: flex; justify-content: space-between; align-items: center; gap: 8px; padding: 10px 12px; font-size: 13px; color: #374151; }
        .laga .tim + .tim { border-top: 1px solid #f3f4f6; }
        .laga .tim .nama { min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .laga .tim .nama.kosong { color: #9ca3af; font-style: italic; font-size: 12px; }
        .laga .tim .skor { flex: none; min-width: 22px; text-align: right; font-size: 15px; }
        .laga .tim.menang { background: #fffbeb; color: #92400e; font-weight: 700; }
        .laga .tim.kalah { color: #9ca3af; }
        .laga footer { display: flex; justify-content: space-between; gap: 8px; padding: 7px 12px; background: #f9fafb; border-top: 1px solid #f3f4f6; font-size: 11px; color: #6b7280; }
        .laga .st { font-weight: 700; } .laga .st-live { color: #dc2626; } .laga .st-selesai { color: #059669; }
        .laga .wasit { padding: 5px 12px 8px; background: #f9fafb; font-size: 11px; color: #6b7280; }
        .laga .wasit.belum { color: #d97706; }

        .juara { display: grid; gap: 12px; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); }
        .juara > div { border-radius: 16px; padding: 16px 18px; color: #fff; }
        .juara .j1 { background: linear-gradient(135deg, #f59e0b, #ea580c); }
        .juara .j2 { background: linear-gradient(135deg, #6b7280, #4b5563); }
        .juara .j3 { background: linear-gradient(135deg, #b45309, #92400e); }
        .juara small { display: block; font-size: 11px; letter-spacing: .16em; text-transform: uppercase; opacity: .85; }
        .juara strong { display: block; margin-top: 4px; font-size: 18px; word-break: break-word; }

        .swal2-container { z-index: 99999; }
    </style>

    @php
        $namaTim = fn ($g) => $g ? $g['nama'] : '-';
    @endphp

    <div class="min-h-screen bg-gray-50 py-2 sm:p-6 lg:p-8">

        @if (session('success'))
            <div id="notif" role="status" class="mb-4 flex items-start justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="document.getElementById('notif').remove()" aria-label="Tutup" class="text-emerald-700/70 hover:text-emerald-900">&times;</button>
            </div>
        @endif
        @if (session('error') || $errors->any())
            <div role="alert" class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                @if (session('error')) <p class="font-medium">{{ session('error') }}</p> @endif
                @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
            </div>
        @endif

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-600">Babak Gugur</h1>
            <p class="mt-1 text-sm text-gray-400">Dua tim terbaik tiap grup melaju: perempat final, semi final, sampai final. Pemenang naik otomatis setiap wasit menyelesaikan pertandingan.</p>
        </div>

        <div class="mb-6 flex flex-wrap gap-2">
            @foreach ($daftarKategori as $k)
                <a href="{{ url('babak-gugur?kategori=' . urlencode($k)) }}" @class(['tab-kat', 'aktif' => $k === $kategori])>{{ $k }}</a>
            @endforeach
        </div>

        {{-- Alur --}}
        <div class="mb-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                1 => ['Tuntaskan babak grup', 'Semua pertandingan grup selesai'],
                2 => ['Periksa pasangan', 'Juara dan runner-up tiap grup'],
                3 => ['Generate bagan', 'Kerangka sampai final dibuat'],
                4 => ['Bertanding sampai final', 'Wasit menyelesaikan, pemenang naik'],
            ] as $no => [$judul, $ket])
                @php $nomorAktif = min($langkah, 4); @endphp
                <div @class(['langkah', 'sekarang' => $nomorAktif === $no && $langkah < 5, 'selesai' => $langkah > $no || ($no === 4 && $langkah === 5)])>
                    <span class="no">{!! ($langkah > $no || ($no === 4 && $langkah === 5)) ? '&#10003;' : $no !!}</span>
                    <div><h3>{{ $judul }}</h3><p>{{ $ket }}</p></div>
                </div>
            @endforeach
        </div>

        @if (! $ada)
            {{-- ================= SEBELUM GENERATE ================= --}}
            <div class="kotak mb-6">
                <header>
                    <h2>Babak grup {{ $kategori }}</h2>
                    <p>{{ $q['sisa'] > 0 ? $q['sisa'] . ' pertandingan belum selesai' : 'Semua pertandingan grup sudah selesai' }}</p>
                </header>
                <div class="p-5">
                    @php
                        $totalGrup = collect($q['grups'])->sum('total');
                        $selesaiGrup = collect($q['grups'])->sum('selesai');
                        $persen = $totalGrup ? round($selesaiGrup / $totalGrup * 100) : 0;
                    @endphp
                    <div class="mb-1 flex items-center justify-between text-sm text-gray-500">
                        <span>Progres babak grup</span><span class="font-semibold text-gray-700">{{ $selesaiGrup }} / {{ $totalGrup }}</span>
                    </div>
                    <div class="bar"><i style="width: {{ $persen }}%"></i></div>

                    @if ($q['masalah'])
                        <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                            {{ $q['masalah'] }}
                            <div class="mt-2 flex flex-wrap gap-2">
                                <a href="{{ url('grup?kategori=' . urlencode($kategori)) }}" class="btn btn-line !py-2">Halaman Grup &amp; Jadwal</a>
                                <a href="{{ url('klasemen?kategori=' . urlencode($kategori)) }}" class="btn btn-line !py-2">Klasemen</a>
                                <a href="{{ url('penugasan?kategori=' . urlencode($kategori)) }}" class="btn btn-line !py-2">Penugasan wasit</a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            @if (! $q['masalah'])
                <div class="kotak mb-6">
                    <header><h2>Tim yang lolos</h2><p>Juara dan runner-up dari klasemen akhir tiap grup</p></header>
                    <div class="overflow-x-auto p-5">
                        <table class="lolos-tabel">
                            <thead><tr><th>Grup</th><th>Juara grup (1)</th><th>Runner-up (2)</th><th>Keterangan</th></tr></thead>
                            <tbody>
                                @foreach ($q['grups'] as $g)
                                    <tr>
                                        <td class="font-semibold text-gray-700">Grup {{ $g['nama'] }}</td>
                                        <td><span class="lencana satu">1</span> {{ $g['juara']['nama'] }} <small class="text-gray-400">· {{ $g['juara']['poin'] }} poin</small></td>
                                        <td><span class="lencana dua">2</span> {{ $g['runner']['nama'] }} <small class="text-gray-400">· {{ $g['runner']['poin'] }} poin</small></td>
                                        <td class="text-sm">
                                            @if ($g['cek']) <span class="text-amber-700">Poin, selisih, dan skor masuk sama; urutan ditentukan head-to-head. Periksa klasemen.</span>
                                            @else <span class="text-gray-400">&mdash;</span> @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if ($q['perluCek'])
                            <p class="mt-3 text-sm text-amber-700">Ada grup dengan tim yang setara. Kalau panitia punya aturan penentu lain (misalnya undian), selesaikan dulu sebelum generate.</p>
                        @endif
                    </div>
                </div>

                <div class="kotak mb-6">
                    <header><h2>Pratinjau pasangan</h2><p>Tim satu grup berada di sisi bagan yang berbeda, jadi baru bisa bertemu lagi di final</p></header>
                    <div class="grid gap-3 p-5 sm:grid-cols-2">
                        @foreach ($pratinjau as $p)
                            <div class="pair">
                                <span class="kode">{{ $p['kode'] }}</span>
                                <span class="min-w-0 flex-1 truncate"><strong>{{ $p['a'][0] }}</strong> {{ $p['a'][1] }}</span>
                                <span class="vs">vs</span>
                                <span class="min-w-0 flex-1 truncate text-right">{{ $p['b'][1] }} <strong>{{ $p['b'][0] }}</strong></span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="kotak mb-6">
                    <header><h2>Generate bagan</h2><p>Membuat semua pertandingan sampai final. Lawan yang belum diketahui diisi otomatis saat babak sebelumnya selesai.</p></header>
                    <form action="{{ url('babak-gugur/generate') }}" method="POST" class="grid gap-4 p-5 sm:grid-cols-2 lg:grid-cols-4">
                        @csrf
                        <input type="hidden" name="kategori" value="{{ $kategori }}">
                        <label class="text-sm font-medium text-gray-600 sm:col-span-2">Waktu pertandingan pertama (WIB)
                            <input type="datetime-local" name="mulai" class="mt-1.5 w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
                            <span class="mt-1 block text-xs font-normal text-gray-400">Boleh dikosongkan, lalu diatur di halaman Penugasan.</span>
                        </label>
                        <label class="text-sm font-medium text-gray-600">Durasi per laga (menit)
                            <input type="number" name="durasi" value="15" min="1" max="240" class="mt-1.5 w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
                        </label>
                        <label class="text-sm font-medium text-gray-600">Jeda antar laga (menit)
                            <input type="number" name="jeda" value="5" min="0" max="240" class="mt-1.5 w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
                        </label>
                        <label class="flex items-center gap-2.5 text-sm font-medium text-gray-600 sm:col-span-2">
                            <input type="checkbox" name="juara3" value="1" class="h-4 w-4 rounded border-gray-300 text-amber-500 focus:ring-amber-300">
                            Buat pertandingan perebutan juara 3
                        </label>
                        <div class="sm:col-span-2 lg:col-span-4">
                            <button type="submit" class="btn btn-amber"
                                data-konfirmasi="Pasangan dibuat dari klasemen grup saat ini. Setelah dibuat, hasil babak grup tidak boleh diubah lagi."
                                data-judul="Generate babak gugur?" data-ya="Ya, generate" data-warna="#f59e0b" data-icon="question">Generate babak gugur</button>
                        </div>
                    </form>
                </div>
            @endif
        @else
            {{-- ================= SESUDAH GENERATE ================= --}}
            @if ($final && $final->status === 'finished' && $final->pemenang_id)
                @php
                    $nJuara = (int) $final->pemenang_id === (int) $final->tim_a_id ? $final->timA : $final->timB;
                    $nRunner = (int) $final->pemenang_id === (int) $final->tim_a_id ? $final->timB : $final->timA;
                    $nTiga = ($juara3 && $juara3->status === 'finished' && $juara3->pemenang_id) ? ((int) $juara3->pemenang_id === (int) $juara3->tim_a_id ? $juara3->timA : $juara3->timB) : null;
                @endphp
                <div class="juara mb-6">
                    <div class="j1"><small>Juara 1</small><strong>{{ $nJuara?->nama_tim }}</strong></div>
                    <div class="j2"><small>Juara 2</small><strong>{{ $nRunner?->nama_tim }}</strong></div>
                    @if ($juara3)
                        <div class="j3"><small>Juara 3</small><strong>{{ $nTiga?->nama_tim ?? 'Belum ditentukan' }}</strong></div>
                    @endif
                </div>
            @endif

            <div class="kotak mb-6">
                <header class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2>Bagan {{ $kategori }}</h2>
                        <p>{{ $selesaiLaga }} dari {{ $jumlahLaga }} pertandingan selesai</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ url('penugasan?kategori=' . urlencode($kategori)) }}" class="btn btn-line">Tugaskan wasit</a>
                        <a href="{{ url('skor?kategori=' . urlencode($kategori)) }}" target="_blank" rel="noopener" class="btn btn-line">Layar skor</a>
                        <form action="{{ url('babak-gugur') }}" method="POST">
                            @csrf @method('DELETE')
                            <input type="hidden" name="kategori" value="{{ $kategori }}">
                            <button type="submit" class="btn btn-merah" @disabled($sudahMulai)
                                data-konfirmasi="Seluruh bagan babak gugur {{ $kategori }} dihapus. Hasil babak grup tidak berubah."
                                data-judul="Hapus babak gugur?" data-ya="Ya, hapus" data-warna="#dc2626" data-icon="warning" data-bahaya="1">Hapus babak gugur</button>
                        </form>
                    </div>
                </header>
                <div class="p-5">
                    @if ($sudahMulai)
                        <p class="mb-4 rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-500">Pertandingan sudah berjalan, jadi bagan dikunci. Kalau ini masih uji coba, gunakan "Ulangi semua skor" di halaman Grup &amp; Jadwal.</p>
                    @endif

                    @if ($final)
                        @include('Admin.babak-poster', ['judul' => $kategori, 'kiri' => $kiri, 'kanan' => $kanan, 'barisAwal' => $barisAwal,
                                 'final' => $final, 'juara3' => $juara3, 'sumber' => $sumber, 'nJuara' => $namaJuara])
                    @endif

                    <div class="mt-5 overflow-x-auto rounded-xl border border-gray-200">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                                <tr><th class="px-3 py-2">Laga</th><th class="px-3 py-2">Pasangan</th><th class="px-3 py-2">Jadwal</th><th class="px-3 py-2">Wasit</th><th class="px-3 py-2">Status</th></tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($daftarLaga as $m)
                                    <tr>
                                        <td class="px-3 py-2 font-semibold text-gray-800">{{ $m->kode() }}</td>
                                        <td class="px-3 py-2">
                                            <span class="{{ $m->timA ? '' : 'italic text-gray-400' }}">{{ $m->timA?->nama_tim ?? ($sumber[$m->id . ':a'] ?? 'Menunggu') }}</span>
                                            <span class="text-gray-400">vs</span>
                                            <span class="{{ $m->timB ? '' : 'italic text-gray-400' }}">{{ $m->timB?->nama_tim ?? ($sumber[$m->id . ':b'] ?? 'Menunggu') }}</span>
                                            @if ($m->status !== 'scheduled') <b class="ml-1 text-amber-700">{{ (int) $m->skor_a }} - {{ (int) $m->skor_b }}</b> @endif
                                        </td>
                                        <td class="px-3 py-2 text-gray-600">{{ $m->jadwal ? $m->jadwal->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j M, H.i') . ' WIB' : '-' }}</td>
                                        <td class="px-3 py-2 {{ $m->wasit ? 'text-gray-700' : 'text-red-500' }}">{{ $m->wasit?->nama ?? 'Belum ditugaskan' }}</td>
                                        <td class="px-3 py-2 text-gray-600">{{ ['scheduled' => 'Terjadwal', 'live' => 'Live', 'finished' => 'Selesai'][$m->status] ?? $m->status }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="mt-2 text-xs text-gray-400">Lingkaran "?" berarti lawan belum diketahui, terisi otomatis saat babak sebelumnya selesai.</p>
                </div>
            </div>
        @endif
    </div>

    <script>
        (function () {
            // Konfirmasi SweetAlert2
            var lolos = false;
            document.addEventListener('click', function (e) {
                var b = e.target.closest('[data-konfirmasi]');
                if (!b) return;
                if (lolos) { lolos = false; return; }
                e.preventDefault();
                Swal.fire({
                    icon: b.dataset.icon || 'question',
                    title: b.dataset.judul || 'Yakin?',
                    text: b.dataset.konfirmasi,
                    showCancelButton: true,
                    confirmButtonColor: b.dataset.warna || '#f59e0b',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: b.dataset.ya || 'Ya',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    focusCancel: !!b.dataset.bahaya
                }).then(function (r) {
                    if (r.isConfirmed && b.form) { lolos = true; b.form.requestSubmit(b); }
                });
            });
        })();
    </script>
@endsection
