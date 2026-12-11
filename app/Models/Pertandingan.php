<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pertandingan extends Model
{
    protected $table = 'pertandingans';

    protected $fillable = [
        'kategori', 'tahap', 'grup_id', 'ronde', 'tim_a_id', 'tim_b_id',
        'jadwal', 'durasi', 'wasit_id', 'status', 'skor_a', 'skor_b', 'pemenang_id',
    ];

    protected $casts = ['jadwal' => 'datetime'];

    public function grup()  { return $this->belongsTo(Grup::class, 'grup_id'); }
    public function timA()  { return $this->belongsTo(Registrasi::class, 'tim_a_id'); }
    public function timB()  { return $this->belongsTo(Registrasi::class, 'tim_b_id'); }
    public function wasit() { return $this->belongsTo(Wasit::class, 'wasit_id'); }
}
