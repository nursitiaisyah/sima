<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Krs extends Model
{
    use HasFactory;

    // Nama tabel secara default adalah 'krs', 
    // namun jika nama tabelmu 'tb_krs', aktifkan baris di bawah ini:
    // protected $table = 'tb_krs';
    protected $table = 'tb_krs';
    protected $primaryKey = 'id_krs';

    protected $fillable = [
        'id_mhs',
        'id_pengampu',
        'status',
    ];

    /**
     * Relasi ke model Mahasiswa
     * (KRS dimiliki oleh satu Mahasiswa)
     */
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mhs', 'id_mhs');
    }

    /**
     * Relasi ke model Pengampu
     * (KRS merujuk pada satu data Pengampu)
     */
    public function pengampu()
    {
        return $this->belongsTo(Pengampu::class, 'id_pengampu', 'id_pengampu');
    }
}