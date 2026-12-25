{{-- Satu pertandingan di poster bagan. Dipakai oleh Admin/babak-poster.blade.php --}}
@php
    $selesaiM = $m->status === 'finished' && $m->pemenang_id;
    $jamM = $m->jadwal ? $m->jadwal->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('H.i') : '--.--';
    $tengah = in_array($m->status, ['live', 'finished'], true) ? (int) $m->skor_a . ' - ' . (int) $m->skor_b : 'VS';
@endphp
<div @class(['pk', 'pk-live' => $m->status === 'live'])>
    <div class="pk-baris">
        @foreach (['a', 'b'] as $s)
            @php
                $tim  = $s === 'a' ? $m->timA : $m->timB;
                $idT  = $s === 'a' ? $m->tim_a_id : $m->tim_b_id;
                $nama = $tim?->nama_tim;
                $ini  = '';
                if ($nama) {
                    foreach (array_slice(preg_split('/\s+/', trim($nama)) ?: [], 0, 2) as $kata) {
                        $ini .= mb_strtoupper(mb_substr($kata, 0, 1));
                    }
                }
                $hue = $nama ? crc32($nama) % 360 : 0;
            @endphp
            <div @class(['pk-tim', 'menang' => $selesaiM && (int) $m->pemenang_id === (int) $idT, 'kalah' => $selesaiM && (int) $m->pemenang_id !== (int) $idT, 'kosong' => ! $nama])>
                <span class="pk-lencana" @if ($nama) style="--h: {{ $hue }}" @endif>{{ $nama ? $ini : '?' }}</span>
                <span class="pk-nama" title="{{ $nama ?? '' }}">{{ $nama ?? ($sumber[$m->id . ':' . $s] ?? 'Menunggu') }}</span>
            </div>
            @if ($s === 'a')
                <span @class(['pk-vs', 'skor' => $tengah !== 'VS'])>{{ $tengah }}@if ($m->tb_jenis === 'penalti')<small class="pk-pen">PEN {{ (int) $m->tb_a }}-{{ (int) $m->tb_b }}</small>@endif</span>
            @endif
        @endforeach
    </div>
    <div class="pk-ket"><b>{{ $m->kode() }}</b> · {{ $jamM }} WIB @if ($m->status === 'live') <em>LIVE</em> @endif</div>
</div>
