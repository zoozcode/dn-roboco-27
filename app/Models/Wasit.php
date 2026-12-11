<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wasit extends Model
{
    protected $table = 'wasits';
    protected $fillable = ['user_id', 'nama', 'aktif'];
    protected $casts = ['aktif' => 'boolean'];

    public function user()         { return $this->belongsTo(User::class); }
    public function pertandingans() { return $this->hasMany(Pertandingan::class, 'wasit_id'); }
}
