@extends('Template.template')

@section('content')

    <div class="min-h-screen bg-gray-50 py-2 sm:p-6 lg:p-8">

        <!-- HEADER -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div>
                <h1 class="text-2xl font-bold text-gray-600">
                    Data Peserta
                </h1>
                {{-- <p class="text-sm text-gray-400 mt-1">
                    Daftar tim yang telah melakukan registrasi lomba robot.
                </p> --}}
            </div>

            {{-- <div class="bg-indigo-50 text-indigo-600 px-4 py-2 rounded-xl text-sm font-semibold w-fit">
            Total Tim: {{ count($registrasi) }}
        </div> --}}

        </div>


        <!-- TABLE CARD -->
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

            <!-- TABLE HEADER -->
            <div
                class="p-4 sm:p-5 border-b border-gray-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div>
                    <h2 class="font-semibold text-gray-800">
                        Semua Peserta
                    </h2>
                    <p class="text-xs text-gray-400 mt-1">
                        Informasi Semua Peserta
                    </p>
                </div>

                <!-- SEARCH -->
                <form action="{{ url('pendaftar') }}" method="GET"
                    class="flex w-full flex-wrap items-center gap-2 md:w-auto">

                    <div class="relative w-full sm:w-auto sm:flex-1 md:w-64 md:flex-none">
                        <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7" stroke-width="2" />
                            <path d="m16 16 4 4" stroke-width="2" stroke-linecap="round" />
                        </svg>

                        <input name="search" type="text" id="searchInput" placeholder="Cari nama peserta atau tim..."
                            value="{{ request('search') }}"
                            class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400 transition">
                    </div>

                    <!-- Kategori yang sedang dipilih ikut terbawa saat mencari -->
                    @if (request()->filled('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif

                    <button type="submit"
                        class="flex-1 px-5 py-2.5 text-sm text-white bg-red-500 hover:bg-red-600 rounded-xl transition sm:flex-none">
                        Search
                    </button>

                    @if (request()->filled('search'))
                        <a href="{{ request()->fullUrlWithQuery(['search' => null, 'page' => null]) }}"
                            class="flex-1 px-4 py-2.5 text-sm text-center text-gray-600 border border-gray-200 hover:bg-gray-50 rounded-xl transition sm:flex-none">
                            Reset
                        </a>
                    @endif

                </form>

            </div>


            <!-- MENU KATEGORI & EXPORT -->
            <div
                class="px-4 sm:px-5 py-3 border-b border-gray-100 flex flex-col md:flex-row md:items-center md:justify-between gap-3">

                <!-- Filter kategori: sekali klik langsung tersaring -->
                <nav aria-label="Filter kategori"
                    class="grid w-full grid-cols-3 gap-1 rounded-xl bg-gray-100 p-1 md:flex md:w-fit">
                    @foreach (['' => 'Semua', 'Robot Sumo' => 'Sumo', 'Robot Soccer' => 'Soccer'] as $value => $label)
                        <a href="{{ request()->fullUrlWithQuery(['kategori' => $value ?: null, 'page' => null]) }}"
                            @class([
                                'min-w-0 truncate rounded-lg px-1 py-2 text-center text-xs font-medium transition sm:text-sm md:px-5',
                                'bg-white text-gray-900 shadow-sm' =>
                                    (string) request('kategori') === $value,
                                'text-gray-500 hover:text-gray-800' =>
                                    (string) request('kategori') !== $value,
                            ])>
                            @if ($value)
                                <span class="hidden sm:inline">Robot </span>
                            @endif{{ $label }}
                        </a>
                    @endforeach
                </nav>

                <!-- Export mengikuti pencarian dan kategori yang sedang tampil -->
                <a href="{{ url('peserta/export') . '?' . http_build_query(request()->only('search', 'kategori')) }}"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl whitespace-nowrap transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" />
                    </svg>
                    Export Excel
                </a>

            </div>


            <!-- RESPONSIVE TABLE -->
            <div class="overflow-x-auto">

                <table class="w-full min-w-[900px] border-collapse border border-gray-300 text-sm text-left">

                    <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="border border-gray-300 px-6 py-4 font-semibold">No</th>
                            <th class="border border-gray-300 px-6 py-4 font-semibold">Nama</th>
                            <th class="border border-gray-300 px-6 py-4 font-semibold">Kategori</th>
                            <th class="border border-gray-300 px-6 py-4 font-semibold">Tim</th>
                            <th class="border border-gray-300 px-6 py-4 font-semibold text-center">Identitas</th>
                            <th class="border border-gray-300 px-6 py-4 font-semibold text-center">Foto</th>
                            <th class="border border-gray-300 px-6 py-4 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="tableBody">

                        @forelse ($peserta as $p)
                            @php
                                $pdf = $p->identitas && strtolower(pathinfo($p->identitas, PATHINFO_EXTENSION)) === 'pdf';
                            @endphp
                            <tr class="hover:bg-gray-50 transition">

                                <!-- NO -->
                                <td class="border border-gray-300 px-6 py-4 text-gray-400">
                                    {{ $peserta->firstItem() + $loop->index }}
                                </td>

                                <!-- NAMA -->
                                <td class="border border-gray-300 px-6 py-4 font-semibold text-gray-800 whitespace-nowrap">
                                    {{ $p->nama }}
                                </td>

                                <!-- KATEGORI -->
                                <td class="border border-gray-300 px-6 py-4">
                                    <span @class([
                                        'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium whitespace-nowrap',
                                        'bg-red-50 text-red-700' => $p->kategori === 'Robot Sumo',
                                        'bg-indigo-50 text-indigo-600' => $p->kategori === 'Robot Soccer',
                                        'bg-gray-100 text-gray-600' => !in_array($p->kategori, ['Robot Sumo', 'Robot Soccer']),
                                    ])>{{ $p->kategori }}</span>
                                </td>

                                <!-- TIM -->
                                <td class="border border-gray-300 px-6 py-4 font-semibold text-teal-600 whitespace-nowrap">
                                    {{ $p->tim }}
                                </td>

                                <!-- IDENTITAS -->
                                <td class="border border-gray-300 px-6 py-4 text-center">
                                    @if (! $p->identitas)
                                        <span class="text-gray-400">-</span>
                                    @elseif ($pdf)
                                        <a href="{{ asset('storage/' . $p->identitas) }}" target="_blank"
                                            class="text-xs font-medium text-indigo-600 underline hover:text-indigo-800">Buka PDF</a>
                                    @else
                                        <a href="{{ asset('storage/' . $p->identitas) }}" target="_blank" title="Buka kartu identitas">
                                            <img src="{{ asset('storage/' . $p->identitas) }}" alt="Identitas {{ $p->nama }}"
                                                class="w-12 h-12 rounded-xl object-cover border border-gray-200 mx-auto hover:scale-110 transition">
                                        </a>
                                    @endif
                                </td>

                                <!-- FOTO -->
                                <td class="border border-gray-300 px-6 py-4 text-center">
                                    @if ($p->foto)
                                        <a href="{{ asset('storage/' . $p->foto) }}" target="_blank" title="Buka pas foto">
                                            <img src="{{ asset('storage/' . $p->foto) }}" alt="Foto {{ $p->nama }}"
                                                class="w-12 h-12 rounded-xl object-cover border border-gray-200 mx-auto hover:scale-110 transition">
                                        </a>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                <!-- AKSI -->
                                <td class="border border-gray-300 px-6 py-4 text-center">
                                    <button type="button"
                                        class="btn-detail px-4 py-2 text-xs font-semibold text-amber-700 bg-amber-50 hover:bg-amber-100 rounded-lg transition"
                                        data-nama="{{ $p->nama }}"
                                        data-tim="{{ $p->tim }}"
                                        data-kategori="{{ $p->kategori }}"
                                        data-email="{{ $p->email }}"
                                        data-wa="{{ preg_replace('/\D/', '', (string) $p->wa) }}"
                                        data-telepon="{{ $p->wa }}"
                                        data-identitas="{{ $p->identitas && ! $pdf ? asset('storage/' . $p->identitas) : '' }}"
                                        data-identitas-pdf="{{ $pdf ? asset('storage/' . $p->identitas) : '' }}"
                                        data-foto="{{ $p->foto ? asset('storage/' . $p->foto) : '' }}">
                                        Detail
                                    </button>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="border border-gray-300 px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                                d="M17 20h5v-2a4 4 0 0 0-5-3.87M9 20H2v-2a4 4 0 0 1 7.75-1.4M16 20v-2a4 4 0 0 0-8 0v2m8-10a4 4 0 1 1-8 0 4 4 0 0 1 8 0zm5-3a4 4 0 0 1 0 8" />
                                        </svg>
                                        <p class="font-semibold text-gray-600">
                                            {{ request()->filled('search') || request()->filled('kategori') ? 'Data tidak ditemukan' : 'Belum Ada Peserta' }}
                                        </p>
                                        <p class="text-sm text-gray-400 mt-1">
                                            {{ request()->filled('search') || request()->filled('kategori') ? 'Coba kata kunci atau kategori lain.' : 'Data peserta belum tersedia.' }}
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>


            <!-- FOOTER -->
            <div class="px-5 py-4 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-2">

                <p class="text-xs text-gray-400">
                    Menampilkan {{ $peserta->count() }} dari {{ $peserta->total() }} peserta
                </p>

                <div class="mt-4">
                    {{ $peserta->links() }}
                </div>

            </div>

        </div>

    </div>

    <!-- DETAIL PESERTA -->
    <dialog id="dialogDetail" class="w-[calc(100%-2rem)] max-w-lg rounded-2xl p-0 shadow-2xl backdrop:bg-black/50">
        <div class="flex items-start justify-between gap-4 border-b border-gray-100 px-5 py-4">
            <div class="min-w-0">
                <h3 id="dNama" class="truncate text-lg font-bold text-gray-800"></h3>
                <p class="mt-1 text-sm text-gray-500"><span id="dTim" class="font-semibold text-teal-600"></span> &middot; <span id="dKategori"></span></p>
            </div>
            <button type="button" id="dTutup" aria-label="Tutup" class="text-3xl leading-none text-gray-400 hover:text-gray-700">&times;</button>
        </div>

        <div class="grid grid-cols-2 gap-4 px-5 py-5">
            <figure>
                <figcaption class="mb-2 text-xs font-semibold uppercase tracking-wider text-gray-500">Identitas</figcaption>
                <a id="dIdentitasLink" href="#" target="_blank" class="block">
                    <img id="dIdentitas" alt="Kartu identitas" class="h-40 w-full rounded-xl border border-gray-200 object-cover">
                </a>
                <a id="dIdentitasPdf" href="#" target="_blank" class="hidden text-sm font-medium text-indigo-600 underline">Buka PDF</a>
                <span id="dIdentitasKosong" class="hidden text-sm text-gray-400">Tidak ada</span>
            </figure>
            <figure>
                <figcaption class="mb-2 text-xs font-semibold uppercase tracking-wider text-gray-500">Pas foto</figcaption>
                <a id="dFotoLink" href="#" target="_blank" class="block">
                    <img id="dFoto" alt="Pas foto" class="h-40 w-full rounded-xl border border-gray-200 object-cover">
                </a>
                <span id="dFotoKosong" class="hidden text-sm text-gray-400">Tidak ada</span>
            </figure>
        </div>

        <div class="border-t border-gray-100 px-5 py-4 text-sm">
            <p class="mb-1 text-xs font-semibold uppercase tracking-wider text-gray-500">Kontak ketua tim</p>
            <a id="dWa" href="#" target="_blank" class="font-medium text-gray-800 hover:text-emerald-600"></a>
            <p id="dEmail" class="text-gray-500"></p>
        </div>
    </dialog>

    <script>
        (function () {
            var dlg = document.getElementById('dialogDetail');
            var $ = function (id) { return document.getElementById(id); };

            function gambar(imgId, linkId, kosongId, url) {
                var ada = !!url;
                $(imgId).src = ada ? url : '';
                $(linkId).href = ada ? url : '#';
                $(linkId).classList.toggle('hidden', !ada);
                $(kosongId).classList.toggle('hidden', ada);
            }

            document.addEventListener('click', function (e) {
                var tombol = e.target.closest('.btn-detail');
                if (tombol) {
                    var d = tombol.dataset;
                    $('dNama').textContent = d.nama;
                    $('dTim').textContent = d.tim;
                    $('dKategori').textContent = d.kategori;
                    $('dEmail').textContent = d.email;
                    $('dWa').textContent = d.telepon;
                    $('dWa').href = 'https://wa.me/' + d.wa;

                    gambar('dIdentitas', 'dIdentitasLink', 'dIdentitasKosong', d.identitas);
                    // PDF: tampil sebagai tautan, bukan gambar
                    if (d.identitasPdf) {
                        $('dIdentitasPdf').href = d.identitasPdf;
                        $('dIdentitasPdf').classList.remove('hidden');
                        $('dIdentitasKosong').classList.add('hidden');
                    } else {
                        $('dIdentitasPdf').classList.add('hidden');
                    }
                    gambar('dFoto', 'dFotoLink', 'dFotoKosong', d.foto);

                    dlg.showModal();
                } else if (e.target === dlg || e.target.closest('#dTutup')) {
                    dlg.close();
                }
            });
        })();
    </script>

     @include('Admin.pratinjau-berkas')
@endsection
