<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitUsaha extends Model
{
    use HasFactory;

    protected $table = 'unit_usaha';

    protected $fillable = [
        'nama_unit',
        'kategori',
        'pimpinan',
        'status',
        'pendapatan_bulan',
    ];

    // 🔗 Relasi ke transaksi berdasarkan nama unit
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'unit_usaha', 'nama_unit');
    }
}
