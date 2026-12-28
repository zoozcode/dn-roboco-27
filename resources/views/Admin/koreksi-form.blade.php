@extends('Template.template')

@section('content')
    <div class="min-h-screen bg-gray-50 py-2 sm:p-6 lg:p-8">
        <a href="{{ url('koreksi?kategori=' . urlencode($m->kategori)) }}" class="mb-4 inline-flex items-center gap-1 text-sm font-semibold text-gray-500 hover:text-amber-700">&larr; Kembali</a>
        <h1 class="text-2xl font-bold text-gray-600">Koreksi skor</h1>
        <p class="mt-1 text-sm text-gray-500">{{ $label }}</p>

        @if (session('error')) <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div> @endif
        @if ($errors->any()) <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">@foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div> @endif

        <form method="POST" action="{{ url('koreksi/' . $m->id) }}" class="mt-5 max-w-2xl rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            @csrf @method('PUT')
            <div class="grid grid-cols-[1fr_auto_1fr] items-end gap-3">
                <label class="block text-center text-sm font-semibold text-gray-700">{{ $m->timA?->nama_tim }}
                    <input type="number" name="skor_a" id="skorA" min="0" max="99" required value="{{ old('skor_a', (int) $m->skor_a) }}" class="mt-2 w-full rounded-xl border border-gray-300 py-4 text-center text-4xl font-bold tabular-nums focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
                </label>
                <span class="pb-5 text-2xl font-bold text-gray-300">:</span>
                <label class="block text-center text-sm font-semibold text-gray-700">{{ $m->timB?->nama_tim }}
                    <input type="number" name="skor_b" id="skorB" min="0" max="99" required value="{{ old('skor_b', (int) $m->skor_b) }}" class="mt-2 w-full rounded-xl border border-gray-300 py-4 text-center text-4xl font-bold tabular-nums focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
                </label>
            </div>
            <p class="mt-2 text-center text-xs text-gray-400">
                @if ($sumo) Skor = ronde dimenangkan. Pemenang berhenti di {{ $target }} ronde (BO{{ $target * 2 - 1 }}).@else Skor = gol.@endif
            </p>

            @if ($perluPen)
                <div id="boxPen" class="mt-5 rounded-xl border border-amber-300 bg-amber-50 p-4" hidden>
                    <p class="text-sm font-bold text-amber-900">Skor seri: isi hasil adu penalti</p>
                    <div class="mt-3 grid grid-cols-2 gap-3">
                        <label class="text-center text-xs font-semibold text-amber-900">{{ $m->timA?->nama_tim }}
                            <input type="number" name="pen_a" min="0" max="99" value="{{ old('pen_a', $m->tb_jenis === 'penalti' ? (int) $m->tb_a : '') }}" class="mt-1 w-full rounded-xl border border-amber-300 bg-white py-3 text-center text-2xl font-bold">
                        </label>
                        <label class="text-center text-xs font-semibold text-amber-900">{{ $m->timB?->nama_tim }}
                            <input type="number" name="pen_b" min="0" max="99" value="{{ old('pen_b', $m->tb_jenis === 'penalti' ? (int) $m->tb_b : '') }}" class="mt-1 w-full rounded-xl border border-amber-300 bg-white py-3 text-center text-2xl font-bold">
                        </label>
                    </div>
                </div>
            @endif

            <label class="mt-5 block text-sm font-semibold text-gray-700">Alasan koreksi <span class="text-red-500">*</span>
                <input type="text" name="alasan" required minlength="5" maxlength="255" value="{{ old('alasan') }}" placeholder="mis. wasit salah menekan +1, dikonfirmasi lewat rekaman" class="mt-2 w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
            </label>

            <div class="mt-4 rounded-xl bg-gray-50 p-3 text-xs leading-relaxed text-gray-500">
                @if ($m->tahap === 'grup')
                    Klasemen grup dihitung ulang otomatis. Hasil undian grup ini (bila ada) dihapus supaya dihitung ulang. Bila babak gugur sudah dibuat dan koreksi mengubah tim yang lolos, perubahan ditolak.
                @else
                    Bila pemenang berubah, tim di laga berikutnya ikut dipindahkan, selama laga itu belum dimulai.
                @endif
            </div>

            <div class="mt-5 flex justify-end gap-3">
                <a href="{{ url('koreksi?kategori=' . urlencode($m->kategori)) }}" class="rounded-xl border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-600 hover:bg-gray-50">Batal</a>
                <button type="submit" class="rounded-xl bg-amber-500 px-6 py-3 text-sm font-bold text-white shadow transition hover:bg-amber-600">Simpan koreksi</button>
            </div>
        </form>
    </div>

    @if ($perluPen)
        <script>
            (function () {
                var a = document.getElementById('skorA'), b = document.getElementById('skorB'), box = document.getElementById('boxPen');
                function cek() { box.hidden = !(a.value !== '' && a.value === b.value); }
                a.addEventListener('input', cek); b.addEventListener('input', cek); cek();
            })();
        </script>
    @endif
@endsection
