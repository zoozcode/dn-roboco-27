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
    ];

    protected $casts = [
        'jadwal'     => 'datetime',
        'mulai_at'   => 'datetime',
        'selesai_at' => 'datetime',
    ];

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
}
