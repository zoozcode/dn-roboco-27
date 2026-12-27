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
            <h1 class="text-2xl font-bold text-gray-600">Arena / Meja</h1>
            <p class="mt-1 text-sm text-gray-400">Nomor arena tampil di layar skor, ruang wasit, dan antrean "Bersiap" (10 menit sebelum jadwal).</p>
        </div>

        @if (session('success')) <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div> @endif
        @if (session('error'))   <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div> @endif

        <div class="mb-5 flex flex-wrap gap-2">
            @foreach (['Robot Sumo', 'Robot Soccer'] as $k)
                <a href="{{ url('arena?kategori=' . urlencode($k)) }}" @class(['tab-kat', 'aktif' => $k === $kategori])>{{ $k }}</a>
            @endforeach
        </div>

        @if (! $siap)
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800">Kolom <code>arena</code> belum ada. Jalankan <code>php artisan migrate</code> dulu.</div>
        @else
            {{-- Bagi otomatis --}}
            <form method="POST" action="{{ url('arena/bagi') }}" class="mb-5 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
                @csrf
                <input type="hidden" name="kategori" value="{{ $kategori }}">
                <h2 class="text-sm font-bold uppercase tracking-wider text-gray-500">Bagi otomatis</h2>
                <p class="mt-1 text-sm text-gray-400">Laga yang belum selesai dibagi bergiliran menurut urutan jadwal, jadi laga berurutan masuk arena berbeda.</p>
                <div class="mt-3 flex flex-wrap items-end gap-3">
                    <label class="text-sm text-gray-600">Sebutan
                        <select name="nama" class="mt-1 block rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                            <option>Arena</option><option>Meja</option>
                        </select>
                    </label>
                    <label class="text-sm text-gray-600">Jumlah
                        <input type="number" name="jumlah" min="1" max="20" value="{{ $kategori === 'Robot Sumo' ? 2 : 1 }}" class="mt-1 block w-24 rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                    </label>
                    <label class="flex items-center gap-2 pb-2.5 text-sm text-gray-600"><input type="checkbox" name="timpa" value="1" class="h-4 w-4 rounded"> Timpa yang sudah terisi</label>
                    <button type="submit" class="rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-bold text-white shadow transition hover:bg-amber-600">Bagi sekarang</button>
                </div>
            </form>

            {{-- Daftar laga --}}
            @if ($laga->isEmpty())
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-10 text-center text-gray-400">Belum ada pertandingan {{ $kategori }} yang menunggu. Buat jadwal dulu di menu Grup.</div>
            @else
                <form method="POST" action="{{ url('arena/simpan') }}" id="formArena">
                    @csrf
                    <input type="hidden" name="kategori" value="{{ $kategori }}">
                    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-200 bg-gray-50 px-4 py-3">
                            <span class="text-sm font-semibold text-gray-600">{{ $laga->count() }} pertandingan · {{ $jumlah }} sudah punya arena</span>
                            <button type="button" id="btnKosong" class="text-sm font-semibold text-red-600 hover:underline">Kosongkan semua</button>
                        </div>
                        <div class="divide-y divide-gray-100">
                            @foreach ($laga as $m)
                                @php $wib = $m->jadwal?->copy()->timezone('Asia/Jakarta'); @endphp
                                <div class="flex flex-wrap items-center gap-3 px-4 py-3">
                                    <div class="w-24 shrink-0 text-sm">
                                        <div class="font-bold text-gray-800">{{ $wib?->format('H.i') ?? '–' }}</div>
                                        <div class="text-xs text-gray-400">{{ $wib?->locale('id')->translatedFormat('d M') }}</div>
                                    </div>
                                    <div class="min-w-0 flex-1 basis-56">
                                        <div class="text-sm font-semibold text-gray-800">{{ $m->timA?->nama_tim ?? 'Menunggu' }} <span class="font-normal text-gray-400">vs</span> {{ $m->timB?->nama_tim ?? 'Menunggu' }}</div>
                                        <div class="text-xs text-gray-400">{{ $m->grup ? 'Grup ' . $m->grup->nama . ($m->penentu ? ' · Laga penentu' : ' · Ronde ' . $m->ronde) : $m->labelTahap() }}@if ($m->status === 'live') · <span class="font-semibold text-red-600">Live</span>@endif</div>
                                    </div>
                                    <input type="text" name="arena[{{ $m->id }}]" value="{{ $m->arena }}" maxlength="30" placeholder="mis. Arena 1"
                                           class="w-36 rounded-xl border border-gray-300 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="mt-4 flex justify-end">
                        <button type="submit" class="rounded-xl bg-amber-500 px-6 py-3 text-sm font-bold text-white shadow transition hover:bg-amber-600">Simpan nomor arena</button>
                    </div>
                </form>

                <form method="POST" action="{{ url('arena') }}" id="formKosong" class="hidden">
                    @csrf @method('DELETE')
                    <input type="hidden" name="kategori" value="{{ $kategori }}">
                </form>
            @endif
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
    <script>
        (function () {
            var b = document.getElementById('btnKosong'); if (!b) return;
            b.addEventListener('click', function () {
                Swal.fire({
                    title: 'Kosongkan semua nomor arena?', text: 'Hanya untuk pertandingan {{ $kategori }} yang belum selesai.',
                    icon: 'warning', showCancelButton: true, confirmButtonText: 'Ya, kosongkan', cancelButtonText: 'Batal', confirmButtonColor: '#dc2626'
                }).then(function (r) { if (r.isConfirmed) document.getElementById('formKosong').submit(); });
            });
        })();
    </script>
@endsection
