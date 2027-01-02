<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pertandingan extends Model
{
    protected $table = 'pertandingans';

    protected $fillable = [
        'kategori', 'tahap', 'grup_id', 'ronde', 'posisi', 'tim_a_id', 'tim_b_id',
        'urutan', 'durasi', 'wasit_id', 'status', 'mulai_at', 'selesai_at',
        'skor_a', 'skor_b', 'pemenang_id',
        'menang_ke_id', 'menang_ke_slot', 'kalah_ke_id', 'kalah_ke_slot',
        'tb_jenis', 'tb_a', 'tb_b', 'ot_a', 'ot_b', 'penentu', 'pen_urut',
        'jam_fase', 'jam_sisa', 'jam_mulai_at', 'arena', 'dipanggil_at',
    ];

    protected $casts = [
        'mulai_at'   => 'datetime',
        'selesai_at' => 'datetime',
        'jam_mulai_at' => 'datetime',
        'dipanggil_at' => 'datetime',
    ];

    /** Meja tiap kategori: Robot Sumo A1 & A2, Robot Soccer B1 & B2. Kolom 'arena' menyimpan kode mejanya, 'urutan' nomor antrean di meja itu. */
    public const MEJA = [
        'Robot Sumo'   => ['A1', 'A2'],
        'Robot Soccer' => ['B1', 'B2'],
    ];

    public static function daftarMeja(string $kategori): array
    {
        return self::MEJA[$kategori] ?? ['A1', 'A2'];
    }

    /**
     * Meja dan nomor urutan untuk laga baru: meja yang antreannya paling pendek, di belakang antrean itu.
     *
     * @return array{0:string,1:int} [kode meja, nomor urutan]
     */
    public static function tempatBerikut(string $kategori): array
    {
        $muatan = [];
        foreach (self::daftarMeja($kategori) as $meja) {
            $muatan[$meja] = (int) static::where('kategori', $kategori)->where('arena', $meja)->max('urutan');
        }
        asort($muatan);
        $pilih = array_key_first($muatan);

        return [$pilih, $muatan[$pilih] + 1];
    }

    /** Teks tempat laga, mis. "Meja A1 · Urutan 3". */
    public function labelMeja(): string
    {
        return $this->arena
            ? 'Meja ' . $this->arena . ($this->urutan ? ' · Urutan ' . $this->urutan : '')
            : 'Belum ada meja';
    }

    public const FASE_JAM = ['ronde1' => 'Ronde 1', 'sisi' => 'Pergantian sisi', 'ronde2' => 'Ronde 2', 'selesai' => 'Waktu selesai'];

    /**
     * Keadaan jam pertandingan Robot Soccer, atau null bila jam belum dimulai / bukan Soccer.
     * 'akhir' = waktu habis dalam milidetik epoch (hanya saat jam berjalan), supaya layar mana pun bisa menghitung mundur sendiri.
     */
    public function jamData(): ?array
    {
        if ($this->kategori !== 'Robot Soccer' || ! $this->jam_fase) {
            return null;
        }

        $jalan = $this->jam_mulai_at !== null && $this->jam_fase !== 'selesai';
        $sisa  = (int) $this->jam_sisa;

        return [
            'fase'  => $this->jam_fase,
            'label' => ($this->penentu && $this->jam_fase === 'ronde1') ? 'Pertandingan penentu' : (self::FASE_JAM[$this->jam_fase] ?? $this->jam_fase),
            'penentu' => (bool) $this->penentu,
            'sisa'  => $sisa,
            'jalan' => $jalan,
            'akhir' => $jalan ? ($this->jam_mulai_at->getTimestamp() + $sisa) * 1000 : null,
        ];
    }

    public function grup()  { return $this->belongsTo(Grup::class, 'grup_id'); }
    public function timA()  { return $this->belongsTo(Registrasi::class, 'tim_a_id'); }
    public function timB()  { return $this->belongsTo(Registrasi::class, 'tim_b_id'); }
    public function wasit() { return $this->belongsTo(Wasit::class, 'wasit_id'); }
    public function logs()  { return $this->hasMany(PertandinganLog::class, 'pertandingan_id'); }

    /** Nama tahap untuk ditampilkan, mis. "Perempat Final 2" atau "Final". */
    public function labelTahap(): string
    {
        if ($this->tahap === 'grup' && $this->penentu) {
            return 'Laga penentu';
        }

        $judul = [
            'r16' => 'Babak 16 Besar', 'qf' => 'Perempat Final', 'sf' => 'Semi Final',
            'juara3' => 'Perebutan Juara 3', 'final' => 'Final',
        ][$this->tahap] ?? strtoupper((string) $this->tahap);

        return in_array($this->tahap, ['r16', 'qf', 'sf'], true) && $this->posisi ? $judul . ' ' . $this->posisi : $judul;
    }

    /** Kode singkat untuk keterangan "Pemenang QF1". */
    public function kode(): string
    {
        return match ($this->tahap) {
            'r16'    => 'R16-' . $this->posisi,
            'qf'     => 'QF' . $this->posisi,
            'sf'     => 'SF' . $this->posisi,
            'final'  => 'Final',
            'juara3' => 'Juara 3',
            default  => strtoupper((string) $this->tahap),
        };
    }

    /** Hasil adu penalti untuk ditampilkan penuh, mis. "adu penalti 4-3". Null bila tidak ada adu penalti. */
    public function ringkasTiebreak(): ?string
    {
        return $this->tb_jenis === 'penalti' ? 'adu penalti ' . (int) $this->tb_a . '-' . (int) $this->tb_b : null;
    }

    /** Versi singkat, mis. "pen 4-3". */
    public function singkatTiebreak(): ?string
    {
        return $this->tb_jenis === 'penalti' ? 'pen ' . (int) $this->tb_a . '-' . (int) $this->tb_b : null;
    }
}
