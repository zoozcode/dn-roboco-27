@extends('Template.template')

@section('content')
    <style>
        /* Gaya inti: CSS biasa, tidak bergantung pada build Tailwind */
        #tabelStatus { border-collapse: collapse; border: 1px solid #9ca3af; }
        #tabelStatus th, #tabelStatus td { border: 1px solid #e5e7eb; }
        #tabelStatus thead th { border-color: #d1d5db; }

        .avatar { width: 40px; height: 40px; border-radius: 12px; background: #fef3c7; color: #b45309;
                  display: inline-flex; align-items: center; justify-content: center; font-weight: 700; flex: none; }
        .dot { width: 8px; height: 8px; border-radius: 999px; display: inline-block; }
        /* Tombol tabel */
        .btn-kelola { display: inline-flex; align-items: center; gap: 8px; padding: 8px 14px; border-radius: 10px; font-size: 13px;
                      font-weight: 600; color: #374151; background: #fff; border: 1px solid #d1d5db; transition: .15s; }
        .btn-kelola:hover { border-color: #f59e0b; color: #b45309; background: #fffbeb; }
        .btn-del { display: inline-flex; align-items: center; padding: 9px; border-radius: 10px; background: #dc2626; color: #fff; border: 0; transition: .15s; }
        .btn-del:hover { background: #b91c1c; }

        /* Modal kelola */
        .dlg { margin: auto; width: calc(100% - 2rem); max-width: 960px; max-height: 92vh; padding: 0; border: 0; border-radius: 16px;
               background: #fff; box-shadow: 0 25px 50px rgba(0,0,0,.3); overflow: hidden; }
        .dlg[open] { display: flex; flex-direction: column; }
        .dlg::backdrop { background: rgba(17,24,39,.55); }
        .dlg-body { flex: 1 1 auto; min-height: 0; overflow-y: auto; }
        .judul-seksi { margin: 0 0 10px; padding-bottom: 8px; border-bottom: 2px solid #e5e7eb; font-size: 11px; font-weight: 700;
                       letter-spacing: .08em; text-transform: uppercase; color: #6b7280; }
        .kotak { border: 1px solid #d1d5db; border-radius: 12px; }
        .baris { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 10px 14px; font-size: 14px; }
        .baris + .baris { border-top: 1px dashed #d1d5db; }
        .baris > span:first-child { color: #6b7280; font-size: 12px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; flex: none; }
        .baris > :last-child { min-width: 0; text-align: right; word-break: break-word; }
        .bukti-box { display: flex; align-items: center; justify-content: center; min-height: 280px; max-height: 460px; border: 1px solid #d1d5db;
                     border-radius: 12px; background: #f9fafb; overflow: hidden; }
        .bukti-box img { max-width: 100%; max-height: 460px; object-fit: contain; }

        /* Tombol status di dalam modal */
        .st-btn { flex: 1 1 0; min-width: 0; padding: 12px 10px; border-radius: 12px; font-size: 14px; font-weight: 700; border: 2px solid; transition: .15s; cursor: pointer; }
        .st-btn.pending { color: #b45309; border-color: #fcd34d; background: #fff; }
        .st-btn.pending:hover, .st-btn.pending.is-on { background: #f59e0b; border-color: #f59e0b; color: #fff; }
        .st-btn.approved { color: #047857; border-color: #6ee7b7; background: #fff; }
        .st-btn.approved:hover, .st-btn.approved.is-on { background: #059669; border-color: #059669; color: #fff; }
        .st-btn.rejected { color: #b91c1c; border-color: #fca5a5; background: #fff; }
        .st-btn.rejected:hover, .st-btn.rejected.is-on { background: #dc2626; border-color: #dc2626; color: #fff; }
        .st-btn.is-on { cursor: default; box-shadow: 0 0 0 3px rgba(0,0,0,.08); }
        .thumb { width: 44px; height: 44px; object-fit: cover; border-radius: 10px; border: 1px solid #e5e7eb; transition: .15s; }
        .thumb:hover { transform: scale(1.12); }

        /* Panel status verifikasi: bisa dilipat di mobile */
        .st-toggle { display: flex; width: 100%; align-items: center; justify-content: space-between; gap: 8px; margin: 0 0 10px; padding: 0;
                     background: none; border: 0; cursor: default; font-size: 11px; font-weight: 700; letter-spacing: .08em;
                     text-transform: uppercase; color: #6b7280; text-align: left; }
        .st-toggle .st-panah { display: none; }
        @media (max-width: 639px) {
            .st-form { padding-top: 12px !important; padding-bottom: 12px !important; }
            .st-toggle { cursor: pointer; margin-bottom: 0; padding: 4px 0; }
            .st-toggle .st-panah { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px;
                                   border-radius: 10px; border: 1px solid #d1d5db; background: #fff; color: #4b5563; }
            .st-toggle .st-panah svg { transition: transform .2s; }
            .st-form.tutup .st-toggle .st-panah svg { transform: rotate(180deg); }
            .st-isi { margin-top: 10px; }
            .st-form.tutup .st-isi { display: none; }
        }

        /* Dialog konfirmasi (pengganti confirm bawaan browser) */
        .cfm { margin: auto; width: calc(100% - 2rem); max-width: 420px; padding: 0; border: 0; border-radius: 16px;
               background: #fff; box-shadow: 0 25px 50px rgba(0,0,0,.3); overflow: hidden; }
        .cfm::backdrop { background: rgba(17,24,39,.6); }
        .cfm[open] { animation: cfm-in .18s ease-out; }
        @keyframes cfm-in { from { opacity: 0; transform: translateY(8px) scale(.97); } to { opacity: 1; transform: none; } }
        .cfm-ikon { width: 56px; height: 56px; border-radius: 999px; margin: 0 auto 14px; display: flex; align-items: center; justify-content: center; }
        .cfm-ikon svg { display: none; }
        .cfm.approved .cfm-ikon { background: #d1fae5; color: #059669; }
        .cfm.rejected .cfm-ikon, .cfm.hapus .cfm-ikon { background: #fee2e2; color: #dc2626; }
        .cfm.approved .i-approved, .cfm.rejected .i-rejected, .cfm.hapus .i-hapus { display: block; }
        .cfm-btn { flex: 1 1 0; padding: 11px 14px; border-radius: 12px; font-size: 14px; font-weight: 700; border: 2px solid transparent; cursor: pointer; transition: .15s; }
        .cfm-batal { background: #fff; color: #4b5563; border-color: #d1d5db; }
        .cfm-batal:hover { background: #f9fafb; border-color: #9ca3af; }
        .cfm-ok { color: #fff; }
        .cfm.approved .cfm-ok { background: #059669; } .cfm.approved .cfm-ok:hover { background: #047857; }
        .cfm.rejected .cfm-ok, .cfm.hapus .cfm-ok { background: #dc2626; } .cfm.rejected .cfm-ok:hover, .cfm.hapus .cfm-ok:hover { background: #b91c1c; }
    </style>

    @php
        $kartu = [
            ''         => ['Semua',    '#6b7280'],
            'pending'  => ['Pending',  '#f59e0b'],
            'approved' => ['Approved', '#059669'],
            'rejected' => ['Rejected', '#dc2626'],
        ];
    @endphp

    <div class="min-h-screen bg-gray-50 py-2 sm:p-6 lg:p-8">

        @if (session('success'))
            <div id="notif" role="status"
                class="mb-4 flex items-start justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="document.getElementById('notif').remove()" aria-label="Tutup"
                    class="text-emerald-700/70 hover:text-emerald-900">&times;</button>
            </div>
        @endif

        @if ($errors->any())
            <ul role="alert" class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-600">Verifikasi Pendaftaran</h1>
            <p class="mt-1 text-sm text-gray-400">Cek bukti pembayaran, lalu setujui atau tolak. Email hasil verifikasi terkirim otomatis ke ketua tim.</p>
        </div>

        <!-- KARTU RINGKASAN (klik untuk menyaring) -->
        <div class="mb-6 grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ($kartu as $value => [$label, $warna])
                @php $aktif = (string) request('status') === $value; @endphp
                <a href="{{ request()->fullUrlWithQuery(['status' => $value ?: null, 'page' => null]) }}"
                    @class([
                        'block rounded-2xl border bg-white p-4 shadow-sm transition hover:shadow-md',
                        'border-amber-400 ring-2 ring-amber-100' => $aktif,
                        'border-gray-200' => !$aktif,
                    ])>
                    <div class="flex items-center gap-2 text-sm text-gray-500">
                        <span class="dot" style="background: {{ $warna }}"></span>{{ $label }}
                    </div>
                    <div class="mt-2 text-3xl font-bold text-gray-700">{{ $jumlah[$value] ?? 0 }}</div>
                </a>
            @endforeach
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

            <!-- SEARCH -->
            <div class="p-4 sm:p-5 border-b border-gray-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <h2 class="font-semibold text-gray-800">
                    {{ request('status') ? ucfirst(request('status')) : 'Semua Status' }}
                </h2>

                <form action="{{ url('status') }}" method="GET" class="flex w-full flex-wrap items-center gap-2 md:w-auto">
                    @if (request()->filled('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    <input name="search" type="text" placeholder="Cari nama tim..." value="{{ request('search') }}"
                        class="w-full sm:w-64 px-4 py-2.5 text-sm border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-amber-100 focus:border-amber-400">
                    <button type="submit"
                        class="flex-1 px-5 py-2.5 text-sm text-white bg-amber-500 hover:bg-amber-600 rounded-xl transition sm:flex-none">Search</button>
                    @if (request()->filled('search'))
                        <a href="{{ request()->fullUrlWithQuery(['search' => null, 'page' => null]) }}"
                            class="flex-1 px-4 py-2.5 text-sm text-center text-gray-600 border border-gray-200 hover:bg-gray-50 rounded-xl transition sm:flex-none">Reset</a>
                    @endif
                </form>
            </div>

            <!-- TABEL -->
            <div class="overflow-x-auto">
                <table id="tabelStatus" class="w-full min-w-[900px] text-sm text-left">
                    <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-5 py-4 font-semibold">No</th>
                            <th class="px-5 py-4 font-semibold">Nama Tim</th>
                            <th class="px-5 py-4 font-semibold">Kategori</th>
                            <th class="px-5 py-4 font-semibold">No WhatsApp</th>
                            <th class="px-5 py-4 font-semibold">Waktu Daftar</th>
                            <th class="px-5 py-4 font-semibold">Status</th>
                            <th class="px-5 py-4 font-semibold">Pembayaran</th>
                            <th class="px-5 py-4 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($registrasi as $reg)
                            @php
                                $wa = preg_replace('/\D/', '', (string) $reg->no_telpon);
                                $waktuDaftar = $reg->created_at?->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H.i');
                                $lunas = !empty($reg->bukti_pembayaran);
                            @endphp
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-5 py-4 text-gray-400">{{ $registrasi->firstItem() + $loop->index }}</td>

                                <!-- NAMA TIM -->
                                <td class="px-5 py-4 font-semibold text-teal-600 whitespace-nowrap">{{ $reg->nama_tim }}</td>

                                <!-- KATEGORI -->
                                <td class="px-5 py-4">
                                    <span @class([
                                        'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium whitespace-nowrap',
                                        'bg-red-50 text-red-700' => $reg->kategori === 'Robot Sumo',
                                        'bg-indigo-50 text-indigo-600' => $reg->kategori === 'Robot Soccer',
                                    ])>{{ $reg->kategori }}</span>
                                </td>

                                <!-- NO WHATSAPP -->
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <a href="https://wa.me/{{ $wa }}" target="_blank" class="text-gray-700 hover:text-emerald-600">{{ $reg->no_telpon }}</a>
                                </td>

                                <!-- WAKTU DAFTAR -->
                                <td class="px-5 py-4 text-gray-600 whitespace-nowrap">{{ $waktuDaftar }}</td>

                                <!-- STATUS -->
                                <td class="px-5 py-4">
                                    <span @class([
                                        'inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium whitespace-nowrap',
                                        'bg-amber-50 text-amber-700' => $reg->status === 'pending',
                                        'bg-emerald-50 text-emerald-700' => $reg->status === 'approved',
                                        'bg-red-50 text-red-700' => $reg->status === 'rejected',
                                    ])>
                                        <span class="dot" style="background: {{ $kartu[$reg->status][1] ?? '#6b7280' }}"></span>
                                        {{ ucfirst($reg->status) }}
                                    </span>
                                </td>

                                <!-- PEMBAYARAN -->
                                <td class="px-5 py-4">
                                    <span @class([
                                        'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium whitespace-nowrap',
                                        'bg-emerald-50 text-emerald-700' => $lunas,
                                        'bg-gray-100 text-gray-500' => !$lunas,
                                    ])>{{ $lunas ? 'Lunas' : 'Belum bayar' }}</span>
                                </td>

                                <!-- AKSI -->
                                <td class="px-5 py-4">
                                    <button type="button" class="btn-kelola" data-modal="modal-{{ $reg->id }}">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                            <circle cx="12" cy="12" r="3" stroke-width="1.8" />
                                        </svg>
                                        Kelola
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-gray-500">Data tidak ditemukan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-4 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-2">
                <p class="text-xs text-gray-400">Menampilkan {{ $registrasi->count() }} dari {{ $registrasi->total() }} data</p>
                <div class="mt-4">{{ $registrasi->links() }}</div>
            </div>
        </div>
    </div>

    {{-- ===== MODAL KELOLA (satu per tim) ===== --}}
    @foreach ($registrasi as $reg)
        @php
            $anggota = [];
            foreach ([1, 2, 3] as $n) {
                if ($reg->{"anggota$n"}) {
                    $anggota[] = ['no' => $n, 'nama' => $reg->{"anggota$n"}, 'identitas' => $reg->{"identitas$n"}, 'foto' => $reg->{"foto$n"}];
                }
            }
            $waKetua = preg_replace('/\D/', '', (string) $reg->no_telpon);
            $daftar = $reg->created_at?->timezone('Asia/Jakarta')->format('d M Y, H.i');
            $statusWarna = [
                'pending' => 'bg-amber-50 text-amber-700',
                'approved' => 'bg-emerald-50 text-emerald-700',
                'rejected' => 'bg-red-50 text-red-700',
            ][$reg->status] ?? 'bg-gray-100 text-gray-600';
        @endphp

        <dialog id="modal-{{ $reg->id }}" class="dlg" aria-labelledby="judul-{{ $reg->id }}">
            {{-- Kepala --}}
            <div class="flex items-start justify-between gap-4 border-b border-gray-200 px-5 py-4 sm:px-6">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-3">
                        <h3 id="judul-{{ $reg->id }}" class="text-lg font-bold uppercase tracking-wide text-gray-800">Kelola pendaftaran</h3>
                        <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold {{ $statusWarna }}">
                            <span class="dot" style="background: {{ $kartu[$reg->status][1] ?? '#6b7280' }}"></span>{{ ucfirst($reg->status) }}
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-gray-500">DN Roboco 2027 &middot; terdaftar {{ $daftar }} WIB</p>
                </div>
                <button type="button" data-tutup aria-label="Tutup"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-gray-200 text-2xl leading-none text-gray-500 hover:bg-gray-50">&times;</button>
            </div>

            <div class="dlg-body">
                <div class="grid md:grid-cols-[1.05fr_1fr]">

                    {{-- Kiri: bukti pembayaran --}}
                    <div class="border-b border-gray-200 p-5 sm:p-6 md:border-b-0 md:border-r">
                        <div class="mb-3 flex items-center justify-between gap-3">
                            <p class="judul-seksi !mb-0 !border-0 !pb-0">Bukti pembayaran</p>
                            @if ($reg->bukti_pembayaran)
                                <a href="{{ asset('storage/' . $reg->bukti_pembayaran) }}" download
                                    class="inline-flex items-center gap-1 text-sm font-medium text-gray-600 hover:text-amber-600">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
                                    Unduh
                                </a>
                            @endif
                        </div>

                        <div class="bukti-box">
                            @if ($reg->bukti_pembayaran)
                                <a href="{{ asset('storage/' . $reg->bukti_pembayaran) }}" target="_blank" title="Buka ukuran penuh">
                                    <img src="{{ asset('storage/' . $reg->bukti_pembayaran) }}" alt="Bukti pembayaran {{ $reg->nama_tim }}">
                                </a>
                            @else
                                <span class="text-sm text-gray-400">Bukti pembayaran tidak ada</span>
                            @endif
                        </div>
                        @if ($reg->bukti_pembayaran)
                            <p class="mt-3 break-all text-xs text-gray-500">{{ basename($reg->bukti_pembayaran) }}</p>
                        @endif
                    </div>

                    {{-- Kanan: seluruh data pendaftaran --}}
                    <div class="space-y-6 p-5 sm:p-6">

                        <section>
                            <p class="judul-seksi">Tim </p>

                            <div class="kotak mt-4">
                                <div class="baris"><span>Nama Tim</span><strong class="text-teal-600">{{ $reg->nama_tim }}</strong></div>
                                <div class="baris"><span>Kategori</span><span @class([
                                        'mt-1 inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                        'bg-red-50 text-red-700' => $reg->kategori === 'Robot Sumo',
                                        'bg-indigo-50 text-indigo-600' => $reg->kategori === 'Robot Soccer',
                                    ])>{{ $reg->kategori }}</span></div>
                            </div>
                            <div class="kotak mt-4">
                                <div class="baris"><span>Kode</span><strong>REG-{{ str_pad($reg->id, 4, '0', STR_PAD_LEFT) }}</strong></div>
                                <div class="baris"><span>Jumlah anggota</span><strong>{{ count($anggota) }} orang</strong></div>
                            </div>
                        </section>

                        <section>
                            <p class="judul-seksi">Ketua tim</p>
                            <div class="kotak">
                                <div class="baris"><span>WhatsApp</span>
                                    <a href="https://wa.me/{{ $waKetua }}" target="_blank" class="font-semibold text-gray-800 hover:text-emerald-600">{{ $reg->no_telpon }}</a>
                                </div>
                                <div class="baris"><span>Email</span>
                                    <a href="mailto:{{ $reg->email_tim }}" class="font-semibold text-gray-800 hover:text-amber-600">{{ $reg->email_tim }}</a>
                                </div>
                            </div>
                        </section>

                        <section>
                            <p class="judul-seksi">Anggota</p>
                            <div class="kotak">
                                @foreach ($anggota as $a)
                                    @php $pdf = $a['identitas'] && strtolower(pathinfo($a['identitas'], PATHINFO_EXTENSION)) === 'pdf'; @endphp
                                    <div class="baris !items-start">
                                        <div class="min-w-0 !text-left">
                                            <div class="text-xs font-bold uppercase tracking-wider text-gray-400">Anggota {{ $a['no'] }}</div>
                                            <div class="font-semibold text-gray-800">{{ $a['nama'] }}</div>
                                        </div>
                                        <div class="flex shrink-0 gap-2">
                                            @if (! $a['identitas'])
                                                <span class="text-xs text-gray-400">Tanpa identitas</span>
                                            @elseif ($pdf)
                                                <a href="{{ asset('storage/' . $a['identitas']) }}" target="_blank"
                                                    class="flex h-12 items-center rounded-xl border border-gray-200 px-3 text-xs font-medium text-indigo-600 underline">Identitas (PDF)</a>
                                            @else
                                                <a href="{{ asset('storage/' . $a['identitas']) }}" target="_blank" title="Kartu identitas">
                                                    <img src="{{ asset('storage/' . $a['identitas']) }}" alt="Identitas {{ $a['nama'] }}" class="thumb">
                                                </a>
                                            @endif
                                            @if ($a['foto'])
                                                <a href="{{ asset('storage/' . $a['foto']) }}" target="_blank" title="Pas foto">
                                                    <img src="{{ asset('storage/' . $a['foto']) }}" alt="Foto {{ $a['nama'] }}" class="thumb">
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    </div>
                </div>

            </div>

            {{-- Status verifikasi: tombol (tetap terlihat di bawah modal) --}}
            <form action="{{ url('status/' . $reg->id) }}" method="POST" class="st-form tutup shrink-0 border-t border-gray-200 bg-gray-50 px-5 py-4 sm:px-6">
                @csrf
                @method('PATCH')
                <button type="button" class="st-toggle" data-lipat aria-label="Tampilkan atau sembunyikan pilihan status">
                    <span>Status verifikasi &middot; {{ ucfirst($reg->status) }}</span>
                    <span class="st-panah" aria-hidden="true"><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg></span>
                </button>
                <div class="st-isi">
                <div class="flex flex-col gap-3 sm:flex-row">
                    @foreach (['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $nilai => $nama)
                        @if ($reg->status === $nilai)
                            <button type="button" class="st-btn {{ $nilai }} is-on" aria-pressed="true">&#10003; {{ $nama }}</button>
                        @else
                            <button type="submit" name="status" value="{{ $nilai }}" class="st-btn {{ $nilai }}" aria-pressed="false"
                                @if ($nilai !== 'pending') data-tipe="{{ $nilai }}" data-konfirmasi="{{ $nilai === 'approved' ? 'Setujui' : 'Tolak' }} tim {{ $reg->nama_tim }}? Email pemberitahuan langsung dikirim." @endif>{{ $nama }}</button>
                        @endif
                    @endforeach
                </div>
                <p class="mt-3 text-xs text-gray-500">Approved dan Rejected langsung mengirim email ke ketua tim. Pending tidak mengirim email.</p>
                </div>
            </form>
        </dialog>
    @endforeach

    {{-- ===== DIALOG KONFIRMASI (pengganti confirm bawaan) ===== --}}
    <dialog id="dlg-konfirmasi" class="cfm" aria-labelledby="cfm-judul" aria-describedby="cfm-pesan">
        <div class="px-6 pb-6 pt-7 text-center">
            <div class="cfm-ikon" aria-hidden="true">
                <svg class="i-approved" width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <svg class="i-rejected" width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/></svg>
                <svg class="i-hapus" width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/></svg>
            </div>
            <h3 id="cfm-judul" class="text-lg font-bold text-gray-800"></h3>
            <p id="cfm-pesan" class="mt-2 text-sm leading-relaxed text-gray-500"></p>
            <div class="mt-6 flex gap-3">
                <button type="button" class="cfm-btn cfm-batal" data-cfm-batal>Batal</button>
                <button type="button" class="cfm-btn cfm-ok" data-cfm-ok></button>
            </div>
        </div>
    </dialog>

    <script>
        (function () {
            var dlgCfm = document.getElementById('dlg-konfirmasi');
            var teks = {
                approved: ['Setujui pendaftaran?', 'Ya, setujui'],
                rejected: ['Tolak pendaftaran?', 'Ya, tolak'],
                hapus:    ['Hapus tim?', 'Ya, hapus']
            };
            var tombolTertunda = null;
            var sudahKonfirmasi = false;

            document.addEventListener('click', function (e) {
                // Konfirmasi (approve / reject / hapus) lewat dialog kustom
                var k = e.target.closest('[data-konfirmasi]');
                if (k) {
                    if (sudahKonfirmasi) { sudahKonfirmasi = false; return; }
                    e.preventDefault();
                    var tipe = k.dataset.tipe || 'hapus';
                    var t = teks[tipe] || teks.hapus;
                    dlgCfm.className = 'cfm ' + tipe;
                    document.getElementById('cfm-judul').textContent = t[0];
                    document.getElementById('cfm-pesan').textContent = k.dataset.konfirmasi;
                    dlgCfm.querySelector('[data-cfm-ok]').textContent = t[1];
                    tombolTertunda = k;
                    dlgCfm.showModal();
                    return;
                }

                // Tombol di dalam dialog konfirmasi
                if (e.target.closest('[data-cfm-ok]')) {
                    var tombol = tombolTertunda;
                    dlgCfm.close();
                    tombolTertunda = null;
                    if (tombol && tombol.form) {
                        sudahKonfirmasi = true;
                        tombol.form.requestSubmit(tombol);
                    }
                    return;
                }
                if (e.target.closest('[data-cfm-batal]') || e.target === dlgCfm) {
                    dlgCfm.close();
                    tombolTertunda = null;
                    return;
                }

                // Lipat / buka panel status verifikasi (mobile)
                var lipat = e.target.closest('[data-lipat]');
                if (lipat) { lipat.closest('.st-form').classList.toggle('tutup'); return; }

                // Buka modal kelola
                var buka = e.target.closest('[data-modal]');
                if (buka) { document.getElementById(buka.dataset.modal).showModal(); return; }

                // Tutup modal kelola: tombol silang atau klik di luar kotak modal
                var dlg = e.target.closest('dialog');
                if (e.target.closest('[data-tutup]') || (e.target.tagName === 'DIALOG' && dlg === e.target)) {
                    (dlg || e.target).close();
                }
            });
        })();
    </script>
@endsection
