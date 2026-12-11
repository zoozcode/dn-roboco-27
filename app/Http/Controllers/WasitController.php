<?php

namespace App\Http\Controllers;

use App\Models\Pertandingan;
use App\Models\Wasit;
use Illuminate\Http\Request;

/** Dashboard untuk wasit yang sedang login. */
class WasitController extends Controller
{
    public function index(Request $request)
    {
        $wasit = Wasit::where('user_id', auth()->id())->firstOrFail();

        $semua = Pertandingan::where('wasit_id', $wasit->id)
            ->with(['grup', 'timA', 'timB'])
            ->orderByRaw('jadwal is null')->orderBy('jadwal')->orderBy('id')
            ->get();

        $sekarang = now();
        $hariIni  = now('Asia/Jakarta')->toDateString();
        $tanggal  = fn ($m) => $m->jadwal?->copy()->timezone('Asia/Jakarta')->toDateString();

        $filter = in_array($request->query('filter'), ['hari-ini', 'mendatang', 'selesai'], true) ? $request->query('filter') : 'semua';

        $tampil = match ($filter) {
            'hari-ini'  => $semua->filter(fn ($m) => $tanggal($m) === $hariIni),
            'mendatang' => $semua->filter(fn ($m) => $m->status !== 'finished' && (! $m->jadwal || $m->jadwal->gte($sekarang->copy()->subMinutes($m->durasi ?: 15)))),
            'selesai'   => $semua->filter(fn ($m) => $m->status === 'finished'),
            default     => $semua,
        };

        // Laga berikutnya: yang sedang berlangsung, kalau tidak ada, jadwal terdekat yang belum lewat
        $berikut = $semua->first(fn ($m) => $m->status === 'live')
            ?? $semua->first(fn ($m) => $m->status === 'scheduled' && $m->jadwal && $m->jadwal->gte($sekarang->copy()->subMinutes($m->durasi ?: 15)));

        return view('wasit.dashboard', [
            'wasit'   => $wasit,
            'filter'  => $filter,
            'berikut' => $berikut,
            'perHari' => $tampil->groupBy(fn ($m) => $tanggal($m) ?? 'tanpa'),
            'hariIni' => $hariIni,
            'hitung'  => [
                'total'    => $semua->count(),
                'hariIni'  => $semua->filter(fn ($m) => $tanggal($m) === $hariIni)->count(),
                'live'     => $semua->where('status', 'live')->count(),
                'selesai'  => $semua->where('status', 'finished')->count(),
            ],
        ]);
    }
}
