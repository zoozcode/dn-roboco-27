@extends('Template.template')

@section('content')
    <style>
        #tabelWasit { border-collapse: collapse; border: 1px solid #9ca3af; }
        #tabelWasit th, #tabelWasit td { border: 1px solid #e5e7eb; }
        #tabelWasit thead th { border-color: #d1d5db; }
        .avatar { width: 40px; height: 40px; border-radius: 12px; background: #fef3c7; color: #b45309; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; flex: none; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 10px 18px; border-radius: 12px; font-size: 14px; font-weight: 600; border: 1px solid transparent; cursor: pointer; transition: .15s; }
        .btn-amber { background: #f59e0b; color: #fff; } .btn-amber:hover { background: #d97706; }

        .btn-del { display: inline-flex; align-items: center; padding: 9px; border-radius: 10px; background: #dc2626; color: #fff; border: 0; cursor: pointer; transition: .15s; } .btn-del:hover { background: #b91c1c; }
        .dlg { margin: auto; width: calc(100% - 2rem); max-width: 520px; max-height: 92vh; padding: 0; border: 0; border-radius: 16px; background: #fff; box-shadow: 0 25px 50px rgba(0,0,0,.3); overflow: hidden; }
        .dlg[open] { display: flex; flex-direction: column; }
        .dlg::backdrop { background: rgba(17,24,39,.55); }
        .isian { display: block; width: 100%; margin-top: 4px; padding: 10px 14px; border: 1px solid #e5e7eb; border-radius: 12px; font-size: 14px; outline: none; }
        .isian:focus { border-color: #f59e0b; box-shadow: 0 0 0 3px #fef3c7; }
        .swal2-container { z-index: 99999; }
    </style>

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

        {{-- Kredensial: tampil sekali setelah akun dibuat / password diganti --}}
        @if (session('kredensial'))
            @php $k = session('kredensial'); @endphp
            <div class="mb-6 rounded-2xl border-2 border-amber-300 bg-amber-50 p-4 sm:p-5">
                <p class="text-sm font-bold text-amber-800">Catat data login {{ $k['nama'] }}. Password tidak akan ditampilkan lagi.</p>
                <div class="mt-3 grid gap-2 text-sm sm:grid-cols-2">
                    <div class="rounded-xl bg-white px-4 py-3"><span class="block text-xs font-semibold uppercase tracking-wider text-gray-400">Email</span><span class="font-semibold text-gray-800">{{ $k['email'] }}</span></div>
                    <div class="rounded-xl bg-white px-4 py-3"><span class="block text-xs font-semibold uppercase tracking-wider text-gray-400">Password</span><span class="font-mono font-semibold text-gray-800">{{ $k['password'] }}</span></div>
                </div>
                <button type="button" class="btn btn-line mt-3" id="salinKredensial" data-teks="Login wasit DN Roboco&#10;Email: {{ $k['email'] }}&#10;Password: {{ $k['password'] }}&#10;Alamat: {{ url('/login') }}">Salin data login</button>
            </div>
        @endif

        <div class="mb-6 flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-600">Akun Wasit</h1>
                <p class="mt-1 text-sm text-gray-400">Buat akun login untuk wasit. Setelah itu, tugaskan di halaman <a href="{{ url('penugasan') }}" class="font-semibold text-amber-600 underline">Penugasan</a>.</p>
            </div>
            <button type="button" class="btn btn-amber" id="btnTambah">+ Tambah wasit</button>
        </div>

        <div class="mb-6 grid grid-cols-3 gap-3">
            @foreach ([['Total wasit', $wasits->count(), '#6b7280'], ['Aktif', $wasits->where('aktif', true)->count(), '#059669'], ['Nonaktif', $wasits->where('aktif', false)->count(), '#dc2626']] as [$l, $n, $w])
                <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
                    <div class="flex items-center gap-2 text-sm text-gray-500"><span class="inline-block h-2 w-2 rounded-full" style="background: {{ $w }}"></span>{{ $l }}</div>
                    <div class="mt-2 text-3xl font-bold text-gray-700">{{ $n }}</div>
                </div>
            @endforeach
        </div>

        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table id="tabelWasit" class="w-full min-w-[820px] text-left text-sm">
                    <thead class="bg-gray-100 text-xs uppercase tracking-wider text-gray-600">
                        <tr>
                            <th class="px-5 py-4 font-semibold">No</th>
                            <th class="px-5 py-4 font-semibold">Wasit</th>
                            <th class="px-5 py-4 font-semibold">Email (login)</th>
                            <th class="px-5 py-4 font-semibold">Peran</th>
                            <th class="px-5 py-4 font-semibold">Tugas</th>
                            <th class="px-5 py-4 font-semibold">Status</th>
                            <th class="px-5 py-4 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($wasits as $w)
                            <tr class="transition hover:bg-gray-50">
                                <td class="px-5 py-4 text-gray-400">{{ $loop->iteration }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">

                                        <span class="font-semibold text-gray-800">{{ $w->nama }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-gray-600">{{ $w->user?->email }}</td>
                                <td class="px-5 py-4">
                                    @if ($w->kategori)
                                        <span @class(['inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold', 'bg-red-50 text-red-700' => $w->kategori === 'Robot Sumo', 'bg-indigo-50 text-indigo-700' => $w->kategori === 'Robot Soccer'])>{{ $w->kategori }}</span>
                                    @else
                                        <span class="inline-flex whitespace-nowrap rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-500" title="Belum dipilih: boleh memimpin kedua kategori. Klik ubah untuk menentukan.">Belum dipilih</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-gray-600">{{ $w->tugas_count }} laga <span class="text-gray-400">({{ $w->selesai_count }} selesai)</span></td>
                                <td class="px-5 py-4">
                                    <span @class(['inline-flex rounded-full px-3 py-1 text-xs font-medium', 'bg-emerald-50 text-emerald-700' => $w->aktif, 'bg-gray-100 text-gray-500' => ! $w->aktif])>{{ $w->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <button type="button" class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg border border-gray-300 bg-amber-500 px-2 py-2 text-xs font-semibold text-gray-700 transition hover:border-amber-500 hover:bg-amber-600 hover:text-amber-700" data-edit
                                            data-id="{{ $w->id }}" data-nama="{{ $w->nama }}" data-email="{{ $w->user?->email }}"
                                            data-telpon="{{ $w->no_telpon }}" data-kategori="{{ $w->kategori }}" data-aktif="{{ $w->aktif ? 1 : 0 }}"><i data-lucide="square-pen" class="w-5 h-5 shrink-0 text-white"></i></button>
                                        <form action="{{ url('akun-wasit/' . $w->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-del" title="Hapus {{ $w->nama }}" aria-label="Hapus {{ $w->nama }}"
                                                data-konfirmasi="Akun login dan data wasit dihapus. Jadwal miliknya kembali tanpa wasit." data-nama="{{ $w->nama }}">
                                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-6 py-12 text-center text-gray-500">Belum ada wasit. Klik "Tambah wasit" untuk membuat akun pertama.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Dialog tambah / edit --}}
    <dialog id="dlgWasit" class="dlg" aria-labelledby="dlgJudul">
        <form id="formWasit" method="POST" class="flex min-h-0 flex-1 flex-col">
            @csrf
            <input type="hidden" name="_method" value="PUT" id="spoof" disabled>

            <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4">
                <h3 id="dlgJudul" class="text-lg font-bold text-gray-800">Tambah wasit</h3>
                <button type="button" data-tutup aria-label="Tutup" class="flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 text-2xl leading-none text-gray-500 hover:bg-gray-50">&times;</button>
            </div>

            <div class="min-h-0 flex-1 space-y-4 overflow-y-auto p-5">
                <label class="block text-sm font-medium text-gray-600">Nama wasit
                    <input type="text" name="nama" id="fNama" required maxlength="100" class="isian" placeholder="Nama lengkap">
                </label>
                <label class="block text-sm font-medium text-gray-600">Peran wasit
                    <select name="kategori" id="fKategori" required class="isian bg-white">
                        <option value="">Pilih peran</option>
                        <option value="Robot Sumo">Robot Sumo</option>
                        <option value="Robot Soccer">Robot Soccer</option>
                    </select>
                    <span class="mt-1 block text-xs font-normal text-gray-400">Wasit hanya bisa ditugaskan dan memulai pertandingan sesuai perannya.</span>
                </label>
                <label class="block text-sm font-medium text-gray-600">Email (untuk login)
                    <input type="email" name="email" id="fEmail" required maxlength="150" class="isian" placeholder="wasit@email.com">
                </label>
                <div>
                    <label class="block text-sm font-medium text-gray-600" for="fPass">Password <span id="ketPass" class="font-normal text-gray-400"></span></label>
                    <div class="mt-1 flex gap-2">
                        <input type="text" name="password" id="fPass" minlength="6" maxlength="50" class="isian !mt-0 font-mono" autocomplete="off">
                        {{-- <button type="button" id="btnAcak" class="btn btn-line shrink-0">Buat acak</button> --}}
                    </div>
                </div>
                <label id="barisAktif" class="flex items-center gap-3 rounded-xl border border-gray-200 px-4 py-3 text-sm font-medium text-gray-600" style="display:none">
                    <input type="checkbox" name="aktif" id="fAktif" value="1" class="h-4 w-4 accent-amber-500">
                    Akun aktif (wasit nonaktif tidak bisa login dan tidak muncul di pilihan penugasan)
                </label>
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
            var dlg = document.getElementById('dlgWasit'), form = document.getElementById('formWasit');
            var $ = function (id) { return document.getElementById(id); };
            var base = "{{ url('akun-wasit') }}";

            function bukaTambah() {
                form.action = base; $('spoof').disabled = true;
                $('dlgJudul').textContent = 'Tambah wasit';
                ['fNama', 'fEmail', 'fPass', 'fKategori'].forEach(function (i) { $(i).value = ''; });
                $('fPass').required = true; $('ketPass').textContent = '(wajib, min. 6 karakter)';
                $('barisAktif').style.display = 'none'; $('fAktif').checked = true;
                dlg.showModal(); $('fNama').focus();
            }
            function bukaEdit(b) {
                form.action = base + '/' + b.dataset.id; $('spoof').disabled = false;
                $('dlgJudul').textContent = 'Edit wasit';
                $('fNama').value = b.dataset.nama; $('fEmail').value = b.dataset.email;
                $('fKategori').value = b.dataset.kategori || '';

                $('fPass').required = false; $('ketPass').textContent = '(kosongkan jika tidak diganti)';
                $('barisAktif').style.display = 'flex'; $('fAktif').checked = b.dataset.aktif === '1';
                dlg.showModal();
            }
            function acak() {
                var abjad = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789', out = '';
                var r = new Uint32Array(10); crypto.getRandomValues(r);
                for (var i = 0; i < 10; i++) out += abjad[r[i] % abjad.length];
                $('fPass').value = out;
            }

            var lolos = false;
            document.addEventListener('click', function (e) {
                if (e.target.closest('#btnTambah')) return bukaTambah();
                var ed = e.target.closest('[data-edit]'); if (ed) return bukaEdit(ed);
                if (e.target.closest('#btnAcak')) return acak();

                var salin = e.target.closest('#salinKredensial');
                if (salin) {
                    navigator.clipboard.writeText(salin.dataset.teks.replace(/&#10;/g, '\n')).then(function () { salin.textContent = 'Tersalin'; });
                    return;
                }
                if (e.target.closest('[data-tutup]') || e.target === dlg) { dlg.close(); return; }

                var b = e.target.closest('[data-konfirmasi]');
                if (!b) return;
                if (lolos) { lolos = false; return; }
                e.preventDefault();
                Swal.fire({
                    icon: 'warning', title: 'Hapus wasit?',
                    html: '<b>' + b.dataset.nama.replace(/</g, '&lt;') + '</b><br>' + b.dataset.konfirmasi,
                    showCancelButton: true, confirmButtonColor: '#dc2626', cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, hapus', cancelButtonText: 'Batal', reverseButtons: true, focusCancel: true
                }).then(function (r) { if (r.isConfirmed) { lolos = true; b.form.requestSubmit(b); } });
            });
        })();
    </script>
@endsection
