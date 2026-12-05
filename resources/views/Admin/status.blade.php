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
        /* Dropdown status */
        .dd { position: relative; }
        .dd-btn { display: inline-flex; align-items: center; justify-content: space-between; gap: 10px; min-width: 150px;
                  padding: 9px 12px; background: #fff; border: 1px solid #d1d5db; border-radius: 10px; font-size: 14px;
                  color: #111827; cursor: pointer; transition: .15s; }
        .dd-btn:hover { border-color: #9ca3af; }
        .dd-btn[aria-expanded="true"] { border-color: #1f2937; box-shadow: 0 0 0 1px #1f2937; }
        .dd-btn svg { color: #6366f1; flex: none; transition: transform .15s; }
        .dd-btn[aria-expanded="true"] svg { transform: rotate(180deg); }
        .dd-menu { position: fixed; z-index: 60; background: #fff; border-radius: 10px; padding: 4px 0;
                   box-shadow: 0 10px 25px rgba(0,0,0,.18), 0 2px 6px rgba(0,0,0,.08); }
        .dd-menu[hidden] { display: none; }
        .dd-opt { display: flex; align-items: center; justify-content: space-between; gap: 16px; width: 100%;
                  padding: 11px 16px; font-size: 14px; color: #374151; text-align: left; background: #fff; border: 0; cursor: pointer; }
        .dd-opt:hover { background: #f3f4f6; }
        .dd-opt.is-on { background: #d4d4d8; color: #111827; }
        .btn-del { background: #ff0000; color: #9ca3af; border: 1px solid #e5e7eb; padding: 8px 10px !important; }
        .btn-del:hover { color: #dc2626; border-color: #fca5a5; background: #fef2f2; }
        .thumb { width: 44px; height: 44px; object-fit: cover; border-radius: 10px; border: 1px solid #e5e7eb; transition: .15s; }
        .thumb:hover { transform: scale(1.12); }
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
                <table id="tabelStatus" class="w-full min-w-[980px] text-sm text-left">
                    <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-5 py-4 font-semibold">No</th>
                            <th class="px-5 py-4 font-semibold">Nama Tim</th>
                            <th class="px-5 py-4 font-semibold">Kategori</th>
                            <th class="px-5 py-4 font-semibold">Ketua Tim</th>
                            <th class="px-5 py-4 font-semibold text-center">Bukti</th>
                            <th class="px-5 py-4 font-semibold">Status</th>
                            <th class="px-5 py-4 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($registrasi as $reg)
                            @php $wa = preg_replace('/\D/', '', (string) $reg->no_telpon); @endphp
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-5 py-4 text-gray-400">{{ $registrasi->firstItem() + $loop->index }}</td>

                                <!-- TIM -->
                                <td class="px-5 py-4">
                                    <div class="font-semibold  sm:text-xl text-teal-600 whitespace-nowrap">
                                        {{ $reg->nama_tim }}
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <span @class([
                                        'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium whitespace-nowrap',
                                        'bg-red-50 text-red-700' => $reg->kategori === 'Robot Sumo',
                                        'bg-indigo-50 text-indigo-600' => $reg->kategori === 'Robot Soccer',
                                    ])>{{ $reg->kategori }}</span>
                                </td>

                                <!-- KETUA -->
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <a href="https://wa.me/{{ $wa }}" target="_blank" class="text-gray-700 hover:text-emerald-600">{{ $reg->no_telpon }}</a>
                                    <div class="text-xs text-gray-400">{{ $reg->email_tim }}</div>
                                </td>

                                <!-- BUKTI -->
                                <td class="px-5 py-4 text-center">
                                    @if ($reg->bukti_pembayaran)
                                        <a href="{{ asset('storage/' . $reg->bukti_pembayaran) }}" target="_blank" title="Buka bukti pembayaran">
                                            <img src="{{ asset('storage/' . $reg->bukti_pembayaran) }}" alt="Bukti pembayaran {{ $reg->nama_tim }}" class="thumb mx-auto">
                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400">Tidak ada</span>
                                    @endif
                                </td>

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

                                <!-- AKSI -->
                                <td class="px-5 py-4">
                                    <div class="aksi flex flex-wrap items-center gap-2">
                                        <form action="{{ url('status/' . $reg->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <div class="dd">
                                                <button type="button" class="dd-btn" aria-haspopup="listbox" aria-expanded="false">
                                                    <span class="inline-flex items-center gap-2">
                                                        <span class="dot" style="background: {{ $kartu[$reg->status][1] ?? '#6b7280' }}"></span>
                                                        {{ ucfirst($reg->status) }}
                                                    </span>
                                                    <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M5 7l5 6 5-6H5z"/></svg>
                                                </button>
                                                <div class="dd-menu" role="listbox" hidden>
                                                    @foreach (['pending', 'approved', 'rejected'] as $s)
                                                        @if ($reg->status === $s)
                                                            <button type="button" role="option" aria-selected="true" class="dd-opt is-on">
                                                                {{ ucfirst($s) }}
                                                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                            </button>
                                                        @else
                                                            <button type="submit" name="status" value="{{ $s }}" role="option" aria-selected="false" class="dd-opt"
                                                                @if ($s !== 'pending') data-konfirmasi="{{ $s === 'approved' ? 'Setujui' : 'Tolak' }} tim {{ $reg->nama_tim }}? Email pemberitahuan langsung dikirim." @endif>
                                                                {{ ucfirst($s) }}
                                                            </button>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </form>

                                        <form action="{{ url('status/' . $reg->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-del" title="Hapus tim"
                                                data-konfirmasi="Hapus tim {{ $reg->nama_tim }} beserta semua filenya? Data tidak bisa dikembalikan.">
                                                <svg width="16" height="16" fill="white" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                        d="M4 7h16M10 11v6m4-6v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3" />
                                                </svg>
                                                <span class="sr-only">Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">Data tidak ditemukan</td>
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

    <script>
        (function () {
            function tutup(menu) {
                menu.hidden = true;
                menu.previousElementSibling.setAttribute('aria-expanded', 'false');
            }
            function tutupSemua() {
                document.querySelectorAll('.dd-menu:not([hidden])').forEach(tutup);
            }
            function buka(tombol, menu) {
                menu.hidden = false;
                tombol.setAttribute('aria-expanded', 'true');
                var r = tombol.getBoundingClientRect();
                menu.style.minWidth = r.width + 'px';
                menu.style.left = r.left + 'px';
                // Buka ke atas kalau di bawah tidak cukup tempat
                var tinggi = menu.offsetHeight;
                var atas = (r.bottom + 4 + tinggi > window.innerHeight) ? r.top - tinggi - 4 : r.bottom + 4;
                menu.style.top = Math.max(4, atas) + 'px';
            }

            document.addEventListener('click', function (e) {
                // Konfirmasi sebelum approve / reject / hapus
                var k = e.target.closest('[data-konfirmasi]');
                if (k && !confirm(k.dataset.konfirmasi)) e.preventDefault();

                var tombol = e.target.closest('.dd-btn');
                var menuAktif = tombol ? tombol.nextElementSibling : null;
                document.querySelectorAll('.dd-menu:not([hidden])').forEach(function (m) {
                    if (m !== menuAktif) tutup(m);
                });
                if (tombol) {
                    menuAktif.hidden ? buka(tombol, menuAktif) : tutup(menuAktif);
                } else if (e.target.closest('.dd-menu')) {
                    tutupSemua();
                }
            });

            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutupSemua(); });
            window.addEventListener('scroll', tutupSemua, true);
            window.addEventListener('resize', tutupSemua);
        })();
    </script>
@endsection
