{{-- Kartu satu pertandingan babak gugur. Dipakai oleh Admin/babak-gugur.blade.php --}}
@php
    $selesaiM = $m->status === 'finished' && $m->pemenang_id;
    $jamM = $m->jadwal ? $m->jadwal->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M · H.i') . ' WIB' : 'Belum dijadwalkan';
@endphp
<div @class(['laga', 'live' => $m->status === 'live'])>
    @foreach (['a', 'b'] as $s)
        @php
            $tim  = $s === 'a' ? $m->timA : $m->timB;
            $idT  = $s === 'a' ? $m->tim_a_id : $m->tim_b_id;
            $skor = $s === 'a' ? $m->skor_a : $m->skor_b;
        @endphp
        <div @class(['tim', 'menang' => $selesaiM && (int) $m->pemenang_id === (int) $idT, 'kalah' => $selesaiM && (int) $m->pemenang_id !== (int) $idT])>
            @if ($tim)
                <span class="nama">{{ $tim->nama_tim }}</span>
            @else
                <span class="nama kosong">{{ $sumber[$m->id . ':' . $s] ?? 'Menunggu' }}</span>
            @endif
            <b class="skor">{{ $skor ?? '' }}</b>
        </div>
    @endforeach
    <footer>
        <span><strong>{{ $m->kode() }}</strong> · {{ $jamM }}</span>
        <span @class(['st', 'st-live' => $m->status === 'live', 'st-selesai' => $m->status === 'finished'])>
            {{ ['scheduled' => 'Terjadwal', 'live' => 'Live', 'finished' => 'Selesai'][$m->status] ?? $m->status }}
        </span>
    </footer>
    @if ($m->wasit)
        <div class="wasit">Wasit: {{ $m->wasit->nama }}</div>
    @else
        <div class="wasit belum">Wasit belum ditugaskan</div>
    @endif
</div>
