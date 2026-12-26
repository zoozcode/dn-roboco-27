<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pertandingan extends Model
{
    protected $table = 'pertandingans';

    protected $fillable = [
        'kategori', 'tahap', 'grup_id', 'ronde', 'posisi', 'tim_a_id', 'tim_b_id',
        'jadwal', 'durasi', 'wasit_id', 'status', 'mulai_at', 'selesai_at',
        'skor_a', 'skor_b', 'pemenang_id',
        'menang_ke_id', 'menang_ke_slot', 'kalah_ke_id', 'kalah_ke_slot',
        'tb_jenis', 'tb_a', 'tb_b', 'ot_a', 'ot_b', 'penentu',
        'jam_fase', 'jam_sisa', 'jam_mulai_at',
    ];

    protected $casts = [
        'jadwal'     => 'datetime',
        'mulai_at'   => 'datetime',
        'selesai_at' => 'datetime',
        'jam_mulai_at' => 'datetime',
    ];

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
            'label' => self::FASE_JAM[$this->jam_fase] ?? $this->jam_fase,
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

    /**
     * Penentuan pemenang babak gugur untuk ditampilkan penuh, mis. "perpanjangan 0-0, adu penalti 4-3".
     * tb_jenis = tahap terakhir yang dicapai: perpanjangan atau penalti. Null bila tidak ada.
     */
    public function ringkasTiebreak(): ?string
    {
        if (! $this->tb_jenis) {
            return null;
        }
        $bagian = [];
        if ($this->ot_a !== null) {
            $bagian[] = 'perpanjangan ' . (int) $this->ot_a . '-' . (int) $this->ot_b;
        }
        if ($this->tb_jenis === 'penalti') {
            $bagian[] = 'adu penalti ' . (int) $this->tb_a . '-' . (int) $this->tb_b;
        }

        return implode(', ', $bagian);
    }

    /** Versi pendek untuk tempat sempit: "pen 4-3" atau "perp 1-0". */
    public function singkatTiebreak(): ?string
    {
        if (! $this->tb_jenis) {
            return null;
        }

        return $this->tb_jenis === 'penalti'
            ? 'pen ' . (int) $this->tb_a . '-' . (int) $this->tb_b
            : 'perp ' . (int) $this->ot_a . '-' . (int) $this->ot_b;
    }
}
