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
                                                @if ($b['lolos'] && $d['tuntas'])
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
                Menang = 3 poin, seri = 1, kalah = 0. Urutan: poin, selisih, {{ $sumo ? 'ronde menang' : 'gol masuk' }}, hasil pertemuan langsung, lalu nama tim.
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
@endsection
