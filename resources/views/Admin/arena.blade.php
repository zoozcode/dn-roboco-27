@extends('Template.template')

@section('content')
    <style>
        .tab-kat { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 12px; font-size: 14px; font-weight: 600; border: 1px solid #e5e7eb; background: #fff; color: #4b5563; transition: .15s; }
        .tab-kat:hover { border-color: #f59e0b; color: #b45309; }
        .tab-kat.aktif { background: #f59e0b; border-color: #f59e0b; color: #fff; box-shadow: 0 4px 12px rgba(245,158,11,.3); }
        #tabelTugas { border-collapse: collapse; border: 1px solid #9ca3af; }
        #tabelTugas th, #tabelTugas td { border: 1px solid #e5e7eb; }
        #tabelTugas thead th { border-color: #d1d5db; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 10px 18px; border-radius: 12px; font-size: 14px; font-weight: 600; border: 1px solid transparent; cursor: pointer; transition: .15s; }
        .btn-amber { background: #f59e0b; color: #fff; } .btn-amber:hover { background: #d97706; }
        .btn-line { background: #fff; color: #374151; border-color: #d1d5db; padding: 8px 14px; font-size: 13px; } .btn-line:hover { border-color: #f59e0b; color: #b45309; background: #fffbeb; }
        .btn-merah { background: #fff; color: #dc2626; border-color: #fca5a5; } .btn-merah:hover { background: #dc2626; color: #fff; border-color: #dc2626; }
        .btn[disabled] { opacity: .45; pointer-events: none; }
        .chip { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; background: #f3f4f6; color: #4b5563; }
        .dlg { margin: auto; width: calc(100% - 2rem); max-width: 480px; padding: 0; border: 0; border-radius: 16px; background: #fff; box-shadow: 0 25px 50px rgba(0,0,0,.3); overflow: hidden; }
        .dlg[open] { display: flex; flex-direction: column; }
        .dlg::backdrop { background: rgba(17,24,39,.55); }
        .isian { display: block; width: 100%; margin-top: 4px; padding: 10px 14px; border: 1px solid #e5e7eb; border-radius: 12px; font-size: 14px; outline: none; background: #fff; }
        .isian:focus { border-color: #f59e0b; box-shadow: 0 0 0 3px #fef3c7; }
        .swal2-container { z-index: 99999; }
    </style>

    @php
        $total = $semua->count();
        $adaWasit = $semua->whereNotNull('wasit_id')->count();
        $tanpaMeja = $semua->filter(fn ($x) => ! $x->arena || ! $x->urutan)->count();
        $daftarMeja = \App\Models\Pertandingan::daftarMeja($kategori);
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
            <h1 class="text-2xl font-bold text-gray-600">Penugasan Wasit</h1>
            <p class="mt-1 text-sm text-gray-400">Tentukan wasit, meja ({{ implode(' / ', $daftarMeja) }}), dan nomor urutan tiap pertandingan. Urutan tidak boleh kembar di meja yang sama.</p>
        </div>

        <div class="mb-6 flex flex-wrap gap-2">
            @foreach ($daftarKategori as $k)
                <a href="{{ url('penugasan?kategori=' . urlencode($k)) }}" @class(['tab-kat', 'aktif' => $k === $kategori])>{{ $k }}</a>
            @endforeach
        </div>

        <div class="mb-6 grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ([
                ['Total pertandingan', $total, '#6b7280'],
                ['Sudah ada wasit', $adaWasit, '#059669'],
                ['Belum ada wasit', $total - $adaWasit, '#dc2626'],
                ['Wasit aktif', $wasits->count(), '#f59e0b'],
            ] as [$l, $n, $w])
                <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
                    <div class="flex items-center gap-2 text-sm text-gray-500"><span class="inline-block h-2 w-2 rounded-full" style="background: {{ $w }}"></span>{{ $l }}</div>
                    <div class="mt-2 text-3xl font-bold text-gray-700">{{ $n }}</div>
                </div>
            @endforeach
        </div>

        @if ($wasits->isEmpty())
            <p class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">
                Belum ada wasit aktif. <a href="{{ url('akun-wasit') }}" class="font-semibold underline">Buat akun wasit dulu</a>.
            </p>
        @else
            <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
                <h3 class="mb-3 text-sm font-semibold text-gray-700">Beban tugas wasit</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach ($wasits as $w)
                        <span class="chip">{{ $w->nama }} <strong class="text-amber-600">{{ $w->pertandingans_count }}</strong></span>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($total === 0)
            <div class="rounded-2xl border border-gray-200 bg-white px-6 py-12 text-center text-gray-500 shadow-sm">
                Belum ada pertandingan {{ $kategori }}. Buat jadwal dulu di halaman <a href="{{ url('grup?kategori=' . urlencode($kategori)) }}" class="font-semibold text-amber-600 underline">Grup &amp; Jadwal</a>.
            </div>
        @else
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-gray-100 p-4 sm:p-5 md:flex-row md:items-center md:justify-between">
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ url('penugasan?kategori=' . urlencode($kategori)) }}" @class(['tab-kat !py-2 !text-xs', 'aktif' => ! $belumSaja])>Semua ({{ $total }})</a>
                        <a href="{{ url('penugasan?kategori=' . urlencode($kategori) . '&belum=1') }}" @class(['tab-kat !py-2 !text-xs', 'aktif' => $belumSaja])>Belum ada wasit ({{ $total - $adaWasit }})</a>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <form action="{{ url('penugasan/otomatis') }}" method="POST">
                            @csrf <input type="hidden" name="kategori" value="{{ $kategori }}">
                            <button type="submit" class="btn btn-amber" @disabled($wasits->isEmpty() || ($total - $adaWasit) < 1)
                                data-konfirmasi="Pertandingan yang belum punya wasit diisi otomatis, beban dibagi rata dan tanpa bentrok." data-judul="Tugaskan otomatis?" data-ya="Ya, tugaskan" data-warna="#f59e0b" data-icon="question">Tugaskan otomatis</button>
                        </form>
                        <form action="{{ url('penugasan/kosongkan') }}" method="POST">
                            @csrf @method('DELETE') <input type="hidden" name="kategori" value="{{ $kategori }}">
                            <button type="submit" class="btn btn-merah" @disabled($adaWasit === 0)
                                data-konfirmasi="Wasit dilepas dari semua pertandingan {{ $kategori }} yang belum dimulai." data-judul="Kosongkan penugasan?" data-ya="Ya, kosongkan" data-warna="#dc2626" data-icon="warning" data-bahaya="1">Kosongkan</button>
                        </form>
                    </div>
                </div>

                @if ($tanpaMeja > 0)
                    <p class="border-b border-amber-100 bg-amber-50 px-5 py-3 text-sm text-amber-700">
                        {{ $tanpaMeja }} pertandingan belum punya meja atau urutan. Klik <strong>Atur</strong> untuk mengisinya.
                    </p>
                @endif

                <div class="overflow-x-auto">
                    <table id="tabelTugas" class="w-full min-w-[860px] text-left text-sm">
                        <thead class="bg-gray-100 text-xs uppercase tracking-wider text-gray-600">
                            <tr>
                                <th class="px-5 py-4 font-semibold">No</th>
                                <th class="px-5 py-4 font-semibold">Meja · Urutan</th>
                                <th class="px-5 py-4 font-semibold">Grup</th>
                                <th class="px-5 py-4 font-semibold">Pertandingan</th>
                                <th class="px-5 py-4 font-semibold">Wasit</th>
                                <th class="px-5 py-4 font-semibold">Status</th>
                                <th class="px-5 py-4 font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tampil as $m)
                                <tr class="transition hover:bg-gray-50">
                                    <td class="px-5 py-3 text-gray-400">{{ $loop->iteration }}</td>
                                    <td class="whitespace-nowrap px-5 py-3">
                                        @if ($m->arena)
                                            <span class="font-semibold text-gray-800">Meja {{ $m->arena }}</span>
                                            <span class="text-gray-500">· urutan {{ $m->urutan ?: '–' }}</span>
                                        @else
                                            <span class="text-red-500">Belum diatur</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3"><span class="chip !bg-amber-50 !text-amber-700">{{ $m->grup ? 'Grup ' . $m->grup->nama . ' · R' . $m->ronde : $m->labelTahap() }}</span>@if ($m->penentu) <span class="chip !bg-red-50 !text-red-700">PENENTU</span> @endif</td>
                                    <td class="px-5 py-3 font-medium text-gray-800">{{ ($m->timA?->nama_tim ?? 'Menunggu') }} <span class="mx-1 text-gray-400">vs</span> {{ ($m->timB?->nama_tim ?? 'Menunggu') }}</td>
                                    <td class="px-5 py-3">
                                        @if ($m->wasit)
                                            <span class="font-semibold text-emerald-700">{{ $m->wasit->nama }}</span>
                                        @else
                                            <span class="text-gray-400">Belum ditugaskan</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3">
                                        <span @class([
                                            'inline-flex rounded-full px-3 py-1 text-xs font-medium',
                                            'bg-gray-100 text-gray-600' => $m->status === 'scheduled',
                                            'bg-red-50 text-red-700' => $m->status === 'live',
                                            'bg-emerald-50 text-emerald-700' => $m->status === 'finished',
                                        ])>{{ ['scheduled' => 'Terjadwal', 'live' => 'Berlangsung', 'finished' => 'Selesai'][$m->status] ?? $m->status }}</span>
                                    </td>
                                    <td class="px-5 py-3">
                                        @if ($m->status === 'scheduled')
                                            <button type="button" class="btn btn-line" data-atur
                                                data-id="{{ $m->id }}"
                                                data-judul="{{ ($m->timA?->nama_tim ?? 'Menunggu') }} vs {{ ($m->timB?->nama_tim ?? 'Menunggu') }}"
                                                data-info="{{ $m->grup ? 'Grup ' . $m->grup->nama . ' · Ronde ' . $m->ronde : $m->labelTahap() }}{{ $m->penentu ? ' · LAGA PENENTU' : '' }}"
                                                data-meja="{{ $m->arena }}" data-urutan="{{ $m->urutan }}"
                                                data-wasit="{{ $m->wasit_id }}">Atur</button>
                                        @else
                                            <span class="text-xs text-gray-400">Terkunci</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-6 py-12 text-center text-gray-500">Semua pertandingan sudah punya wasit.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    {{-- Dialog atur 1 pertandingan --}}
    <dialog id="dlgAtur" class="dlg" aria-labelledby="aturJudul">
        <form id="formAtur" method="POST">
            @csrf @method('PATCH')
            <input type="hidden" name="kategori" value="{{ $kategori }}">
            <div class="flex items-start justify-between gap-3 border-b border-gray-200 px-5 py-4">
                <div class="min-w-0">
                    <h3 id="aturJudul" class="truncate text-lg font-bold text-gray-800"></h3>
                    <p id="aturInfo" class="mt-1 text-sm text-gray-500"></p>
                </div>
                <button type="button" data-tutup aria-label="Tutup" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-gray-200 text-2xl leading-none text-gray-500 hover:bg-gray-50">&times;</button>
            </div>
            <div class="space-y-4 p-5">
                <div class="grid grid-cols-2 gap-3">
                    <label class="block text-sm font-medium text-gray-600">Meja
                        <select name="arena" id="aturMeja" class="isian">
                            <option value="">Belum diatur</option>
                            @foreach ($daftarMeja as $mj) <option value="{{ $mj }}">{{ $mj }}</option> @endforeach
                        </select>
                    </label>
                    <label class="block text-sm font-medium text-gray-600">Urutan di meja
                        <input type="number" name="urutan" id="aturUrutan" min="1" max="999" class="isian" placeholder="mis. 3">
                    </label>
                </div>
                <label class="block text-sm font-medium text-gray-600">Wasit
                    <select name="wasit_id" id="aturWasit" class="isian">
                        <option value="">Belum ditugaskan</option>
                        @foreach ($wasits as $w)
                            <option value="{{ $w->id }}">{{ $w->nama }} ({{ $w->pertandingans_count }} tugas)</option>
                        @endforeach
                    </select>
                </label>
                <p class="rounded-xl bg-gray-50 px-4 py-3 text-xs leading-relaxed text-gray-500">
                    Ditolak otomatis bila urutan itu sudah dipakai pertandingan lain di meja yang sama.
                </p>
            </div>
            <div class="flex gap-3 border-t border-gray-200 bg-gray-50 px-5 py-4">
                <button type="button" data-tutup class="btn btn-line flex-1 !py-3">Batal</button>
                <button type="submit" class="btn btn-amber flex-1">Simpan</button>
            </div>
        </form>
    </dialog>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
    <script>
        (function () {
            var dlg = document.getElementById('dlgAtur'), form = document.getElementById('formAtur');
            var base = "{{ url('penugasan') }}", lolos = false;

            document.addEventListener('click', function (e) {
                var a = e.target.closest('[data-atur]');
                if (a) {
                    form.action = base + '/' + a.dataset.id;
                    document.getElementById('aturJudul').textContent = a.dataset.judul;
                    document.getElementById('aturInfo').textContent = a.dataset.info;
                    document.getElementById('aturMeja').value = a.dataset.meja || '';
                    document.getElementById('aturUrutan').value = a.dataset.urutan || '';
                    document.getElementById('aturWasit').value = a.dataset.wasit || '';
                    dlg.showModal();
                    return;
                }
                if (e.target.closest('[data-tutup]') || e.target === dlg) { dlg.close(); return; }

                var b = e.target.closest('[data-konfirmasi]');
                if (!b) return;
                if (lolos) { lolos = false; return; }
                e.preventDefault();
                Swal.fire({
                    icon: b.dataset.icon || 'question', title: b.dataset.judul || 'Yakin?', text: b.dataset.konfirmasi,
                    showCancelButton: true, confirmButtonColor: b.dataset.warna || '#f59e0b', cancelButtonColor: '#6b7280',
                    confirmButtonText: b.dataset.ya || 'Ya', cancelButtonText: 'Batal', reverseButtons: true, focusCancel: !!b.dataset.bahaya
                }).then(function (r) { if (r.isConfirmed && b.form) { lolos = true; b.form.requestSubmit(b); } });
            });
        })();
    </script>
@endsection
