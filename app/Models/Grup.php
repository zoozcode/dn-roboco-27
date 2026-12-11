<?php

namespace App\Models;

use App\Models\Pertandingan;
use Illuminate\Database\Eloquent\Model;

class Grup extends Model
{
    protected $table = 'grups';
    protected $fillable = ['kategori', 'nama'];

    public function tims()
    {
        return $this->belongsToMany(Registrasi::class, 'grup_tim', 'grup_id', 'registrasi_id')
            ->withTimestamps()
            ->orderBy('registrasis.nama_tim');
    }

    public function pertandingans()
    {
        return $this->hasMany(Pertandingan::class, 'grup_id');
    }
}
