@extends('wasit.layout')

@section('judul', 'Pertandingan Saya')

@section('isi')
    @php
        $bulan = fn ($tgl) => \Carbon\Carbon::parse($tgl, 'Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y');
        $status = ['scheduled' => ['Terjadwal', 'bg-gray-100 text-gray-600'], 'live' => ['Berlangsung', 'bg-red-50 text-red-700'], 'finished' => ['Selesai', 'bg-emerald-50 text-emerald-700']];
        $tab = ['semua' => 'Semua', 'hari-ini' => 'Hari ini', 'mendatang' => 'Mendatang', 'selesai' => 'Selesai'];
    @endphp

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-700">Halo, {{ $wasit->nama }}</h1>
        <p class="mt-1 text-sm text-gray-400">Pertandingan yang ditugaskan kepadamu. Tombol <strong>Mulai</strong> aktif {{ $menitMulai }} menit sebelum jadwal.</p>
    </div>

    <div class="mb-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
        @foreach ([['Total tugas', $hitung['total'], '#6b7280'], ['Hari ini', $hitung['hariIni'], '#f59e0b'], ['Berlangsung', $hitung['live'], '#dc2626'], ['Selesai', $hitung['selesai'], '#059669']] as [$l, $n, $w])
            <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
                <div class="flex items-center gap-2 text-sm text-gray-500"><span class="inline-block h-2 w-2 rounded-full" style="background: {{ $w }}"></span>{{ $l }}</div>
                <div class="mt-2 text-3xl font-bold text-gray-700">{{ $n }}</div>
            </div>
        @endforeach
    </div>

    {{-- Laga berikutnya / sedang berlangsung --}}
    @if ($berikut)
        @php $wibB = $berikut->jadwal?->copy()->timezone('Asia/Jakarta'); @endphp
        <div class="mb-6 overflow-hidden rounded-2xl border-2 border-amber-300 bg-gradient-to-br from-amber-50 to-white p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-widest text-amber-600">{{ $berikut->status === 'live' ? 'Sedang berlangsung' : 'Pertandingan berikutnya' }}</p>
            <div class="mt-3 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xl font-bold text-gray-800 sm:text-2xl">{{ $berikut->timA?->nama_tim }} <span class="mx-1 text-gray-400">vs</span> {{ $berikut->timB?->nama_tim }}</p>
                    <p class="mt-1 text-sm text-gray-500">{{ $berikut->kategori }} &middot; {{ $berikut->grup ? 'Grup ' . $berikut->grup->nama . ' · Ronde ' . $berikut->ronde : strtoupper($berikut->tahap) }}</p>
                </div>
                @if ($wibB)
                    <div class="text-right">
                        <p class="text-3xl font-extrabold text-amber-600">{{ $wibB->format('H.i') }}</p>
                        <p class="text-xs text-gray-500">{{ $wibB->locale('id')->translatedFormat('d M Y') }} WIB</p>
                    </div>
                @endif
            </div>
            @if ($berikut->status === 'live')
                <a href="{{ url('wasit/pertandingan/' . $berikut->id) }}" class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-red-700 sm:w-auto">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-white"></span> Lanjutkan &middot; input skor
                </a>
            @endif
        </div>
    @endif

    <div class="mb-5 flex flex-wrap gap-2">
        @foreach ($tab as $key => $nama)
            <a href="{{ url('wasit' . ($key === 'semua' ? '' : '?filter=' . $key)) }}"
                @class([
                    'rounded-xl border px-4 py-2 text-sm font-semibold transition',
                    'border-amber-500 bg-amber-500 text-white shadow' => $filter === $key,
                    'border-gray-200 bg-white text-gray-600 hover:border-amber-400 hover:text-amber-700' => $filter !== $key,
                ])>{{ $nama }}</a>
        @endforeach
    </div>

    @forelse ($perHari as $tgl => $daftar)
        <section class="mb-6">
            <h2 class="mb-3 flex items-center gap-2 text-sm font-bold uppercase tracking-wider text-gray-500">
                {{ $tgl === 'tanpa' ? 'Waktu belum ditentukan' : $bulan($tgl) }}
                @if ($tgl === $hariIni) <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs text-amber-700">Hari ini</span> @endif
            </h2>

            <div class="space-y-3">
                @foreach ($daftar as $m)
                    @php
                        $wib = $m->jadwal?->copy()->timezone('Asia/Jakarta');
                        [$stLabel, $stKelas] = $status[$m->status] ?? [$m->status, 'bg-gray-100 text-gray-600'];
                        $buka = $m->jadwal?->copy()->subMinutes($menitMulai);
                        $bolehMulai = $m->status === 'scheduled' && (! $buka || now()->gte($buka));
                    @endphp
                    <article @class(['rounded-2xl border bg-white p-4 shadow-sm', 'border-red-300 ring-2 ring-red-100' => $m->status === 'live', 'border-gray-200' => $m->status !== 'live'])>
                        <div class="flex gap-4">
                            <div class="w-16 shrink-0 border-r border-gray-100 pr-4 text-center">
                                <p class="text-xl font-extrabold text-gray-800">{{ $wib ? $wib->format('H.i') : '--.--' }}</p>
                                <p class="text-[11px] font-semibold uppercase text-gray-400">WIB</p>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="font-bold text-gray-800">{{ $m->timA?->nama_tim }} <span class="mx-1 font-normal text-gray-400">vs</span> {{ $m->timB?->nama_tim }}</p>
                                <div class="mt-2 flex flex-wrap items-center gap-2 text-xs">
                                    <span @class(['rounded-full px-2.5 py-1 font-semibold', 'bg-red-50 text-red-700' => $m->kategori === 'Robot Sumo', 'bg-indigo-50 text-indigo-600' => $m->kategori === 'Robot Soccer'])>{{ $m->kategori }}</span>
                                    <span class="rounded-full bg-amber-50 px-2.5 py-1 font-semibold text-amber-700">{{ $m->grup ? 'Grup ' . $m->grup->nama . ' · Ronde ' . $m->ronde : strtoupper($m->tahap) }}</span>
                                    <span class="rounded-full px-2.5 py-1 font-semibold {{ $stKelas }}">{{ $stLabel }}</span>
                                </div>
                            </div>
                            @if ($m->status === 'finished' && $m->skor_a !== null)
                                <div class="shrink-0 self-center text-right">
                                    <p class="text-2xl font-extrabold text-gray-800">{{ $m->skor_a }} - {{ $m->skor_b }}</p>
                                    <p class="text-[11px] font-semibold uppercase text-gray-400">Skor akhir</p>
                                </div>
                            @endif
                        </div>

                        {{-- Tombol aksi --}}
                        <div class="mt-4 border-t border-gray-100 pt-3">
                            @if ($m->status === 'live')
                                <a href="{{ url('wasit/pertandingan/' . $m->id) }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-red-700 sm:w-auto">
                                    <span class="h-2 w-2 animate-pulse rounded-full bg-white"></span> Lanjutkan &middot; input skor
                                </a>
                            @elseif ($m->status === 'scheduled' && $bolehMulai)
                                <form action="{{ url('wasit/pertandingan/' . $m->id . '/mulai') }}" method="POST">
                                    @csrf
                                    <button type="submit" data-mulai data-judul="{{ $m->timA?->nama_tim }} vs {{ $m->timB?->nama_tim }}"
                                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-amber-500 px-5 py-3 text-sm font-bold text-white transition hover:bg-amber-600 sm:w-auto">
                                        &#9654; Mulai pertandingan
                                    </button>
                                </form>
                            @elseif ($m->status === 'scheduled')
                                <p class="text-sm text-gray-400">Tombol mulai aktif pukul <strong class="text-gray-600">{{ $buka ? $buka->timezone('Asia/Jakarta')->format('H.i') : '-' }} WIB</strong></p>
                            @else
                                <a href="{{ url('wasit/pertandingan/' . $m->id) }}" class="text-sm font-semibold text-amber-600 underline">Lihat hasil</a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @empty
        <div class="rounded-2xl border border-gray-200 bg-white px-6 py-14 text-center shadow-sm">
            <p class="font-semibold text-gray-600">{{ $hitung['total'] === 0 ? 'Belum ada pertandingan yang ditugaskan kepadamu.' : 'Tidak ada pertandingan pada filter ini.' }}</p>
            <p class="mt-1 text-sm text-gray-400">{{ $hitung['total'] === 0 ? 'Admin akan menugaskan jadwal. Cek lagi nanti.' : 'Coba pilih filter lain.' }}</p>
        </div>
    @endforelse
@endsection

@push('skrip')
<script>
    // Konfirmasi sebelum mulai
    var lolos = false;
    document.addEventListener('click', function (e) {
        var b = e.target.closest('[data-mulai]');
        if (!b) return;
        if (lolos) { lolos = false; return; }
        e.preventDefault();
        Swal.fire({
            icon: 'question', title: 'Mulai pertandingan?',
            text: b.dataset.judul + '. Skor diset 0 - 0 dan pertandingan tercatat berlangsung.',
            showCancelButton: true, confirmButtonColor: '#f59e0b', cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, mulai', cancelButtonText: 'Batal', reverseButtons: true
        }).then(function (r) { if (r.isConfirmed) { lolos = true; b.form.requestSubmit(b); } });
    });
</script>
@endpush
