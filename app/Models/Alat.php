<?php

namespace App\Models;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $table = 'alat';

    protected $fillable = [
        'kategori_id',
        'kode_alat',
        'nama',
        'deskripsi',
        'stok',
        'status',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class,'kategori_id');
    }

    public function peminjaman(){
        return $this->hasMany(Peminjaman::class);
    }
}
