<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registrasi extends Model
{
    protected $guarded = ["id"];

     public function scopeFilter($query, array $filter)
    {
        return $query
            ->when($filter['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_tim', 'like', "%{$search}%")
                      ->orWhere('kategori', 'like', "%{$search}%");
                });
            })
            ->when($filter['kategori'] ?? null, fn ($q, $kategori) => $q->where('kategori', $kategori));
    }
}
