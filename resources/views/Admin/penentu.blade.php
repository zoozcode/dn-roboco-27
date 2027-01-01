@extends('Template.template')

@section('content')
    <style>
        .tab-kat { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 12px; font-size: 14px; font-weight: 600; border: 1px solid #e5e7eb; background: #fff; color: #4b5563; transition: .15s; }
        .tab-kat:hover { border-color: #f59e0b; color: #b45309; }
        .tab-kat.aktif { background: #f59e0b; border-color: #f59e0b; color: #fff; box-shadow: 0 4px 12px rgba(245,158,11,.3); }
        .isian { display: block; width: 100%; margin-top: 4px; padding: 9px 12px; border: 1px solid #e5e7eb; border-radius: 10px; font-size: 14px; outline: none; background: #fff; }
        .isian:focus { border-color: #f59e0b; box-shadow: 0 0 0 3px #fef3c7; }
        .btn { display: inline-flex; align-items: center; justify-content: center; padding: 10px 18px; border-radius: 12px; font-size: 14px; font-weight: 600; color: #fff; cursor: pointer; border: 0; }
        .btn-amber { background: #f59e0b; } .btn-amber:hover { background: #d97706; }
        .btn-merah { background: #dc2626; } .btn-merah:hover { background: #b91c1c; }
        .lencana { display: inline-flex; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; }
    </style>

    @php
        $sumo = $kategori === 'Robot Sumo';
        $perluAda = $data->filter(fn ($d) => $d['perluPenentu'] || $laga->has($d['grup']->id));
        $lain = $data->reject(fn ($d) => $d['perluPenentu'] || $laga->has($d['grup']->id));
        $t = now('Asia/Jakarta')->addMinutes(10)->second(0);
        $t->addMinutes((5 - $t->minute % 5) % 5);
    @endphp

    <div class="min-h-screen bg-gray-50 py-2 sm:p-6 lg:p-8">

        @if (session('success'))
            <div id="notif" role="status" class="mb-4 flex items-start justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="document.getElementById('notif').remove()" aria-label="Tutup" class="text-emerald-700/70 hover:text-emerald-900">&times;</button>
            </div>
        @endif
        @if (session('error') || $errors->any())
            <div role="alert" class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                @if (session('error')) <p class="font-medium">{{ session('error') }}</p> @endif
                @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
            </div>
        @endif

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-600">Laga Penentu</h1>
            <p class="mt-1 text-sm text-gray-400">Dipakai bila dua tim atau lebih masih sama persis di klasemen dan itu menentukan siapa yang lolos. Pemenang naik di atas lawannya; skornya tidak menambah poin klasemen.</p>
        </div>

        <div class="mb-6 flex flex-wrap gap-2">
            @foreach ($daftarKategori as $k)
                <a href="{{ url('penentu?kategori=' . urlencode($k)) }}" @class(['tab-kat', 'aktif' => $k === $kategori])>{{ $k }}</a>
            @endforeach
        </div>

        <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm text-sm text-gray-600">
            <p class="font-semibold text-gray-700">Alur</p>
            <ol class="mt-2 list-decimal space-y-1 pl-5">
                <li>Semua laga grup harus selesai. Bila ada tim yang masih sama persis, grupnya muncul di bawah.</li>
                <li>Isi jam mulai, wasit, dan arena, lalu klik <b>Buat laga penentu</b>.</li>
                <li>Wasit melihat laganya di akun wasit dan memainkannya seperti laga biasa ({{ $sumo ? 'Best of Three' : '1 ronde 2 menit, bila seri adu penalti' }}).</li>
                <li>Setelah selesai, klasemen dan status lolos otomatis diperbarui.</li>
            </ol>
        </div>

        @if (! $migrasiOk)
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">Kolom penentu belum ada di database. Jalankan <code>php artisan migrate</code> dulu.</div>
        @endif
        @if ($wasits->isEmpty())
            <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">Belum ada akun wasit. <a href="{{ url('akun-wasit') }}" class="font-semibold underline">Buat akun wasit dulu</a>, supaya laga penentu bisa dimainkan.</div>
        @endif
        @if ($gugurAda)
            <div class="mb-6 rounded-xl border border-gray-300 bg-gray-100 px-4 py-3 text-sm text-gray-700">Babak gugur {{ $kategori }} sudah dibuat, jadi laga penentu baru tidak bisa ditambah.</div>
        @endif

        @forelse ($perluAda as $d)
            @php
                $g = $d['grup'];
                $lagaG = $laga->get($g->id, collect());
                $belumDibuat = collect($d['penentu'])->contains(fn ($p) => ! $p['laga']);
                $kurang = $lagaG->contains(fn ($m) => $m->status === 'scheduled' && (! $m->jadwal || ! $m->wasit_id));
                $semuaSelesai = $lagaG->isNotEmpty() && $lagaG->every(fn ($m) => $m->status === 'finished');
            @endphp
            <div class="mb-6 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 px-5 py-4">
                    <h2 class="text-lg font-bold text-gray-700">Grup {{ $g->nama }}</h2>
                    @if ($semuaSelesai && ! $d['perluPenentu'])
                        <span class="lencana bg-emerald-50 text-emerald-700">Selesai, peringkat sudah ditentukan</span>
                    @elseif ($belumDibuat)
                        <span class="lencana bg-amber-100 text-amber-800">Perlu dibuat</span>
                    @elseif ($kurang)
                        <span class="lencana bg-red-100 text-red-700">Belum ada jadwal / wasit</span>
                    @else
                        <span class="lencana bg-sky-100 text-sky-700">Menunggu dimainkan</span>
                    @endif
                </div>

                <div class="p-5">
                    <p class="mb-2 text-sm font-semibold text-gray-600">Tim yang harus dipisahkan</p>
                    <ul class="mb-4 space-y-1 text-sm text-gray-700">
                        @foreach ($d['penentu'] as $p)
                            <li><b>{{ $p['a']['nama'] }}</b> vs <b>{{ $p['b']['nama'] }}</b>
                                <span class="text-xs text-gray-500">— @if (! $p['laga']) laga belum dibuat @elseif ($p['selesai']) selesai @else menunggu dimainkan @endif</span>
                            </li>
                        @endforeach
                    </ul>

                    @if ($lagaG->isNotEmpty())
                        <div class="mb-4 overflow-x-auto rounded-xl border border-gray-200">
                            <table class="w-full min-w-[560px] text-left text-sm">
                                <thead class="bg-gray-100 text-xs uppercase tracking-wider text-gray-600">
                                    <tr><th class="px-4 py-3">Laga</th><th class="px-4 py-3">Waktu (WIB)</th><th class="px-4 py-3">Wasit</th><th class="px-4 py-3">Arena</th><th class="px-4 py-3">Status</th></tr>
                                </thead>
                                <tbody>
                                    @foreach ($lagaG as $m)
                                        @php $wib = $m->jadwal?->copy()->timezone('Asia/Jakarta'); @endphp
                                        <tr class="border-t border-gray-100">
                                            <td class="px-4 py-3 font-medium text-gray-800">{{ $m->timA?->nama_tim }} <span class="text-gray-400">vs</span> {{ $m->timB?->nama_tim }}</td>
                                            <td class="px-4 py-3">@if ($wib) {{ $wib->locale('id')->translatedFormat('H.i · d M Y') }} @else <span class="font-semibold text-red-600">Belum diatur</span> @endif</td>
                                            <td class="px-4 py-3">@if ($m->wasit) {{ $m->wasit->nama }} @else <span class="font-semibold text-red-600">Belum ada</span> @endif</td>
                                            <td class="px-4 py-3">{{ $m->arena ?: '-' }}</td>
                                            <td class="px-4 py-3">
                                                @if ($m->status === 'finished') Selesai
                                                    @if ($m->skor_a !== null) <span class="text-gray-500">({{ $m->skor_a }}-{{ $m->skor_b }})</span> @endif
                                                @elseif ($m->status === 'live') <span class="font-semibold text-red-600">Berlangsung</span>
                                                @else Terjadwal @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    @if (! $gugurAda && $migrasiOk && ($belumDibuat || $kurang))
                        <form action="{{ url($belumDibuat ? 'klasemen/penentu' : 'klasemen/penentu/lengkapi') }}" method="POST" class="rounded-xl border {{ $belumDibuat ? 'border-amber-300 bg-amber-50' : 'border-red-200 bg-red-50' }} p-4">
                            @csrf
                            <input type="hidden" name="kategori" value="{{ $kategori }}">
                            <input type="hidden" name="grup_id" value="{{ $g->id }}">
                            <input type="hidden" name="dari" value="penentu">
                            <p class="mb-3 text-sm font-bold {{ $belumDibuat ? 'text-amber-900' : 'text-red-700' }}">{{ $belumDibuat ? 'Buat laga penentu' : 'Lengkapi jadwal & wasit' }}</p>
                            <div class="grid gap-3 sm:grid-cols-3">
                                <label class="text-xs font-semibold text-gray-600">Mulai pukul (WIB)
                                    <input type="datetime-local" name="mulai" value="{{ $t->format('Y-m-d\TH:i') }}" class="isian">
                                </label>
                                <label class="text-xs font-semibold text-gray-600">Selang antar laga (menit)
                                    <input type="number" name="selang" min="1" max="180" value="{{ $sumo ? 15 : 8 }}" class="isian">
                                </label>
                                <label class="text-xs font-semibold text-gray-600">Arena (opsional)
                                    <input type="text" name="arena" maxlength="30" placeholder="mis. Arena 1" class="isian">
                                </label>
                                <label class="text-xs font-semibold text-gray-600 sm:col-span-3">Wasit
                                    <select name="wasit_id" class="isian">
                                        <option value="">Otomatis (wasit laga grup terakhir)</option>
                                        @foreach ($wasits as $w) <option value="{{ $w->id }}">{{ $w->nama }}</option> @endforeach
                                    </select>
                                </label>
                            </div>
                            <button type="submit" class="btn {{ $belumDibuat ? 'btn-amber' : 'btn-merah' }} mt-4">{{ $belumDibuat ? 'Buat laga penentu' : 'Lengkapi jadwal & wasit' }}</button>
                        </form>
                    @endif

                    @if ($lagaG->isNotEmpty())
                        <p class="mt-3 text-xs text-gray-500">Wasit atau waktu bisa diganti di halaman <a href="{{ url('penugasan?kategori=' . urlencode($kategori)) }}" class="font-semibold text-amber-600 underline">Penugasan</a>; laganya berlabel PENENTU.</p>
                    @endif
                </div>
            </div>
        @empty
            <div class="mb-6 rounded-2xl border border-gray-200 bg-white px-6 py-10 text-center text-gray-500 shadow-sm">
                Belum ada grup {{ $kategori }} yang memerlukan laga penentu.
            </div>
        @endforelse

        @if ($lain->isNotEmpty())
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="mb-3 text-sm font-semibold text-gray-700">Grup lain</p>
                <ul class="space-y-1 text-sm text-gray-600">
                    @foreach ($lain as $d)
                        <li><b>Grup {{ $d['grup']->nama }}</b> —
                            @if (! $d['tuntas']) menunggu laga grup selesai ({{ $d['selesai'] }}/{{ $d['total'] }})
                            @else tidak perlu laga penentu @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endsection
