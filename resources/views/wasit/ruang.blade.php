@extends('wasit.layout')

@section('judul', 'Ruang Pertandingan')

@section('isi')
    @php
        $live = $m->status === 'live';
        $selesai = $m->status === 'finished';
        $wib = $m->jadwal?->copy()->timezone('Asia/Jakarta');
        $labelSkor = $sumo ? 'Ronde dimenangkan' : 'Gol';
        $tim = ['a' => ($m->timA?->nama_tim ?? 'Menunggu'), 'b' => ($m->timB?->nama_tim ?? 'Menunggu')];
        $namaAksi = ['mulai' => 'Pertandingan dimulai', 'tambah' => '+1', 'kurang' => '-1', 'selesai' => 'Pertandingan selesai', 'batal' => 'Mulai dibatalkan'];
    @endphp

    <a href="{{ url('wasit') }}" class="mb-4 inline-flex items-center gap-1.5 rounded-full border border-gray-200 bg-white px-3.5 py-1.5 text-sm font-semibold text-gray-600 transition hover:border-amber-400 hover:text-amber-700">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg> Daftar tugas
    </a>

    <div class="mb-4 flex flex-wrap items-center gap-1.5 text-[11px]">
        <span @class(['rounded-full px-2.5 py-1 font-semibold', 'bg-red-50 text-red-700' => $sumo, 'bg-indigo-50 text-indigo-600' => ! $sumo])>{{ $m->kategori }}</span>
        <span class="rounded-full bg-amber-50 px-2.5 py-1 font-semibold text-amber-700">{{ $m->grup ? 'Grup ' . $m->grup->nama . ' · Ronde ' . $m->ronde : $m->labelTahap() }}</span>
        @if ($wib) <span class="rounded-full bg-gray-100 px-2.5 py-1 font-semibold text-gray-600">{{ $wib->locale('id')->translatedFormat('d M, H.i') }} WIB</span> @endif
    </div>

    {{-- PAPAN SKOR --}}
    <div class="overflow-hidden rounded-3xl bg-gradient-to-br from-gray-900 to-slate-800 text-white shadow-xl">
        <div class="flex items-center justify-between px-5 pt-5 sm:px-8">
            <span class="text-[11px] font-bold uppercase tracking-[.22em] text-white/45">{{ $labelSkor }}</span>
            <span id="badgeStatus" @class(['inline-flex items-center gap-2 rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-wider', 'bg-red-600 text-white' => $live, 'bg-emerald-500/15 text-emerald-300' => $selesai, 'bg-white/10 text-white/60' => ! $live && ! $selesai])>
                @if ($live) <span class="denyut h-1.5 w-1.5 rounded-full bg-white"></span> Live @elseif ($selesai) Selesai @else Terjadwal @endif
            </span>
        </div>

        <div class="relative grid grid-cols-2">
            <span class="num pointer-events-none absolute left-1/2 top-[3.2rem] z-10 -translate-x-1/2 text-xs font-bold tracking-widest text-white/30 sm:top-[3.6rem]" aria-hidden="true">VS</span>
            <div class="pointer-events-none absolute inset-y-6 left-1/2 w-px bg-white/10" aria-hidden="true"></div>

            @foreach (['a', 'b'] as $k)
                <div class="flex min-w-0 flex-col items-center px-3 pb-7 pt-5 text-center sm:px-8 min-[1300px]:pb-10">
                    <p class="flex h-[2.6rem] w-full items-center justify-center text-[13px] font-semibold leading-tight text-white/90 sm:h-[3.2rem] sm:text-lg min-[1300px]:h-[4.2rem] min-[1300px]:text-3xl" title="{{ $tim[$k] }}"><span class="line-clamp-2 break-words">{{ $tim[$k] }}</span></p>
                    <p id="skor-{{ $k }}" class="num mt-2 text-[5.5rem] font-bold leading-none text-white sm:text-[8rem] min-[1300px]:text-[13rem]">{{ (int) ($k === 'a' ? $m->skor_a : $m->skor_b) }}</p>

                    @if ($sumo)
                        <div class="mt-3 flex gap-1.5" aria-hidden="true">
                            @for ($i = 1; $i <= $targetSumo; $i++)
                                <span data-titik="{{ $k }}" data-ke="{{ $i }}" class="h-1.5 w-8 rounded-full {{ (int) ($k === 'a' ? $m->skor_a : $m->skor_b) >= $i ? 'bg-amber-400' : 'bg-white/15' }}"></span>
                            @endfor
                        </div>
                    @endif

                    @if ($live)
                        <div class="mt-6 flex w-full max-w-[210px] flex-col gap-2 min-[1300px]:max-w-[340px]">
                            <button type="button" data-skor data-tim="{{ $k }}" data-aksi="tambah"
                                class="rounded-2xl bg-amber-500 py-4 text-lg font-bold text-white shadow-lg transition active:scale-95 hover:bg-amber-600 disabled:opacity-50 sm:text-xl min-[1300px]:py-6 min-[1300px]:text-3xl">
                                {{ $sumo ? '+ Ronde' : '+1 Gol' }}
                            </button>
                            <button type="button" data-skor data-tim="{{ $k }}" data-aksi="kurang"
                                class="rounded-xl border border-white/15 bg-white/5 py-2.5 text-xs font-semibold text-white/65 transition active:scale-95 hover:border-red-400 hover:text-red-300 disabled:opacity-50 sm:text-sm">
                                &minus;1 koreksi
                            </button>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        @if ($selesai)
            <div class="border-t border-white/10 bg-emerald-500/10 px-5 py-4 text-center text-sm font-semibold text-emerald-300">
                @if ($m->pemenang_id)
                    Pemenang: {{ $m->pemenang_id === $m->tim_a_id ? $tim['a'] : $tim['b'] }}
                @else
                    Hasil seri
                @endif
                <span class="mt-0.5 block text-xs font-normal text-emerald-300/70">Skor sudah terkunci. Hubungi admin bila ada kesalahan.</span>
            </div>
        @endif
    </div>

    <p id="pesanSkor" role="alert" class="mt-3 hidden rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700"></p>

    {{-- TOMBOL STATUS --}}
    <div class="mt-5 space-y-3">
        @if ($m->status === 'scheduled')
            <form action="{{ url('wasit/pertandingan/' . $m->id . '/mulai') }}" method="POST">
                @csrf
                <button type="submit" class="w-full rounded-2xl bg-amber-500 py-4 text-base font-bold text-white shadow transition hover:bg-amber-600">&#9654; Mulai pertandingan</button>
            </form>
        @elseif ($live)
            <form id="formSelesai" action="{{ url('wasit/pertandingan/' . $m->id . '/selesai') }}" method="POST">
                @csrf
                <button type="button" id="btnSelesai" class="w-full rounded-2xl bg-emerald-600 py-4 text-base font-bold text-white shadow transition hover:bg-emerald-700">&#10003; Selesai pertandingan</button>
            </form>
            <form id="formBatal" action="{{ url('wasit/pertandingan/' . $m->id . '/batal') }}" method="POST">
                @csrf
                <button type="button" id="btnBatal" class="w-full rounded-xl border border-gray-300 bg-white py-3 text-sm font-semibold text-gray-500 transition hover:border-red-300 hover:text-red-600">Salah mulai? Batalkan (hanya jika skor 0 - 0)</button>
            </form>
        @endif
    </div>

    {{-- RIWAYAT --}}
    <section class="mt-8">
        <h2 class="mb-3 text-xs font-bold uppercase tracking-[.2em] text-gray-500">Riwayat terakhir</h2>
        <ul id="riwayat" class="divide-y divide-gray-100 overflow-hidden rounded-2xl border border-gray-200 bg-white text-sm shadow-sm">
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
                t.classList.toggle('bg-amber-400', nilai >= +t.dataset.ke);
                t.classList.toggle('bg-white/15', nilai < +t.dataset.ke);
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
