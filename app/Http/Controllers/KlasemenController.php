<?php

namespace App\Http\Controllers;

use App\Services\KlasemenService;
use Illuminate\Http\Request;

class KlasemenController extends Controller
{
    private const KATEGORI = ['Robot Sumo', 'Robot Soccer'];

    public function index(Request $request, KlasemenService $klasemen)
    {
        $kategori = in_array($request->query('kategori'), self::KATEGORI, true) ? $request->query('kategori') : self::KATEGORI[0];

        $data = $klasemen->hitung($kategori);

        return view('Admin.klasemen', [
            'kategori'       => $kategori,
            'daftarKategori' => self::KATEGORI,
            'data'           => $data,
            'lolosPerGrup'   => KlasemenService::LOLOS,
            'semuaTuntas'    => $data->isNotEmpty() && $data->every(fn ($d) => $d['tuntas']),
            'totalSelesai'   => $data->sum('selesai'),
            'totalLaga'      => $data->sum('total'),
        ]);
    }
}
