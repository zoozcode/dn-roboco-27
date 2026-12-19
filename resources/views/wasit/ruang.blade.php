@extends('wasit.layout')

@section('judul', 'Ruang Pertandingan')

@section('isi')
    @php
        $live = $m->status === 'live';
        $selesai = $m->status === 'finished';
        $wib = $m->jadwal?->copy()->timezone('Asia/Jakarta');
        $labelSkor = $sumo ? 'Ronde dimenangkan' : 'Gol';
        $tim = ['a' => $m->timA?->nama_tim, 'b' => $m->timB?->nama_tim];
        $namaAksi = ['mulai' => 'Pertandingan dimulai', 'tambah' => '+1', 'kurang' => '-1', 'selesai' => 'Pertandingan selesai', 'batal' => 'Mulai dibatalkan'];
    @endphp

    <a href="{{ url('wasit') }}" class="mb-4 inline-flex items-center gap-1 text-sm font-semibold text-gray-500 hover:text-amber-600">&larr; Kembali ke daftar tugas</a>

    <div class="mb-4 flex flex-wrap items-center gap-2 text-xs">
        <span @class(['rounded-full px-2.5 py-1 font-semibold', 'bg-red-50 text-red-700' => $sumo, 'bg-indigo-50 text-indigo-600' => ! $sumo])>{{ $m->kategori }}</span>
        <span class="rounded-full bg-amber-50 px-2.5 py-1 font-semibold text-amber-700">{{ $m->grup ? 'Grup ' . $m->grup->nama . ' · Ronde ' . $m->ronde : strtoupper($m->tahap) }}</span>
        @if ($wib) <span class="rounded-full bg-gray-100 px-2.5 py-1 font-semibold text-gray-600">{{ $wib->locale('id')->translatedFormat('d M, H.i') }} WIB</span> @endif
        <span id="badgeStatus" @class(['rounded-full px-2.5 py-1 font-semibold', 'bg-red-600 text-white' => $live, 'bg-emerald-50 text-emerald-700' => $selesai, 'bg-gray-100 text-gray-600' => ! $live && ! $selesai])>
            {{ $live ? '● LIVE' : ($selesai ? 'Selesai' : 'Terjadwal') }}
        </span>
    </div>

    {{-- PAPAN SKOR --}}
    <div class="overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm">
        <div class="grid grid-cols-2 divide-x divide-gray-100">
            @foreach (['a', 'b'] as $k)
                <div class="flex flex-col items-center px-3 py-6 text-center sm:px-6">
                    <p class="line-clamp-2 min-h-[2.5rem] text-sm font-bold text-gray-800 sm:text-lg">{{ $tim[$k] }}</p>
                    <p id="skor-{{ $k }}" class="mt-3 text-7xl font-black leading-none tabular-nums text-gray-900 sm:text-8xl">{{ (int) ($k === 'a' ? $m->skor_a : $m->skor_b) }}</p>
                    <p class="mt-2 text-[11px] font-semibold uppercase tracking-wider text-gray-400">{{ $labelSkor }}</p>

                    @if ($sumo)
                        <div class="mt-3 flex gap-1.5" aria-hidden="true">
                            @for ($i = 1; $i <= $targetSumo; $i++)
                                <span data-titik="{{ $k }}" data-ke="{{ $i }}" class="h-2.5 w-8 rounded-full {{ (int) ($k === 'a' ? $m->skor_a : $m->skor_b) >= $i ? 'bg-amber-500' : 'bg-gray-200' }}"></span>
                            @endfor
                        </div>
                    @endif

                    @if ($live)
                        <div class="mt-5 flex w-full max-w-[200px] flex-col gap-2">
                            <button type="button" data-skor data-tim="{{ $k }}" data-aksi="tambah"
                                class="rounded-2xl bg-amber-500 py-4 text-2xl font-black text-white shadow transition active:scale-95 hover:bg-amber-600 disabled:opacity-50">
                                {{ $sumo ? '+ Menang ronde' : '+1 Gol' }}
                            </button>
                            <button type="button" data-skor data-tim="{{ $k }}" data-aksi="kurang"
                                class="rounded-xl border border-gray-300 bg-white py-2 text-sm font-semibold text-gray-600 transition active:scale-95 hover:border-red-300 hover:text-red-600 disabled:opacity-50">
                                &minus;1 (koreksi)
                            </button>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        @if ($selesai)
            <div class="border-t border-gray-100 bg-emerald-50 px-5 py-4 text-center text-sm font-semibold text-emerald-700">
                @if ($m->pemenang_id)
                    Pemenang: {{ $m->pemenang_id === $m->tim_a_id ? $tim['a'] : $tim['b'] }}
                @else
                    Hasil seri
                @endif
                <span class="block text-xs font-normal text-emerald-600">Skor sudah terkunci. Hubungi admin bila ada kesalahan.</span>
            </div>
        @endif
    </div>

    <p id="pesanSkor" role="alert" class="mt-3 hidden rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700"></p>

    {{-- TOMBOL STATUS --}}
    <div class="mt-5 space-y-3">
        @if ($m->status === 'scheduled')
            <form action="{{ url('wasit/pertandingan/' . $m->id . '/mulai') }}" method="POST">
                @csrf
                <button type="submit" class="w-full rounded-2xl bg-amber-500 py-4 text-base font-bold text-white transition hover:bg-amber-600">&#9654; Mulai pertandingan</button>
            </form>
        @elseif ($live)
            <form id="formSelesai" action="{{ url('wasit/pertandingan/' . $m->id . '/selesai') }}" method="POST">
                @csrf
                <button type="button" id="btnSelesai" class="w-full rounded-2xl bg-emerald-600 py-4 text-base font-bold text-white transition hover:bg-emerald-700">&#10003; Selesai pertandingan</button>
            </form>
            <form id="formBatal" action="{{ url('wasit/pertandingan/' . $m->id . '/batal') }}" method="POST">
                @csrf
                <button type="button" id="btnBatal" class="w-full rounded-xl border border-gray-300 bg-white py-3 text-sm font-semibold text-gray-500 transition hover:border-red-300 hover:text-red-600">Salah mulai? Batalkan (hanya jika skor 0 - 0)</button>
            </form>
        @endif
    </div>

    {{-- RIWAYAT --}}
    <section class="mt-8">
        <h2 class="mb-3 text-sm font-bold uppercase tracking-wider text-gray-500">Riwayat terakhir</h2>
        <ul id="riwayat" class="divide-y divide-gray-100 overflow-hidden rounded-2xl border border-gray-200 bg-white text-sm">
            @forelse ($logs as $l)
                <li class="flex items-center justify-between gap-3 px-4 py-3">
                    <span class="font-medium text-gray-700">
                        {{ $namaAksi[$l->aksi] ?? $l->aksi }}{{ $l->tim ? ' · ' . $tim[$l->tim] : '' }}
                    </span>
                    <span class="shrink-0 text-xs text-gray-400">{{ $l->skor_a }} - {{ $l->skor_b }} &middot; {{ $l->created_at->timezone('Asia/Jakarta')->format('H.i.s') }}</span>
                </li>
            @empty
                <li id="riwayatKosong" class="px-4 py-6 text-center text-gray-400">Belum ada aktivitas.</li>
            @endforelse
        </ul>
    </section>
@endsection

@push('skrip')
<script>
    (function () {
        var urlSkor = "{{ url('wasit/pertandingan/' . $m->id . '/skor') }}";
        var csrf = document.querySelector('meta[name="csrf-token"]').content;
        var nama = { a: @json($tim['a']), b: @json($tim['b']) };
        var sumo = @json($sumo);
        var target = {{ $targetSumo }};
        var sibuk = false;
        var pesan = document.getElementById('pesanSkor');

        function tampilPesan(teks) {
            pesan.textContent = teks; pesan.classList.remove('hidden');
            clearTimeout(tampilPesan.t); tampilPesan.t = setTimeout(function () { pesan.classList.add('hidden'); }, 4000);
        }
        function setSkor(a, b) {
            document.getElementById('skor-a').textContent = a;
            document.getElementById('skor-b').textContent = b;
            document.querySelectorAll('[data-titik]').forEach(function (t) {
                var nilai = t.dataset.titik === 'a' ? a : b;
                t.classList.toggle('bg-amber-500', nilai >= +t.dataset.ke);
                t.classList.toggle('bg-gray-200', nilai < +t.dataset.ke);
            });
        }
        function tambahRiwayat(aksi, tim, a, b) {
            var kosong = document.getElementById('riwayatKosong'); if (kosong) kosong.remove();
            var li = document.createElement('li');
            li.className = 'flex items-center justify-between gap-3 px-4 py-3';
            var kiri = document.createElement('span'); kiri.className = 'font-medium text-gray-700';
            kiri.textContent = (aksi === 'tambah' ? '+1' : '-1') + ' · ' + nama[tim];
            var kanan = document.createElement('span'); kanan.className = 'shrink-0 text-xs text-gray-400';
            kanan.textContent = a + ' - ' + b + ' · ' + new Date().toLocaleTimeString('id-ID', { timeZone: 'Asia/Jakarta' }).replace(/:/g, '.');
            li.appendChild(kiri); li.appendChild(kanan);
            var ul = document.getElementById('riwayat'); ul.insertBefore(li, ul.firstChild);
            while (ul.children.length > 10) ul.removeChild(ul.lastChild);
        }

        document.addEventListener('click', function (e) {
            var tombol = e.target.closest('[data-skor]');
            if (tombol) {
                if (sibuk) return;
                sibuk = true;
                var semua = document.querySelectorAll('[data-skor]');
                semua.forEach(function (b) { b.disabled = true; });

                fetch(urlSkor, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ tim: tombol.dataset.tim, aksi: tombol.dataset.aksi })
                }).then(function (res) {
                    return res.json().then(function (d) { return { ok: res.ok, d: d }; });
                }).then(function (r) {
                    if (!r.ok) { tampilPesan(r.d.pesan || 'Gagal menyimpan skor. Coba lagi.'); return; }
                    setSkor(r.d.skor_a, r.d.skor_b);
                    tambahRiwayat(tombol.dataset.aksi, tombol.dataset.tim, r.d.skor_a, r.d.skor_b);
                    if (navigator.vibrate) navigator.vibrate(30);
                }).catch(function () {
                    tampilPesan('Koneksi terputus. Skor belum tersimpan, coba lagi.');
                }).finally(function () {
                    sibuk = false; semua.forEach(function (b) { b.disabled = false; });
                });
                return;
            }

            if (e.target.closest('#btnSelesai')) {
                var a = document.getElementById('skor-a').textContent, b = document.getElementById('skor-b').textContent;
                Swal.fire({
                    icon: 'question', title: 'Akhiri pertandingan?',
                    html: '<b>' + esc(nama.a) + ' ' + a + ' - ' + b + ' ' + esc(nama.b) + '</b><br>Setelah selesai, skor terkunci dan tidak bisa diubah wasit.',
                    showCancelButton: true, confirmButtonColor: '#059669', cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, selesai', cancelButtonText: 'Cek lagi', reverseButtons: true, focusCancel: true
                }).then(function (r) { if (r.isConfirmed) document.getElementById('formSelesai').submit(); });
                return;
            }
            if (e.target.closest('#btnBatal')) {
                Swal.fire({
                    icon: 'warning', title: 'Batalkan mulai?',
                    text: 'Pertandingan kembali ke status terjadwal. Hanya bisa jika skor masih 0 - 0.',
                    showCancelButton: true, confirmButtonColor: '#dc2626', cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, batalkan', cancelButtonText: 'Kembali', reverseButtons: true, focusCancel: true
                }).then(function (r) { if (r.isConfirmed) document.getElementById('formBatal').submit(); });
            }
        });

        function esc(t) { var d = document.createElement('div'); d.textContent = t || ''; return d.innerHTML; }
    })();
</script>
@endpush
