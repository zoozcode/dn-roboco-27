@extends('Template.template')

@section('content')
    <style>
        .tab-kat { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 12px; font-size: 14px; font-weight: 600; border: 1px solid #e5e7eb; background: #fff; color: #4b5563; transition: all .15s; }
        .tab-kat:hover { border-color: #f59e0b; color: #b45309; }
        .tab-kat.aktif { background: #f59e0b; border-color: #f59e0b; color: #fff; box-shadow: 0 4px 12px rgba(245,158,11,.3); }
        .swal2-container { z-index: 99999; }
    </style>

    <div class="min-h-screen bg-gray-50 py-2 sm:p-6 lg:p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-600">Koreksi skor</h1>
            <p class="mt-1 text-sm text-gray-400">Betulkan hasil pertandingan yang sudah selesai. Klasemen dihitung ulang otomatis, dan semua perubahan tercatat (siapa, kapan, alasan).</p>
        </div>

        @if (session('success')) <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div> @endif
        @if (session('error'))   <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div> @endif
        @if (! $siap) <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">Tabel catatan koreksi belum ada. Jalankan <code>php artisan migrate</code> dulu.</div> @endif

        <div class="mb-5 flex flex-wrap gap-2">
            @foreach (['Robot Sumo', 'Robot Soccer'] as $k)
                <a href="{{ url('koreksi?kategori=' . urlencode($k)) }}" @class(['tab-kat', 'aktif' => $k === $kategori])>{{ $k }}</a>
            @endforeach
        </div>

        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 bg-gray-50 px-4 py-3 text-sm font-semibold text-gray-600">Pertandingan selesai ({{ $laga->count() }} terbaru)</div>
            @forelse ($laga as $m)
                @php $tahap = $m->grup ? 'Grup ' . $m->grup->nama . ($m->penentu ? ' · Laga penentu' : ' · Ronde ' . $m->ronde) : $m->labelTahap(); @endphp
                <div class="flex flex-wrap items-center gap-3 border-b border-gray-100 px-4 py-3 last:border-0">
                    <div class="min-w-0 flex-1 basis-64">
                        <div class="text-sm font-semibold text-gray-800">{{ $m->timA?->nama_tim }} <span class="font-normal text-gray-400">vs</span> {{ $m->timB?->nama_tim }}</div>
                        <div class="text-xs text-gray-400">{{ $tahap }} · {{ $m->selesai_at?->timezone('Asia/Jakarta')->format('d M, H.i') }} WIB</div>
                    </div>
                    <div class="text-lg font-bold tabular-nums text-gray-800">{{ (int) $m->skor_a }} - {{ (int) $m->skor_b }}@if ($m->singkatTiebreak()) <span class="ml-1 text-xs font-semibold text-amber-700">{{ $m->singkatTiebreak() }}</span>@endif</div>
                    <a href="{{ url('koreksi/' . $m->id) }}" class="rounded-xl bg-amber-500 px-4 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-amber-600">Koreksi skor</a>
                    <form method="POST" action="{{ url('koreksi/' . $m->id . '/buka') }}" class="form-buka" data-judul="{{ $m->timA?->nama_tim }} vs {{ $m->timB?->nama_tim }}">
                        @csrf <input type="hidden" name="alasan" value="">
                        <button type="submit" class="rounded-xl border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-600 transition hover:border-amber-400 hover:text-amber-700">Buka kunci</button>
                    </form>
                </div>
            @empty
                <div class="p-10 text-center text-gray-400">Belum ada pertandingan selesai.</div>
            @endforelse
        </div>

        <h2 class="mb-3 mt-8 text-sm font-bold uppercase tracking-wider text-gray-500">Riwayat koreksi</h2>
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            @forelse ($riwayat as $r)
                @php
                    $s = json_decode($r->sebelum, true) ?? []; $t = json_decode($r->sesudah, true) ?? [];
                    $fmt = fn ($x) => ($x['status'] ?? '') === 'live' ? 'dibuka' : (($x['skor_a'] ?? '?') . ' - ' . ($x['skor_b'] ?? '?') . (! empty($x['penalti']) ? ' (pen ' . $x['penalti'][0] . '-' . $x['penalti'][1] . ')' : ''));
                @endphp
                <div class="border-b border-gray-100 px-4 py-3 text-sm last:border-0">
                    <div class="flex flex-wrap items-baseline justify-between gap-2">
                        <span class="font-semibold text-gray-800">{{ $r->laga }}</span>
                        <span class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($r->created_at)->timezone('Asia/Jakarta')->format('d M, H.i') }} WIB · {{ $r->nama }}</span>
                    </div>
                    <div class="mt-0.5 text-gray-600">
                        <span @class(['rounded-full px-2 py-0.5 text-[11px] font-bold', 'bg-amber-100 text-amber-800' => $r->jenis === 'koreksi', 'bg-gray-100 text-gray-600' => $r->jenis !== 'koreksi'])>{{ $r->jenis === 'koreksi' ? 'Koreksi' : 'Buka kunci' }}</span>
                        <span class="ml-1 tabular-nums">{{ $fmt($s) }} &rarr; {{ $fmt($t) }}</span>
                    </div>
                    <div class="mt-0.5 text-xs text-gray-500">Alasan: {{ $r->alasan }}</div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-gray-400">Belum ada koreksi.</div>
            @endforelse
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
    <script>
        document.querySelectorAll('.form-buka').forEach(function (f) {
            f.addEventListener('submit', function (e) {
                if (f.dataset.ok) return;
                e.preventDefault();
                Swal.fire({
                    title: 'Buka kunci laga ini?', html: '<b></b><br>Laga kembali "berlangsung" supaya wasit bisa memperbaikinya. Tim yang sudah melaju ditarik lagi dari babak berikutnya.',
                    input: 'text', inputLabel: 'Alasan (wajib)', inputPlaceholder: 'mis. wasit salah menekan skor',
                    showCancelButton: true, confirmButtonText: 'Buka kunci', cancelButtonText: 'Batal', confirmButtonColor: '#f59e0b',
                    didOpen: function () { Swal.getHtmlContainer().querySelector('b').textContent = f.dataset.judul; },
                    inputValidator: function (v) { if (!v || v.trim().length < 5) return 'Isi alasan minimal 5 huruf.'; }
                }).then(function (r) { if (r.isConfirmed) { f.alasan.value = r.value.trim(); f.dataset.ok = 1; f.submit(); } });
            });
        });
    </script>
@endsection
