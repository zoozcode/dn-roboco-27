@extends('wasit.layout')

@section('judul', 'Pertandingan Saya')

@section('isi')
    @php
        $bulan = fn ($tgl) => \Carbon\Carbon::parse($tgl, 'Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y');
        $status = ['scheduled' => ['Terjadwal', 'bg-gray-100 text-gray-600'], 'live' => ['Berlangsung', 'bg-red-50 text-red-700'], 'finished' => ['Selesai', 'bg-emerald-50 text-emerald-700']];
        $tab = ['semua' => 'Semua', 'hari-ini' => 'Hari ini', 'mendatang' => 'Mendatang', 'selesai' => 'Selesai'];
    @endphp

    {{-- HERO + RINGKASAN --}}
    <div class="relative mb-6 overflow-hidden rounded-3xl bg-gradient-to-br from-amber-400 via-amber-500 to-orange-600 p-5 text-white shadow-lg sm:p-7">
        <span class="pointer-events-none absolute -right-10 -top-12 h-44 w-44 rounded-full bg-white/10" aria-hidden="true"></span>
        <span class="pointer-events-none absolute right-6 top-10 h-24 w-24 rounded-full border-[10px] border-white/10" aria-hidden="true"></span>
        <div class="relative">
            <h1 class="text-2xl font-bold sm:text-3xl">Halo, {{ $wasit->nama }}</h1>
            <p class="mt-1 max-w-md text-sm text-white/85">Pertandingan yang ditugaskan kepadamu. Tombol <strong class="text-white">Mulai</strong> aktif {{ $menitMulai }} menit sebelum jadwal.</p>

            <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach ([['Total tugas', $hitung['total']], ['Hari ini', $hitung['hariIni']], ['Berlangsung', $hitung['live']], ['Selesai', $hitung['selesai']]] as [$l, $n])
                    <div class="rounded-2xl border border-white/25 bg-white/15 p-4 backdrop-blur-sm">
                        <div class="flex items-center gap-2 text-xs font-medium text-white/85 sm:text-sm">
                            @if ($l === 'Berlangsung' && $n > 0) <span class="denyut h-2 w-2 rounded-full bg-white"></span> @endif {{ $l }}
                        </div>
                        <div class="num mt-1.5 text-3xl font-bold">{{ $n }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Laga berikutnya / sedang berlangsung --}}
    @if ($berikut)
        @php
            $wibB = $berikut->jadwal?->copy()->timezone('Asia/Jakarta');
            $liveB = $berikut->status === 'live';
        @endphp
        <div class="mb-7 overflow-hidden rounded-3xl bg-gradient-to-br from-gray-900 to-slate-800 p-5 text-white shadow-lg sm:p-6">
            <div class="flex items-center justify-between gap-3 text-[11px] font-bold uppercase tracking-[.18em]">
                <span class="flex items-center gap-2 {{ $liveB ? 'text-red-400' : 'text-amber-400' }}">
                    <span @class(['h-2 w-2 rounded-full', 'denyut bg-red-500' => $liveB, 'bg-amber-400' => ! $liveB])></span>
                    {{ $liveB ? 'Sedang berlangsung' : 'Pertandingan berikutnya' }}
                </span>
                @if ($wibB) <span class="font-medium normal-case tracking-normal text-white/50">{{ $wibB->locale('id')->translatedFormat('d M Y') }}</span> @endif
            </div>

            <div class="mt-5 flex items-center gap-3">
                <p class="min-w-0 flex-1 break-words text-center text-base font-bold leading-snug sm:text-xl min-[1300px]:text-3xl">{{ ($berikut->timA?->nama_tim ?? 'Menunggu') }}</p>
                <div class="shrink-0 text-center">
                    @if ($liveB)
                        <p class="num text-4xl font-bold leading-none min-[1300px]:text-6xl"><span class="text-red-400">{{ (int) $berikut->skor_a }}</span><span class="mx-1 text-white/30">:</span><span class="text-white">{{ (int) $berikut->skor_b }}</span></p>
                        @if ($berikut->tb_jenis === 'penalti') <p class="num mt-1.5 text-xs font-bold uppercase tracking-wider text-amber-300">{{ $berikut->singkatTiebreak() }}</p> @endif
                        <p class="mt-1.5 text-[10px] font-semibold uppercase tracking-[.2em] text-white/45">Skor</p>
                    @else
                        <p class="num text-4xl font-bold leading-none text-amber-400 min-[1300px]:text-6xl">{{ $wibB ? $wibB->format('H.i') : '--.--' }}</p>
                        <p class="mt-1.5 text-[10px] font-semibold uppercase tracking-[.2em] text-white/45">WIB</p>
                    @endif
                </div>
                <p class="min-w-0 flex-1 break-words text-center text-base font-bold leading-snug sm:text-xl min-[1300px]:text-3xl">{{ ($berikut->timB?->nama_tim ?? 'Menunggu') }}</p>
            </div>

            <p class="mt-4 text-center text-xs text-white/50">{{ $berikut->kategori }} &middot; {{ $berikut->grup ? 'Grup ' . $berikut->grup->nama . ($berikut->penentu ? ' · Laga penentu' : ' · Ronde ' . $berikut->ronde) : $berikut->labelTahap() }}</p>

            @if ($liveB)
                <a href="{{ url('wasit/pertandingan/' . $berikut->id) }}" class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-red-700">
                    <span class="h-2 w-2 rounded-full bg-white"></span> Lanjutkan &middot; input skor
                </a>
            @endif
        </div>
    @endif

    {{-- FILTER --}}
    <div class="no-scrollbar mb-6 flex gap-1 overflow-x-auto rounded-2xl bg-gray-100 p-1.5">
        @foreach ($tab as $key => $nama)
            <a href="{{ url('wasit' . ($key === 'semua' ? '' : '?filter=' . $key)) }}"
                @class([
                    'flex-1 shrink-0 whitespace-nowrap rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition',
                    'bg-amber-500 text-white shadow' => $filter === $key,
                    'text-gray-500 hover:text-gray-800' => $filter !== $key,
                ])>{{ $nama }}</a>
        @endforeach
    </div>

    @forelse ($perHari as $tgl => $daftar)
        <section class="mb-7">
            <h2 class="mb-3 flex flex-wrap items-center gap-2.5 text-xs font-bold uppercase tracking-wider text-gray-500">
                <span class="h-0.5 w-5 rounded bg-amber-400"></span>
                {{ $tgl === 'tanpa' ? 'Waktu belum ditentukan' : $bulan($tgl) }}
                @if ($tgl === $hariIni) <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] text-amber-700">Hari ini</span> @endif
            </h2>

            <div class="space-y-3 min-[1300px]:grid min-[1300px]:grid-cols-2 min-[1300px]:gap-4 min-[1300px]:space-y-0">
                @foreach ($daftar as $m)
                    @php
                        $wib = $m->jadwal?->copy()->timezone('Asia/Jakarta');
                        [$stLabel, $stKelas] = $status[$m->status] ?? [$m->status, 'bg-gray-100 text-gray-600'];
                        $buka = $m->jadwal?->copy()->subMinutes($menitMulai);
                        $bolehMulai = $m->status === 'scheduled' && $m->tim_a_id && $m->tim_b_id && (! $buka || now()->gte($buka));
                    @endphp
                    <article @class(['overflow-hidden rounded-2xl border bg-white shadow-sm', 'border-red-300 ring-2 ring-red-100' => $m->status === 'live', 'border-gray-200' => $m->status !== 'live'])>
                        <div class="p-4">
                            <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
                                <span @class(['rounded-full px-2.5 py-1 font-semibold', 'bg-red-50 text-red-600' => $m->kategori === 'Robot Sumo', 'bg-indigo-50 text-indigo-600' => $m->kategori === 'Robot Soccer'])>{{ $m->kategori }}</span>
                                <span class="rounded-full bg-amber-50 px-2.5 py-1 font-semibold text-amber-700">{{ $m->grup ? 'Grup ' . $m->grup->nama . ($m->penentu ? ' · Laga penentu' : ' · Ronde ' . $m->ronde) : $m->labelTahap() }}</span>
                                @if ($m->arena) <span class="rounded-full bg-gray-900 px-2.5 py-1 font-bold text-amber-300">{{ $m->arena }}</span> @endif
                                <span class="ml-auto inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 font-semibold {{ $stKelas }}">
                                    @if ($m->status === 'live') <span class="denyut h-1.5 w-1.5 rounded-full bg-red-600"></span> @endif {{ $stLabel }}
                                </span>
                            </div>

                            <div class="mt-4 flex items-center gap-3">
                                <p class="min-w-0 flex-1 break-words text-center text-sm font-bold leading-snug text-gray-900 sm:text-base">{{ ($m->timA?->nama_tim ?? 'Menunggu') }}</p>

                                @if ($m->status === 'finished' && $m->skor_a !== null)
                                    <div class="shrink-0 rounded-xl bg-gray-900 px-4 py-2 text-center">
                                        <p class="num text-2xl font-bold leading-none text-white">{{ $m->skor_a }}<span class="mx-1.5 text-white/35">:</span>{{ $m->skor_b }}</p>
                                        @if ($m->tb_jenis === 'penalti') <p class="num mt-1.5 text-[11px] font-bold uppercase tracking-wider text-amber-300">{{ $m->singkatTiebreak() }}</p> @endif
                                    </div>
                                @elseif ($m->status === 'live')
                                    <div class="shrink-0 rounded-xl bg-red-600 px-4 py-2 text-center shadow">
                                        <p class="num text-2xl font-bold leading-none text-white">{{ (int) $m->skor_a }}<span class="mx-1.5 text-white/50">:</span>{{ (int) $m->skor_b }}</p>
                                        @if ($m->tb_jenis === 'penalti') <p class="num mt-1.5 text-[11px] font-bold uppercase tracking-wider text-amber-300">{{ $m->singkatTiebreak() }}</p> @endif
                                    </div>
                                @else
                                    <div class="shrink-0 rounded-xl border border-gray-200 bg-gray-50 px-4 py-2 text-center">
                                        <p class="num text-2xl font-bold leading-none text-gray-800">{{ $wib ? $wib->format('H.i') : '--.--' }}</p>
                                    </div>
                                @endif

                                <p class="min-w-0 flex-1 break-words text-center text-sm font-bold leading-snug text-gray-900 sm:text-base">{{ ($m->timB?->nama_tim ?? 'Menunggu') }}</p>
                            </div>

                            <p @class(['mt-2 text-center text-[10px] font-semibold uppercase tracking-[.2em]', 'text-red-500' => $m->status === 'live', 'text-gray-400' => $m->status !== 'live'])>
                                {{ $m->status === 'finished' ? 'Skor akhir' . ($m->tb_jenis ? ' · ' . $m->ringkasTiebreak() : '') : ($m->status === 'live' ? 'Live' . ($m->tb_jenis ? ' · ' . $m->ringkasTiebreak() : '') : 'WIB') }}
                            </p>
                        </div>

                        {{-- Aksi --}}
                        <div class="border-t border-gray-100 bg-gray-50/60 px-4 py-3">
                            @if ($m->status === 'live')
                                <p class="mb-2.5 text-xs text-gray-500">Jadwal <strong class="text-gray-700">{{ $wib ? $wib->format('H.i') . ' WIB' : '-' }}</strong></p>
                                <a href="{{ url('wasit/pertandingan/' . $m->id) }}" class="flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-red-700">
                                    <span class="h-2 w-2 rounded-full bg-white"></span> Lanjutkan &middot; input skor
                                </a>
                            @elseif ($m->status === 'scheduled' && $bolehMulai)
                                <p class="mb-2.5 text-xs text-gray-500">Sudah bisa dimulai</p>
                                <form action="{{ url('wasit/pertandingan/' . $m->id . '/mulai') }}" method="POST">
                                    @csrf
                                    <button type="submit" data-mulai data-judul="{{ ($m->timA?->nama_tim ?? 'Menunggu') }} vs {{ ($m->timB?->nama_tim ?? 'Menunggu') }}"
                                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-amber-500 px-5 py-3 text-sm font-bold text-white transition hover:bg-amber-600">
                                        &#9654; Mulai pertandingan
                                    </button>
                                </form>
                            @elseif ($m->status === 'scheduled' && (! $m->tim_a_id || ! $m->tim_b_id))
                                <p class="text-xs text-gray-500">Menunggu hasil pertandingan babak sebelumnya</p>
                            @elseif ($m->status === 'scheduled')
                                <p class="text-xs text-gray-500">Tombol mulai aktif pukul <strong class="text-gray-700">{{ $buka ? $buka->timezone('Asia/Jakarta')->format('H.i') : '-' }} WIB</strong></p>
                            @else
                                <div class="flex items-center justify-between gap-3">
                                    <p class="text-xs text-gray-500">Jadwal <strong class="text-gray-700">{{ $wib ? $wib->format('H.i') . ' WIB' : '-' }}</strong></p>
                                    <a href="{{ url('wasit/pertandingan/' . $m->id) }}" class="text-sm font-semibold text-amber-600 hover:underline">Lihat hasil &rarr;</a>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @empty
        <div class="rounded-3xl border border-dashed border-gray-300 bg-white px-6 py-14 text-center">
            <p class="font-semibold text-gray-700">{{ $hitung['total'] === 0 ? 'Belum ada pertandingan yang ditugaskan kepadamu.' : 'Tidak ada pertandingan pada filter ini.' }}</p>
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
