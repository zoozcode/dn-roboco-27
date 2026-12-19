<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PertandinganLog extends Model
{
    protected $table = 'pertandingan_logs';
    protected $fillable = ['pertandingan_id', 'wasit_id', 'aksi', 'tim', 'skor_a', 'skor_b'];
}
