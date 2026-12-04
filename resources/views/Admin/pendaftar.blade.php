@extends('Template.template')

@section('content')

    <div class="min-h-screen bg-gray-50 py-2 sm:p-6 lg:p-8">

        <!-- HEADER -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div>
                <h1 class="text-2xl font-bold text-gray-600">
                    Data Registrasi Tim
                </h1>
                <p class="text-sm text-gray-400 mt-1">
                    Daftar tim yang telah melakukan registrasi lomba robot.
                </p>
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
                        Semua Registrasi
                    </h2>
                    <p class="text-xs text-gray-400 mt-1">
                        Informasi peserta dan dokumen registrasi.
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

                        <input name="search" type="text" id="searchInput" placeholder="Cari nama tim..."
                            value="{{ request('search') }}"
                            class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400 transition">
                    </div>

                    <!-- Kategori yang sedang dipilih ikut terbawa saat mencari -->
                    @if (request()->filled('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif

                    <button type="submit"
                        class="flex-1 px-5 py-2.5 text-sm text-white bg-amber-500 hover:bg-amber-600 rounded-xl transition sm:flex-none">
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
                <a href="{{ url('pendaftar/export') . '?' . http_build_query(request()->only('search', 'kategori')) }}"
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

                <table id="tabelPendaftar" class="w-full min-w-[1800px] text-sm text-left">

                    <!-- TABLE HEAD -->
                    <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">

                        <tr>
                            <th class="border border-gray-300 px-6 py-4 font-semibold">No</th>
                            <th class="border border-gray-300 px-6 py-4 font-semibold">Nama Tim</th>
                            <th class="border border-gray-300 px-6 py-4 font-semibold">Kategori</th>
                            <th class="border border-gray-300 px-6 py-4 font-semibold">Email ketua tim</th>
                            <th class="border border-gray-300 px-6 py-4 font-semibold">No whatsapp ketua tim</th>
                            <th class="border border-gray-300 px-6 py-4 font-semibold">Anggota 1</th>
                            <th class="border border-gray-300 px-6 py-4 font-semibold">Anggota 2</th>
                            <th class="border border-gray-300 px-6 py-4 font-semibold">Anggota 3</th>
                            <th class="border border-gray-300 px-6 py-4 font-semibold">Identitas 1</th>
                            <th class="border border-gray-300 px-6 py-4 font-semibold">Identitas 2</th>
                            <th class="border border-gray-300 px-6 py-4 font-semibold">Identitas 3</th>
                            <th class="border border-gray-300 px-6 py-4 font-semibold text-center">Foto 1</th>
                            <th class="border border-gray-300 px-6 py-4 font-semibold text-center">Foto 2</th>
                            <th class="border border-gray-300 px-6 py-4 font-semibold text-center">Foto 3</th>
                            <th class="border border-gray-300 px-6 py-4 font-semibold text-center">Bukti Pembayaran</th>
                        </tr>

                    </thead>


                    <!-- TABLE BODY -->
                    <tbody id="tableBody">

                        @forelse ($registrasi as $reg)
                            <tr class="hover:bg-gray-50 transition">

                                <!-- NO -->
                                <td class="border border-gray-300 px-6 py-4 text-gray-400">
                                    {{ $registrasi->firstItem() + $loop->index }}
                                </td>


                                <!-- NAMA TIM -->
                                <td class="border border-gray-300 px-6 py-4">

                                    <div class="font-semibold  sm:text-xl text-teal-600 whitespace-nowrap">
                                        {{ $reg->nama_tim }}
                                    </div>


                                </td>


                                <!-- KATEGORI -->
                                <td class="border border-gray-300 px-6 py-4">

                                    <span @class([
                                        'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium whitespace-nowrap',
                                        'bg-red-50 text-red-700' => $reg->kategori === 'Robot Sumo',
                                        'bg-indigo-50 text-indigo-600' => $reg->kategori === 'Robot Soccer',
                                        'bg-gray-100 text-gray-600' => !in_array($reg->kategori, [
                                            'Robot Sumo',
                                            'Robot Soccer',
                                        ]),
                                    ])>
                                        {{ $reg->kategori }}
                                    </span>

                                </td>

                                 <!-- email -->
                                <td class="border border-gray-300 px-6 py-4 text-gray-600 whitespace-nowrap">
                                    {{ $reg->email_tim }}
                                </td>

                                 <!-- no wa -->
                                <td class="border border-gray-300 px-6 py-4 text-gray-600 whitespace-nowrap">
                                    {{ $reg->no_telpon }}
                                </td>


                                <!-- ANGGOTA 1 -->
                                <td class="border border-gray-300 px-6 py-4 text-gray-600 whitespace-nowrap">
                                    {{ $reg->anggota1 }}
                                </td>


                                <!-- ANGGOTA 2 -->
                                <td class="border border-gray-300 px-6 py-4 text-gray-600 whitespace-nowrap">
                                    {{ $reg->anggota2 }}
                                </td>

                                <!-- ANGGOTA 3 -->
                                <td class="border border-gray-300 px-6 py-4 text-gray-600 whitespace-nowrap">
                                    @if( $reg->anggota3 )
                                        {{ $reg->anggota3 }}
                                    @else
                                    <span class="text-xs text-gray-400">Tidak ada</span>
                                    @endif
                                </td>


                                <!-- IDENTITAS 1 -->
                                <td class="border border-gray-300 px-6 py-4 text-center">

                                    @if ($reg->identitas1)
                                        <a href="{{ asset('storage/' . $reg->identitas1) }}" target="_blank">

                                            <img src="{{ asset('storage/' . $reg->identitas1) }}" alt="Foto anggota 1"
                                                class="w-12 h-12 rounded-xl object-cover border border-gray-200 mx-auto hover:scale-110 transition cursor-pointer">

                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400">Tidak ada</span>
                                    @endif

                                </td>
                                <!-- IDENTITAS 2 -->
                                <td class="border border-gray-300 px-6 py-4 text-center">

                                    @if ($reg->identitas2)
                                        <a href="{{ asset('storage/' . $reg->identitas2) }}" target="_blank">

                                            <img src="{{ asset('storage/' . $reg->identitas2) }}" alt="Foto anggota 2"
                                                class="w-12 h-12 rounded-xl object-cover border border-gray-200 mx-auto hover:scale-110 transition cursor-pointer">

                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400">Tidak ada</span>
                                    @endif

                                </td>
                                <!-- IDENTITAS 3 -->
                                <td class="border border-gray-300 px-6 py-4 text-center">

                                    @if ($reg->identitas3)
                                        <a href="{{ asset('storage/' . $reg->identitas3) }}" target="_blank">

                                            <img src="{{ asset('storage/' . $reg->identitas3) }}" alt="Foto anggota 3"
                                                class="w-12 h-12 rounded-xl object-cover border border-gray-200 mx-auto hover:scale-110 transition cursor-pointer">

                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400">Tidak ada</span>
                                    @endif

                                </td>
                                <!-- FOTO 1 -->
                                <td class="border border-gray-300 px-6 py-4 text-center">

                                    @if ($reg->foto1)
                                        <a href="{{ asset('storage/' . $reg->foto1) }}" target="_blank">

                                            <img src="{{ asset('storage/' . $reg->foto1) }}" alt="Foto anggota 1"
                                                class="w-12 h-12 rounded-xl object-cover border border-gray-200 mx-auto hover:scale-110 transition cursor-pointer">

                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400">Tidak ada</span>
                                    @endif

                                </td>


                                <!-- FOTO 2 -->
                                <td class="border border-gray-300 px-6 py-4 text-center">

                                    @if ($reg->foto2)
                                        <a href="{{ asset('storage/' . $reg->foto2) }}" target="_blank">

                                            <img src="{{ asset('storage/' . $reg->foto2) }}" alt="Foto anggota 2"
                                                class="w-12 h-12 rounded-xl object-cover border border-gray-200 mx-auto hover:scale-110 transition cursor-pointer">

                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400">Tidak ada</span>
                                    @endif

                                </td>
                                <!-- FOTO 3 -->
                                <td class="border border-gray-300 px-6 py-4 text-center">

                                    @if ($reg->foto3)
                                        <a href="{{ asset('storage/' . $reg->foto3) }}" target="_blank">

                                            <img src="{{ asset('storage/' . $reg->foto3) }}" alt="Foto anggota 2"
                                                class="w-12 h-12 rounded-xl object-cover border border-gray-200 mx-auto hover:scale-110 transition cursor-pointer">

                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400">Tidak ada</span>
                                    @endif

                                </td>


                                <!-- BUKTI PEMBAYARAN -->
                                <td class="border border-gray-300 px-6 py-4 text-center">

                                    @if ($reg->bukti_pembayaran)
                                        <a href="{{ asset('storage/' . $reg->bukti_pembayaran) }}" target="_blank"
                                            class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-800 font-medium text-xs">

                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                    d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                    d="M14 2v6h6M8 13h8M8 17h8" />
                                            </svg>

                                            Lihat Bukti

                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400">Tidak ada</span>
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="15" class="border border-gray-300 px-6 py-12 text-center">

                                    <div class="flex flex-col items-center">

                                        <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                                d="M17 20h5v-2a4 4 0 0 0-5-3.87M9 20H2v-2a4 4 0 0 1 7.75-1.4M16 20v-2a4 4 0 0 0-8 0v2m8-10a4 4 0 1 1-8 0 4 4 0 0 1 8 0zm5-3a4 4 0 0 1 0 8" />
                                        </svg>

                                        <p class="font-semibold text-gray-600">
                                            {{ request()->filled('search') || request()->filled('kategori') ? 'Data tidak ditemukan' : 'Belum Ada Registrasi' }}
                                        </p>

                                        <p class="text-sm text-gray-400 mt-1">
                                            {{ request()->filled('search') || request()->filled('kategori') ? 'Coba kata kunci atau kategori lain.' : 'Data registrasi tim belum tersedia.' }}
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
                    Menampilkan {{ $registrasi->count() }} dari {{ $registrasi->total() }} data registrasi
                </p>

                <div class="mt-4">
                    {{ $registrasi->links() }}
                </div>

            </div>

        </div>

    </div>
@endsection
