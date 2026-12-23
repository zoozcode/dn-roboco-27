@extends('Template.template')

@section('content')
    <style>
        .tab-kat { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 12px; font-size: 14px; font-weight: 600;
                   border: 1px solid #e5e7eb; background: #fff; color: #4b5563; transition: .15s; }
        .tab-kat:hover { border-color: #f59e0b; color: #b45309; }
        .tab-kat.aktif { background: #f59e0b; border-color: #f59e0b; color: #fff; box-shadow: 0 4px 12px rgba(245,158,11,.3); }

        /* Langkah */
        .langkah { display: flex; gap: 12px; align-items: flex-start; padding: 14px 16px; border-radius: 14px; border: 1px solid #e5e7eb; background: #fff; }
        .langkah .no { flex: none; width: 34px; height: 34px; border-radius: 999px; display: flex; align-items: center; justify-content: center;
                       font-weight: 700; font-size: 14px; background: #f3f4f6; color: #9ca3af; }
        .langkah.sekarang { border-color: #f59e0b; box-shadow: 0 0 0 3px #fef3c7; }
        .langkah.sekarang .no { background: #f59e0b; color: #fff; }
        .langkah.selesai .no { background: #059669; color: #fff; }
        .langkah h3 { margin: 0; font-size: 14px; font-weight: 700; color: #374151; }
        .langkah p { margin: 2px 0 0; font-size: 12px; color: #6b7280; }

        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 10px 18px; border-radius: 12px; font-size: 14px;
               font-weight: 600; border: 1px solid transparent; cursor: pointer; transition: .15s; }
        .btn-amber { background: #f59e0b; color: #fff; } .btn-amber:hover { background: #d97706; }
        .btn-line { background: #fff; color: #374151; border-color: #d1d5db; } .btn-line:hover { border-color: #f59e0b; color: #b45309; background: #fffbeb; }
        .btn-merah { background: #fff; color: #dc2626; border-color: #fca5a5; } .btn-merah:hover { background: #dc2626; color: #fff; border-color: #dc2626; }
        .btn[disabled] { opacity: .45; cursor: not-allowed; pointer-events: none; }

        .kartu-grup { border: 1px solid #e5e7eb; border-radius: 16px; background: #fff; overflow: hidden; box-shadow: 0 1px 2px rgba(0,0,0,.04); }
        .kartu-grup header { display: flex; align-items: center; justify-content: space-between; padding: 12px 16px; background: #fffbeb; border-bottom: 1px solid #fde68a; }
        .kartu-grup header strong { font-size: 15px; color: #92400e; letter-spacing: .04em; }
        .tim-baris { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 10px 16px; font-size: 14px; color: #374151; }
        .tim-baris + .tim-baris { border-top: 1px dashed #e5e7eb; }
        .x-btn { width: 28px; height: 28px; border-radius: 8px; border: 1px solid #e5e7eb; background: #fff; color: #9ca3af; line-height: 1; cursor: pointer; transition: .15s; }
        .x-btn:hover { background: #fee2e2; border-color: #fca5a5; color: #dc2626; }
        .chip { display: inline-flex; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; background: #f3f4f6; color: #4b5563; }

        #tabelJadwal { border-collapse: collapse; border: 1px solid #9ca3af; }
        #tabelJadwal th, #tabelJadwal td { border: 1px solid #e5e7eb; }
        #tabelJadwal thead th { border-color: #d1d5db; }
        .swal2-container { z-index: 99999; }
    </style>

    @php
        $adaGrup   = $grups->isNotEmpty();
        $adaJadwal = $pertandingan->isNotEmpty();
        $semuaMasuk = $adaGrup && $approved->isNotEmpty() && $belum->isEmpty();
        $langkahSekarang = ! $adaGrup ? 1 : (! $semuaMasuk ? 2 : (! $adaJadwal ? 3 : 4));
        $terkunci  = $adaJadwal; // anggota grup tidak boleh diubah setelah jadwal ada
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
            <h1 class="text-2xl font-bold text-gray-600">Grup &amp; Jadwal Pertandingan</h1>
            <p class="mt-1 text-sm text-gray-400">Bagi tim Approved ke dalam grup, lalu buat jadwal babak grup secara otomatis.</p>
        </div>

        {{-- Pilih kategori --}}
        <div class="mb-6 flex flex-wrap gap-2">
            @foreach ($daftarKategori as $k)
                <a href="{{ url('grup?kategori=' . urlencode($k)) }}" @class(['tab-kat', 'aktif' => $k === $kategori])>{{ $k }}</a>
            @endforeach
        </div>

        {{-- Alur 4 langkah --}}
        <div class="mb-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $daftarLangkah = [
                    1 => ['Buat grup', 'Tentukan jumlah grup (A, B, C...)'],
                    2 => ['Undi tim', 'Acak atau pilih manual ke tiap grup'],
                    3 => ['Generate jadwal', 'Semua tim bertemu dalam satu grup'],
                    4 => ['Tugaskan wasit', 'Tahap berikutnya'],
                ];
            @endphp
            @foreach ($daftarLangkah as $no => [$judul, $ket])
                <div @class(['langkah', 'sekarang' => $langkahSekarang === $no, 'selesai' => $langkahSekarang > $no])>
                    <span class="no">{!! $langkahSekarang > $no ? '&#10003;' : $no !!}</span>
                    <div><h3>{{ $judul }}</h3><p>{{ $ket }}</p></div>
                </div>
            @endforeach
        </div>

        {{-- Ringkasan --}}
        <div class="mb-6 grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ([
                ['Tim Approved', $approved->count(), '#059669'],
                ['Sudah masuk grup', $approved->count() - $belum->count(), '#f59e0b'],
                ['Belum masuk grup', $belum->count(), '#dc2626'],
                ['Total pertandingan', $pertandingan->count(), '#6b7280'],
            ] as [$label, $angka, $warna])
                <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
                    <div class="flex items-center gap-2 text-sm text-gray-500">
                        <span class="inline-block h-2 w-2 rounded-full" style="background: {{ $warna }}"></span>{{ $label }}
                    </div>
                    <div class="mt-2 text-3xl font-bold text-gray-700">{{ $angka }}</div>
                </div>
            @endforeach
        </div>

        @if ($menunggu > 0)
            <p class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">
                {{ $menunggu }} tim {{ $kategori }} belum berstatus Approved, jadi belum ikut undian.
                <a href="{{ url('status') }}" class="font-semibold underline">Buka halaman Status</a>
            </p>
        @endif

        {{-- ===== LANGKAH 1: BUAT GRUP ===== --}}
        @if (! $adaGrup)
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="font-semibold text-gray-800">Langkah 1 &middot; Buat grup {{ $kategori }}</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Saat ini ada <strong>{{ $approved->count() }}</strong> tim Approved.
                    Setiap grup butuh minimal 2 tim, dan tiap grup meloloskan 2 tim terbaik ke babak gugur.
                </p>

                <form action="{{ url('grup/siapkan') }}" method="POST" class="mt-4 flex flex-wrap items-end gap-3">
                    @csrf
                    <input type="hidden" name="kategori" value="{{ $kategori }}">
                    <label class="text-sm text-gray-600">
                        Jumlah grup
                        <select name="jumlah" id="jumlahGrup" class="mt-1 block rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100">
                            @foreach (range(2, 8) as $n)
                                <option value="{{ $n }}" @selected($n === 4)>{{ $n }} grup</option>
                            @endforeach
                        </select>
                    </label>
                    <button type="submit" class="btn btn-amber">Buat grup</button>
                </form>
                <p id="saranBagi" class="mt-3 text-xs text-gray-400" data-total="{{ $approved->count() }}"></p>
            </div>
        @else

            {{-- ===== LANGKAH 2: ISI GRUP ===== --}}
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-semibold text-gray-800">Langkah 2 &middot; Isi grup {{ $kategori }}</h2>
                <div class="flex flex-wrap gap-2">
                    <form action="{{ url('grup/undi') }}" method="POST">
                        @csrf
                        <input type="hidden" name="kategori" value="{{ $kategori }}">
                        <button type="submit" class="btn btn-amber" @disabled($terkunci)
                            data-konfirmasi="{{ $adaGrup && ($approved->count() - $belum->count()) > 0 ? 'Penempatan tim saat ini akan diacak ulang.' : 'Semua tim Approved dibagi acak ke ' . $grups->count() . ' grup.' }}"
                            data-judul="Undi tim ke grup?" data-ya="Ya, undi" data-warna="#f59e0b" data-icon="question">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M20 20v-5h-5M5.6 15A8 8 0 0 0 20 12M18.4 9A8 8 0 0 0 4 12"/></svg>
                            {{ ($approved->count() - $belum->count()) > 0 ? 'Undi ulang' : 'Undi acak' }}
                        </button>
                    </form>
                    <form action="{{ url('grup/reset') }}" method="POST">
                        @csrf @method('DELETE')
                        <input type="hidden" name="kategori" value="{{ $kategori }}">
                        <button type="submit" class="btn btn-merah" @disabled($sudahMulai)
                            data-konfirmasi="Semua grup dan jadwal {{ $kategori }} akan dihapus." data-judul="Reset grup?" data-ya="Ya, reset" data-warna="#dc2626" data-icon="warning" data-bahaya="1">Reset</button>
                    </form>
                </div>
            </div>

            @if ($sudahMulai)
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3">
                    <p class="text-sm font-semibold text-red-700">Pertandingan sudah berjalan, jadi grup dan jadwal dikunci.</p>
                    <p class="mt-1 text-sm text-red-600">Kalau ini masih uji coba atau ada salah input, pilih salah satu:</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <form action="{{ url('grup/reset-skor') }}" method="POST">
                            @csrf
                            <input type="hidden" name="kategori" value="{{ $kategori }}">
                            <button type="submit" class="btn btn-amber"
                                data-konfirmasi="Semua skor dan status pertandingan {{ $kategori }} kembali ke awal. Isi grup, jadwal, dan wasit tetap."
                                data-judul="Ulangi semua skor?" data-ya="Ya, ulangi" data-warna="#f59e0b" data-icon="warning" data-bahaya="1">Ulangi semua skor (grup &amp; jadwal tetap)</button>
                        </form>
                        <form action="{{ url('grup/reset-paksa') }}" method="POST" id="formResetPaksa">
                            @csrf @method('DELETE')
                            <input type="hidden" name="kategori" value="{{ $kategori }}">
                            <input type="hidden" name="konfirmasi" id="konfirmasiReset">
                            <button type="button" class="btn btn-merah" id="btnResetPaksa">Reset total (hapus semuanya)</button>
                        </form>
                    </div>
                </div>
            @endif

            @if ($terkunci)
                <p class="mb-4 rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-500">
                    Jadwal sudah dibuat, jadi anggota grup dikunci. Hapus jadwal di bawah kalau ingin mengubah isi grup.
                </p>
            @endif

            <div class="mb-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                @foreach ($grups as $g)
                    <div class="kartu-grup">
                        <header>
                            <strong>GRUP {{ $g->nama }}</strong>
                            <span class="chip">{{ $g->tims->count() }} tim</span>
                        </header>

                        @forelse ($g->tims as $t)
                            <div class="tim-baris">
                                <span class="min-w-0 truncate font-medium" title="{{ $t->nama_tim }}">{{ $t->nama_tim }}</span>
                                @unless ($terkunci)
                                    <form action="{{ url('grup/' . $g->id . '/tim/' . $t->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <input type="hidden" name="kategori" value="{{ $kategori }}">
                                        <button type="submit" class="x-btn" title="Keluarkan dari grup" aria-label="Keluarkan {{ $t->nama_tim }}"
                                            data-konfirmasi="Keluarkan {{ $t->nama_tim }} dari Grup {{ $g->nama }}?" data-judul="Keluarkan tim?" data-ya="Ya, keluarkan" data-warna="#dc2626" data-icon="warning" data-bahaya="1">&times;</button>
                                    </form>
                                @endunless
                            </div>
                        @empty
                            <p class="px-4 py-6 text-center text-sm text-gray-400">Belum ada tim</p>
                        @endforelse

                        @if (! $terkunci && $belum->isNotEmpty())
                            <form action="{{ url('grup/tambah-tim') }}" method="POST" class="flex gap-2 border-t border-gray-100 bg-gray-50 p-3">
                                @csrf
                                <input type="hidden" name="kategori" value="{{ $kategori }}">
                                <input type="hidden" name="grup_id" value="{{ $g->id }}">
                                <select name="registrasi_id" required class="min-w-0 flex-1 rounded-lg border border-gray-200 bg-white px-2 py-2 text-sm outline-none focus:border-amber-400">
                                    <option value="">+ Tambah tim...</option>
                                    @foreach ($belum as $b)
                                        <option value="{{ $b->id }}">{{ $b->nama_tim }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-line !px-3 !py-2">Tambah</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>

            @if ($belum->isNotEmpty())
                <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
                    <h3 class="mb-3 text-sm font-semibold text-gray-700">Belum masuk grup ({{ $belum->count() }})</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($belum as $b) <span class="chip">{{ $b->nama_tim }}</span> @endforeach
                    </div>
                </div>
            @endif

            {{-- ===== LANGKAH 3: JADWAL ===== --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="flex flex-col gap-4 border-b border-gray-100 p-4 sm:p-5 md:flex-row md:items-end md:justify-between">
                    <div>
                        <h2 class="font-semibold text-gray-800">Langkah 3 &middot; Jadwal babak grup</h2>
                        <p class="mt-1 text-sm text-gray-500">
                            @if ($adaJadwal)
                                {{ $pertandingan->count() }} pertandingan dalam {{ $pertandingan->max('ronde') }} ronde.
                            @elseif (! $semuaMasuk)
                                Tersedia setelah semua tim Approved masuk grup.
                            @else
                                Setiap tim bertemu semua tim lain dalam grupnya. Waktu opsional, bisa diatur nanti.
                            @endif
                        </p>
                    </div>

                    @if ($adaJadwal)
                        <form action="{{ url('grup/jadwal') }}" method="POST">
                            @csrf @method('DELETE')
                            <input type="hidden" name="kategori" value="{{ $kategori }}">
                            <button type="submit" class="btn btn-merah" @disabled($sudahMulai)
                                data-konfirmasi="Seluruh jadwal babak grup {{ $kategori }} akan dihapus. Isi grup tidak ikut terhapus." data-judul="Hapus jadwal?" data-ya="Ya, hapus" data-warna="#dc2626" data-icon="warning" data-bahaya="1">Hapus jadwal</button>
                        </form>
                    @else
                        <form action="{{ url('grup/jadwal') }}" method="POST" class="flex flex-wrap items-end gap-3">
                            @csrf
                            <input type="hidden" name="kategori" value="{{ $kategori }}">
                            <label class="text-xs text-gray-500">Mulai (WIB)
                                <input type="datetime-local" name="mulai" class="mt-1 block rounded-xl border border-gray-200 px-3 py-2.5 text-sm outline-none focus:border-amber-400">
                            </label>
                            <label class="text-xs text-gray-500">Jeda antar laga (menit)
                                <input type="number" name="selang" min="1" max="240" value="15" class="mt-1 block w-28 rounded-xl border border-gray-200 px-3 py-2.5 text-sm outline-none focus:border-amber-400">
                            </label>
                            <button type="submit" class="btn btn-amber" @disabled(! $semuaMasuk)
                                data-konfirmasi="Jadwal dibuat otomatis dari isi grup saat ini." data-judul="Generate jadwal?" data-ya="Ya, generate" data-warna="#f59e0b" data-icon="question">Generate jadwal</button>
                        </form>
                    @endif
                </div>

                @if ($adaJadwal)
                    <div class="overflow-x-auto">
                        <table id="tabelJadwal" class="w-full min-w-[760px] text-left text-sm">
                            <thead class="bg-gray-100 text-xs uppercase tracking-wider text-gray-600">
                                <tr>
                                    <th class="px-5 py-4 font-semibold">No</th>
                                    <th class="px-5 py-4 font-semibold">Ronde</th>
                                    <th class="px-5 py-4 font-semibold">Grup</th>
                                    <th class="px-5 py-4 font-semibold">Pertandingan</th>
                                    <th class="px-5 py-4 font-semibold">Waktu</th>
                                    <th class="px-5 py-4 font-semibold">Wasit</th>
                                    <th class="px-5 py-4 font-semibold">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pertandingan as $m)
                                    <tr class="transition hover:bg-gray-50">
                                        <td class="px-5 py-3 text-gray-400">{{ $loop->iteration }}</td>
                                        <td class="px-5 py-3 text-gray-600">Ronde {{ $m->ronde }}</td>
                                        <td class="px-5 py-3"><span class="chip !bg-amber-50 !text-amber-700">Grup {{ $m->grup?->nama }}</span></td>
                                        <td class="px-5 py-3 font-medium text-gray-800">
                                            {{ $m->timA?->nama_tim }} <span class="mx-1 text-gray-400">vs</span> {{ $m->timB?->nama_tim }}
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-3 text-gray-600">
                                            {{ $m->jadwal ? $m->jadwal->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M, H.i') : 'Belum diatur' }}
                                        </td>
                                        <td class="px-5 py-3 {{ $m->wasit ? 'font-medium text-gray-700' : 'text-gray-400' }}">{{ $m->wasit?->nama ?? 'Belum ditugaskan' }}</td>
                                        <td class="px-5 py-3">
                                            <span @class([
                                                'inline-flex rounded-full px-3 py-1 text-xs font-medium',
                                                'bg-gray-100 text-gray-600' => $m->status === 'scheduled',
                                                'bg-red-50 text-red-700' => $m->status === 'live',
                                                'bg-emerald-50 text-emerald-700' => $m->status === 'finished',
                                            ])>{{ ['scheduled' => 'Terjadwal', 'live' => 'Berlangsung', 'finished' => 'Selesai'][$m->status] ?? $m->status }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
    <script>
        (function () {
            // Saran pembagian tim per grup
            var sel = document.getElementById('jumlahGrup'), info = document.getElementById('saranBagi');
            if (sel && info) {
                var ubah = function () {
                    var total = parseInt(info.dataset.total, 10), g = parseInt(sel.value, 10);
                    if (!total) { info.textContent = 'Belum ada tim Approved.'; return; }
                    var dasar = Math.floor(total / g), sisa = total % g, bagi = [];
                    for (var i = 0; i < g; i++) bagi.push(dasar + (i < sisa ? 1 : 0));
                    info.textContent = 'Perkiraan isi grup: ' + bagi.join(', ') + ' tim.' + (dasar < 2 ? ' Terlalu banyak grup, minimal 2 tim per grup.' : '');
                };
                sel.addEventListener('change', ubah); ubah();
            }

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

            // Reset total: harus mengetik RESET
            var bReset = document.getElementById('btnResetPaksa');
            if (bReset) bReset.addEventListener('click', function () {
                Swal.fire({
                    icon: 'warning',
                    title: 'Reset total?',
                    html: 'Grup, jadwal, <b>semua skor</b>, dan riwayat pertandingan {{ $kategori }} akan <b>dihapus permanen</b>.<br>Ketik <b>RESET</b> untuk melanjutkan.',
                    input: 'text',
                    inputPlaceholder: 'RESET',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Hapus semuanya',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    focusCancel: true,
                    preConfirm: function (v) {
                        if ((v || '').trim().toUpperCase() !== 'RESET') {
                            Swal.showValidationMessage('Ketik kata RESET dengan benar');
                            return false;
                        }
                        return v;
                    }
                }).then(function (r) {
                    if (r.isConfirmed) {
                        document.getElementById('konfirmasiReset').value = r.value;
                        document.getElementById('formResetPaksa').submit();
                    }
                });
            });
        })();
    </script>
@endsection